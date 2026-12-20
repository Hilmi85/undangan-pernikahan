<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\InvitationMedia;
use App\Models\User;
use App\Support\InvitationMediaStorage;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class InvitationMediaTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_open_or_upload_invitation_media(): void
    {
        $invitation = Invitation::factory()->create();

        $this->get(route('admin.invitations.media.index', $invitation))
            ->assertRedirect(route('admin.login'));
        $this->post(route('admin.invitations.media.store', $invitation), [])
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_media_page_shows_upload_empty_and_photo_actions(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create();

        $emptyResponse = $this->actingAs($admin)->get(route('admin.invitations.media.index', $invitation));

        $emptyResponse->assertOk()
            ->assertSeeText('Unggah foto')
            ->assertSeeText('Belum ada foto')
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('accept="image/jpeg,image/png,image/webp"', false)
            ->assertSee('aria-describedby="image-help"', false);

        $mediaPath = $this->mediaPath($invitation, 1600);
        Storage::disk('public')->put($mediaPath, 'image-file');
        InvitationMedia::factory()->for($invitation)->create([
            'path' => $mediaPath,
            'alt_text' => 'Potret pasangan.',
        ]);

        $mediaResponse = $this->get(route('admin.invitations.media.index', $invitation));

        $mediaResponse->assertOk()
            ->assertSee('alt="Potret pasangan."', false)
            ->assertSee('aria-label="Naikkan foto 1"', false)
            ->assertSee('aria-label="Turunkan foto 1"', false)
            ->assertSee('name="direction" value="up"', false)
            ->assertSeeText('Hapus foto 1')
            ->assertSee('onsubmit="return confirm(\'Hapus foto ini dari undangan?\')"', false)
            ->assertSeeText('Teks ini menjadi deskripsi alternatif foto di galeri.');
    }

    public function test_admin_can_upload_a_photo_that_is_stored_as_responsive_webp_variants(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.invitations.media.store', $invitation), [
            'image' => UploadedFile::fake()->image('nama-asli.jpg', 1800, 1200),
            'alt_text' => 'Pasangan berjalan di taman.',
        ]);

        $response->assertRedirect(route('admin.invitations.media.index', $invitation));
        $media = $invitation->media()->firstOrFail();

        $this->assertSame('Pasangan berjalan di taman.', $media->alt_text);
        $this->assertSame(1, $media->sort_order);
        $this->assertSame('image/webp', $media->mime_type);
        $this->assertSame(1600, $media->width);
        $this->assertStringStartsWith('invitations/'.$invitation->id.'/media/', $media->path);
        $this->assertStringNotContainsString('nama-asli', $media->path);
        $this->assertCount(2, $media->responsive_variants);

        foreach ($media->storagePaths() as $path) {
            Storage::disk('public')->assertExists($path);
        }

        $mainImageContents = Storage::disk('public')->get($media->path);
        $this->assertStringStartsWith('RIFF', $mainImageContents);
        $this->assertSame('WEBP', substr($mainImageContents, 8, 4));
    }

    public function test_upload_rejects_unsupported_files_and_missing_alt_text(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create();

        $invalidFileResponse = $this->actingAs($admin)
            ->from(route('admin.invitations.media.index', $invitation))
            ->post(route('admin.invitations.media.store', $invitation), [
                'image' => UploadedFile::fake()->create('script.svg', 1, 'image/svg+xml'),
                'alt_text' => 'Deskripsi gambar.',
            ]);

        $invalidFileResponse->assertRedirect(route('admin.invitations.media.index', $invitation))
            ->assertSessionHasErrors('image');

        $missingAltTextResponse = $this->post(route('admin.invitations.media.store', $invitation), [
            'image' => UploadedFile::fake()->image('foto.jpg', 800, 600),
        ]);

        $missingAltTextResponse->assertSessionHasErrors('alt_text');

        $oversizedFileResponse = $this->from(route('admin.invitations.media.index', $invitation))
            ->post(route('admin.invitations.media.store', $invitation), [
                'image' => UploadedFile::fake()->image('terlalu-besar.jpg', 800, 600)->size(5121),
                'alt_text' => 'Foto yang terlalu besar.',
            ]);

        $oversizedFileResponse->assertRedirect(route('admin.invitations.media.index', $invitation))
            ->assertSessionHasErrors('image');
        $this->assertSame(0, $invitation->media()->count());
        Storage::disk('public')->assertEmpty();
    }

    public function test_upload_rejects_images_over_the_configured_dimensions(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create();

        $response = $this->actingAs($admin)
            ->from(route('admin.invitations.media.index', $invitation))
            ->post(route('admin.invitations.media.store', $invitation), [
                'image' => UploadedFile::fake()->image('terlalu-lebar.jpg', 6001, 1),
                'alt_text' => 'Foto panorama.',
            ]);

        $response->assertRedirect(route('admin.invitations.media.index', $invitation))
            ->assertSessionHasErrors('image');
        $this->assertSame(0, $invitation->media()->count());
    }

    public function test_admin_cannot_upload_more_than_twenty_photos_for_an_invitation(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create();

        for ($sortOrder = 1; $sortOrder <= 20; $sortOrder++) {
            InvitationMedia::factory()->for($invitation)->create([
                'path' => $this->mediaPath($invitation, $sortOrder),
                'sort_order' => $sortOrder,
            ]);
        }

        $response = $this->actingAs($admin)
            ->from(route('admin.invitations.media.index', $invitation))
            ->post(route('admin.invitations.media.store', $invitation), [
                'image' => UploadedFile::fake()->image('tambahan.jpg', 800, 600),
                'alt_text' => 'Foto tambahan.',
            ]);

        $response->assertRedirect(route('admin.invitations.media.index', $invitation))
            ->assertSessionHasErrors('image');
        $this->assertSame(20, $invitation->media()->count());
        Storage::disk('public')->assertEmpty();
    }

    public function test_admin_can_replace_a_photo_and_old_variants_are_removed(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create();
        $oldPath = $this->mediaPath($invitation, 1600);
        $oldVariantPath = $this->mediaPath($invitation, 640);
        Storage::disk('public')->put($oldPath, 'old-main');
        Storage::disk('public')->put($oldVariantPath, 'old-variant');
        $media = InvitationMedia::factory()->for($invitation)->create([
            'path' => $oldPath,
            'responsive_variants' => [['path' => $oldVariantPath, 'width' => 640, 'height' => 480, 'file_size' => 10]],
        ]);

        $response = $this->actingAs($admin)->put(route('admin.invitations.media.update', [$invitation, $media]), [
            'image' => UploadedFile::fake()->image('pengganti.png', 1000, 700),
            'alt_text' => 'Pasangan berdiri bersama keluarga.',
        ]);

        $response->assertRedirect(route('admin.invitations.media.index', $invitation));
        $media->refresh();
        $this->assertSame('Pasangan berdiri bersama keluarga.', $media->alt_text);
        $this->assertNotSame($oldPath, $media->path);
        Storage::disk('public')->assertMissing([$oldPath, $oldVariantPath]);

        foreach ($media->storagePaths() as $path) {
            Storage::disk('public')->assertExists($path);
        }
    }

    public function test_admin_can_reorder_photos_and_cannot_manage_media_from_another_invitation(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create();
        $otherInvitation = Invitation::factory()->create();
        $firstPhoto = InvitationMedia::factory()->for($invitation)->create([
            'path' => $this->mediaPath($invitation, 1600),
            'sort_order' => 1,
        ]);
        $secondPhoto = InvitationMedia::factory()->for($invitation)->create([
            'path' => $this->mediaPath($invitation, 1280),
            'sort_order' => 2,
        ]);
        $otherPhoto = InvitationMedia::factory()->for($otherInvitation)->create([
            'path' => $this->mediaPath($otherInvitation, 1600),
        ]);

        $response = $this->actingAs($admin)->post(
            route('admin.invitations.media.move', [$invitation, $secondPhoto]),
            ['direction' => 'up'],
        );

        $response->assertRedirect(route('admin.invitations.media.index', $invitation));
        $this->assertSame(1, $secondPhoto->fresh()->sort_order);
        $this->assertSame(2, $firstPhoto->fresh()->sort_order);

        $this->put(route('admin.invitations.media.update', [$invitation, $otherPhoto]), [
            'alt_text' => 'Foto dari undangan lain.',
        ])->assertNotFound();

        $this->assertNotSame('Foto dari undangan lain.', $otherPhoto->fresh()->alt_text);
    }

    public function test_deleting_media_and_its_invitation_removes_all_owned_files(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create();
        $mainPath = $this->mediaPath($invitation, 1600);
        $variantPath = $this->mediaPath($invitation, 640);
        Storage::disk('public')->put($mainPath, 'main-file');
        Storage::disk('public')->put($variantPath, 'small-file');
        $media = InvitationMedia::factory()->for($invitation)->create([
            'path' => $mainPath,
            'responsive_variants' => [['path' => $variantPath, 'width' => 640, 'height' => 480, 'file_size' => 10]],
        ]);

        $deleteMediaResponse = $this->actingAs($admin)->delete(route('admin.invitations.media.destroy', [$invitation, $media]));

        $deleteMediaResponse->assertRedirect(route('admin.invitations.media.index', $invitation));
        $this->assertDatabaseMissing('invitation_media', ['id' => $media->id]);
        Storage::disk('public')->assertMissing([$mainPath, $variantPath]);

        $secondMainPath = $this->mediaPath($invitation, 1599);
        $secondVariantPath = $this->mediaPath($invitation, 639);
        Storage::disk('public')->put($secondMainPath, 'main-file');
        Storage::disk('public')->put($secondVariantPath, 'small-file');
        InvitationMedia::factory()->for($invitation)->create([
            'path' => $secondMainPath,
            'responsive_variants' => [['path' => $secondVariantPath, 'width' => 639, 'height' => 479, 'file_size' => 10]],
        ]);

        $this->delete(route('admin.invitations.destroy', $invitation))
            ->assertRedirect(route('admin.invitations.index'));

        $this->assertDatabaseMissing('invitations', ['id' => $invitation->id]);
        Storage::disk('public')->assertMissing([$secondMainPath, $secondVariantPath]);
    }

    public function test_public_gallery_renders_only_when_the_gallery_section_is_enabled(): void
    {
        Storage::fake('public');
        $enabledInvitation = Invitation::factory()->create([
            'slug' => 'galeri-aktif',
            'sections' => ['gallery'],
            'status' => Invitation::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);
        $enabledPhoto = InvitationMedia::factory()->for($enabledInvitation)->create([
            'path' => $this->mediaPath($enabledInvitation, 1600),
            'responsive_variants' => [['path' => $this->mediaPath($enabledInvitation, 640), 'width' => 640, 'height' => 480, 'file_size' => 10]],
            'alt_text' => 'Pasangan saling tersenyum.',
        ]);
        Storage::disk('public')->put($enabledPhoto->path, 'main-image');
        Storage::disk('public')->put($enabledPhoto->responsive_variants[0]['path'], 'small-image');
        $disabledInvitation = Invitation::factory()->create([
            'slug' => 'galeri-tidak-aktif',
            'sections' => ['story'],
            'status' => Invitation::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);
        InvitationMedia::factory()->for($disabledInvitation)->create([
            'path' => $this->mediaPath($disabledInvitation, 1600),
            'alt_text' => 'Foto yang seharusnya disembunyikan.',
        ]);

        $enabledResponse = $this->get(route('invitations.public', ['slug' => $enabledInvitation->slug]));
        $disabledResponse = $this->get(route('invitations.public', ['slug' => $disabledInvitation->slug]));

        $enabledResponse->assertOk()
            ->assertSee('id="galeri"', false)
            ->assertSee('alt="Pasangan saling tersenyum."', false)
            ->assertSee('srcset=', false)
            ->assertSee('640w,', false)
            ->assertSee('1600w', false)
            ->assertSee('sizes="(max-width: 600px) 50vw, 33vw"', false)
            ->assertSee('width="1600"', false)
            ->assertSee('height="1200"', false)
            ->assertSee('loading="lazy"', false)
            ->assertSee('decoding="async"', false)
            ->assertSee('href="#galeri"', false);
        $disabledResponse->assertOk()
            ->assertDontSee('id="galeri"', false)
            ->assertDontSeeText('Foto yang seharusnya disembunyikan.')
            ->assertDontSee('href="#galeri"', false);
    }

    public function test_public_gallery_does_not_leave_an_empty_section_when_no_photos_exist(): void
    {
        $invitation = Invitation::factory()->create([
            'slug' => 'galeri-tanpa-foto',
            'sections' => ['gallery'],
            'status' => Invitation::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        $response = $this->get(route('invitations.public', ['slug' => $invitation->slug]));

        $response->assertOk()
            ->assertDontSee('id="galeri"', false)
            ->assertDontSee('href="#galeri"', false);
    }

    public function test_each_implemented_theme_renders_its_enabled_photo_gallery(): void
    {
        Storage::fake('public');

        foreach (['starter', 'modern-editorial', 'monochrome', 'botanical-garden', 'sakura-blossom', 'comic-hero', 'ocean-cartoon', 'pixel-arcade', 'cosmic-nebula', 'cozy-coffee'] as $themeKey) {
            $invitation = Invitation::factory()->create([
                'slug' => 'galeri-'.Str::slug($themeKey),
                'theme_key' => $themeKey,
                'sections' => ['gallery'],
                'status' => Invitation::STATUS_PUBLISHED,
                'published_at' => now(),
            ]);
            $media = InvitationMedia::factory()->for($invitation)->create([
                'alt_text' => 'Foto tema '.$themeKey.'.',
            ]);
            Storage::disk('public')->put($media->path, 'webp-placeholder');

            $response = $this->get(route('invitations.public', ['slug' => $invitation->slug]));
            $expectedGridClass = match ($themeKey) {
                'starter' => 'gallery-grid gallery-grid-starter',
                'modern-editorial' => 'gallery-grid editorial-gallery-grid',
                'monochrome' => 'gallery-grid mono-gallery-grid',
                'botanical-garden' => 'gallery-grid botanical-gallery-grid',
                'sakura-blossom' => 'gallery-grid sakura-gallery-grid',
                'comic-hero' => 'gallery-grid comic-gallery-grid',
                'ocean-cartoon' => 'gallery-grid ocean-gallery-grid',
                'pixel-arcade' => 'gallery-grid pixel-gallery-grid',
                'cosmic-nebula' => 'gallery-grid cosmic-gallery-grid',
                'cozy-coffee' => 'gallery-grid coffee-gallery-grid',
            };

            $response->assertOk()
                ->assertSee('id="galeri"', false)
                ->assertSee('alt="Foto tema '.$themeKey.'."', false)
                ->assertSee('class="'.$expectedGridClass.'"', false);
        }
    }

    public function test_public_gallery_escapes_photo_alt_text(): void
    {
        $invitation = Invitation::factory()->create([
            'slug' => 'galeri-aman',
            'sections' => ['gallery'],
            'status' => Invitation::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);
        InvitationMedia::factory()->for($invitation)->create([
            'path' => $this->mediaPath($invitation, 1600),
            'alt_text' => '<svg onload=alert(1)>',
        ]);

        $response = $this->get(route('invitations.public', ['slug' => $invitation->slug]));

        $response->assertOk()
            ->assertSee('alt="&lt;svg onload=alert(1)&gt;"', false)
            ->assertDontSee('alt="<svg onload=alert(1)>"', false);
    }

    public function test_media_cleanup_cannot_delete_files_owned_by_another_invitation(): void
    {
        Storage::fake('public');
        $owner = Invitation::factory()->create();
        $otherInvitation = Invitation::factory()->create();
        $otherPath = $this->mediaPath($otherInvitation, 1600);
        Storage::disk('public')->put($otherPath, 'other-invitation-file');

        app(InvitationMediaStorage::class)->deletePaths($owner->id, [$otherPath]);

        Storage::disk('public')->assertExists($otherPath);
    }

    private function mediaPath(Invitation $invitation, int $width): string
    {
        return 'invitations/'.$invitation->id.'/media/'.Str::uuid().'-'.$width.'.webp';
    }
}
