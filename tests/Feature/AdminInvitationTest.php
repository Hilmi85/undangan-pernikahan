<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\User;
use App\Models\WeddingEvent;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminInvitationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_invitation_and_event(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $payload = [
            'client_name' => 'Keluarga Contoh',
            'slug' => 'andi-siti',
            'bride_name' => 'Siti',
            'groom_name' => 'Andi',
            'wedding_date' => '2027-06-01',
            'theme_key' => Invitation::STARTER_THEME,
            'sections' => ['story', 'events'],
            'welcome_message' => 'Dengan penuh kebahagiaan.',
            'events' => [
                'akad' => [
                    'title' => 'Akad Nikah',
                    'starts_at' => '2027-06-01T09:00',
                    'venue_name' => 'Gedung Contoh',
                    'address' => 'Jalan Mawar 10',
                    'google_maps_url' => 'https://maps.google.com/?q=gedung-contoh',
                ],
            ],
        ];

        $response = $this->actingAs($admin)->post(route('admin.invitations.store'), $payload);

        $response->assertRedirect(route('admin.invitations.index'));
        $this->assertDatabaseHas('invitations', [
            'slug' => 'andi-siti',
            'bride_name' => 'Siti',
            'status' => Invitation::STATUS_DRAFT,
        ]);
        $this->assertDatabaseHas('wedding_events', [
            'event_type' => 'akad',
            'venue_name' => 'Gedung Contoh',
        ]);
    }

    public function test_duplicate_slug_is_rejected(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Invitation::factory()->create(['slug' => 'andi-siti']);

        $response = $this->actingAs($admin)->from(route('admin.invitations.create'))->post(
            route('admin.invitations.store'),
            [
                'slug' => 'andi-siti',
                'bride_name' => 'Siti Baru',
                'groom_name' => 'Andi Baru',
                'theme_key' => Invitation::STARTER_THEME,
            ],
        );

        $response->assertRedirect(route('admin.invitations.create'));
        $response->assertSessionHasErrors(['slug']);
        $this->assertSame(1, Invitation::query()->count());
    }

    public function test_admin_can_filter_invitation_list_by_search_and_status(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Invitation::factory()->create([
            'bride_name' => 'Siti',
            'groom_name' => 'Andi',
            'status' => Invitation::STATUS_PUBLISHED,
        ]);
        Invitation::factory()->create([
            'bride_name' => 'Siti',
            'groom_name' => 'Budi',
            'status' => Invitation::STATUS_DRAFT,
        ]);
        Invitation::factory()->create([
            'bride_name' => 'Aulia',
            'groom_name' => 'Raka',
            'status' => Invitation::STATUS_PUBLISHED,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.invitations.index', [
            'search' => 'Siti',
            'status' => Invitation::STATUS_PUBLISHED,
            'sort' => 'couple_asc',
        ]));

        $response->assertOk()
            ->assertSeeText('Siti & Andi')
            ->assertDontSeeText('Siti & Budi')
            ->assertDontSeeText('Aulia & Raka')
            ->assertSee('class="admin-filter-search-control"', false)
            ->assertSee('class="admin-filter-chip"', false)
            ->assertSee('class="admin-filter-select"', false)
            ->assertSee('value="Siti"', false)
            ->assertSee('value="published" selected', false)
            ->assertSee('value="couple_asc" selected', false);
    }

    /** @return array<string, array{string}> */
    public static function invitationSearchTerms(): array
    {
        return [
            'couple name' => ['Siti'],
            'client name' => ['Keluarga Purnama'],
            'slug' => ['undangan-purnama'],
        ];
    }

    #[DataProvider('invitationSearchTerms')]
    public function test_admin_can_search_invitation_by_couple_client_or_slug(string $search): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Invitation::factory()->create([
            'client_name' => 'Keluarga Purnama',
            'slug' => 'undangan-purnama',
            'bride_name' => 'Siti',
            'groom_name' => 'Andi',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.invitations.index', ['search' => $search]));

        $response->assertOk()->assertSeeText('Siti & Andi');
    }

    public function test_admin_can_sort_invitation_list_by_update_time(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Invitation::factory()->create([
            'bride_name' => 'Aulia',
            'groom_name' => 'Raka',
            'updated_at' => '2026-12-02 10:00:00',
        ]);
        Invitation::factory()->create([
            'bride_name' => 'Siti',
            'groom_name' => 'Andi',
            'updated_at' => '2026-12-01 10:00:00',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.invitations.index', ['sort' => 'updated_asc']));

        $response->assertOk()->assertSeeTextInOrder(['Siti & Andi', 'Aulia & Raka']);
    }

    public function test_admin_invitation_list_rejects_unrecognized_sort_values(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)
            ->from(route('admin.invitations.index'))
            ->get(route('admin.invitations.index', ['sort' => 'bride_name desc; drop table invitations']));

        $response->assertRedirect(route('admin.invitations.index'))
            ->assertSessionHasErrors(['sort']);
    }

    public function test_admin_invitation_list_keeps_filters_in_pagination_links(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Invitation::factory()->count(13)->create([
            'client_name' => 'Keluarga Purnama',
            'status' => Invitation::STATUS_PUBLISHED,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.invitations.index', [
            'search' => 'Keluarga',
            'status' => Invitation::STATUS_PUBLISHED,
            'sort' => 'couple_asc',
        ]));

        $response->assertOk()
            ->assertSee('search=Keluarga', false)
            ->assertSee('status=published', false)
            ->assertSee('sort=couple_asc', false)
            ->assertSee('page=2', false)
            ->assertSee('aria-label="Navigasi halaman undangan"', false)
            ->assertSee('aria-current="page"', false);
    }

    public function test_admin_invitation_list_exposes_supported_actions_for_each_status(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $publishedInvitation = Invitation::factory()->create([
            'slug' => 'siti-andi',
            'status' => Invitation::STATUS_PUBLISHED,
            'updated_at' => '2026-12-20 13:57:00',
        ]);
        $draftInvitation = Invitation::factory()->create([
            'slug' => 'rani-budi',
            'status' => Invitation::STATUS_DRAFT,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.invitations.index'));

        $response->assertOk()
            ->assertSee('href="'.asset('css/admin.css').'?v='.filemtime(public_path('css/admin.css')).'"', false)
            ->assertSee('<th scope="col">Aksi</th>', false)
            ->assertSee(route('admin.invitations.edit', $publishedInvitation))
            ->assertSee(route('admin.invitations.media.index', $publishedInvitation))
            ->assertSee(route('admin.invitations.preview', $publishedInvitation))
            ->assertSee(route('admin.invitations.edit', $draftInvitation))
            ->assertSee('data-copy-url="'.route('invitations.public', ['slug' => 'siti-andi']).'"', false)
            ->assertSee('class="button button-secondary button-compact copy-button"', false)
            ->assertSee('class="button button-secondary button-compact invitation-action-edit"', false)
            ->assertSee('class="button button-secondary button-compact invitation-action-photo"', false)
            ->assertSee('class="button button-secondary button-compact invitation-action-preview"', false)
            ->assertSee('class="button button-secondary button-compact invitation-action-publish"', false)
            ->assertSee('class="button button-secondary button-compact invitation-action-unpublish"', false)
            ->assertSee('class="button button-danger button-compact invitation-action-delete"', false)
            ->assertSee('class="invitation-action-row invitation-action-row-top"', false)
            ->assertSee('class="invitation-action-row invitation-action-row-bottom"', false)
            ->assertSee('class="invitation-updated-details"', false)
            ->assertSee('datetime="2026-12-20"', false)
            ->assertSee('datetime="13:57:00"', false)
            ->assertSeeText('20-12-2026')
            ->assertSeeText('13:57')
            ->assertSeeText('Terbitkan')
            ->assertSeeText('Batalkan terbit')
            ->assertSeeText('Hapus')
            ->assertSee("return confirm('Hapus undangan ini?')", false);

        $this->assertSame(11, substr_count($response->getContent(), 'class="invitation-action-icon"'));
    }

    public function test_admin_invitation_list_shows_a_filtered_empty_state(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Invitation::factory()->create(['bride_name' => 'Siti']);

        $response = $this->actingAs($admin)->get(route('admin.invitations.index', ['search' => 'Tidak Ada']));

        $response->assertOk()
            ->assertSeeText('Tidak ada undangan yang cocok')
            ->assertSeeText('Ubah kata pencarian atau filter status')
            ->assertSee(route('admin.invitations.index'));
    }

    public function test_admin_invitation_list_prompts_creation_when_no_invitations_exist(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.invitations.index'));

        $response->assertOk()
            ->assertSeeText('Belum ada undangan')
            ->assertSee(route('admin.invitations.create'));
    }

    public function test_admin_can_open_grouped_create_and_edit_invitation_forms(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create();

        $createResponse = $this->actingAs($admin)->get(route('admin.invitations.create'));
        $editResponse = $this->get(route('admin.invitations.edit', $invitation));

        $createResponse->assertOk()
            ->assertSee('href="#editor-information"', false)
            ->assertSee('href="#editor-events"', false)
            ->assertSee('id="invitation-editor-form"', false)
            ->assertSeeText('Simpan draft');
        $editResponse->assertOk()
            ->assertSee('href="#editor-family"', false)
            ->assertSeeText('Kelola foto')
            ->assertSeeText('Lihat pratinjau')
            ->assertSeeText('Simpan perubahan');
    }

    public function test_admin_sees_slug_validation_error_next_to_the_editor_field(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Invitation::factory()->create(['slug' => 'andi-siti']);

        $response = $this->actingAs($admin)
            ->from(route('admin.invitations.create'))
            ->followingRedirects()
            ->post(route('admin.invitations.store'), [
                'slug' => 'andi-siti',
                'bride_name' => 'Siti Baru',
                'groom_name' => 'Andi Baru',
                'theme_key' => Invitation::STARTER_THEME,
            ]);

        $response->assertOk()
            ->assertSeeText('Slug ini sudah digunakan oleh undangan lain.')
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('aria-describedby="slug-help field-error-slug"', false)
            ->assertSee('id="field-error-slug"', false);
    }

    public function test_admin_can_publish_and_unpublish_an_invitation(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create(['sections' => ['events']]);
        WeddingEvent::factory()->for($invitation)->create([
            'event_type' => 'akad',
            'title' => 'Akad Nikah',
        ]);

        $publishResponse = $this->actingAs($admin)
            ->from(route('admin.invitations.index'))
            ->post(route('admin.invitations.publish', $invitation));

        $publishResponse->assertRedirect(route('admin.invitations.index'));
        $this->assertDatabaseHas('invitations', [
            'id' => $invitation->id,
            'status' => Invitation::STATUS_PUBLISHED,
        ]);

        $unpublishResponse = $this->post(route('admin.invitations.unpublish', $invitation));

        $unpublishResponse->assertRedirect();
        $this->assertDatabaseHas('invitations', [
            'id' => $invitation->id,
            'status' => Invitation::STATUS_DRAFT,
            'published_at' => null,
        ]);
    }

    public function test_admin_preview_can_show_a_draft_without_publishing_it(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create([
            'slug' => 'draft-undangan',
            'bride_name' => 'Aulia',
            'groom_name' => 'Raka',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.invitations.preview', $invitation));

        $response->assertOk()->assertSeeText('Aulia')->assertSeeText('Keluar');
        $this->assertSame(Invitation::STATUS_DRAFT, $invitation->fresh()->status);
    }

    public function test_deleting_invitation_removes_its_events(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create();
        WeddingEvent::factory()->for($invitation)->create(['event_type' => 'akad']);

        $response = $this->actingAs($admin)->delete(route('admin.invitations.destroy', $invitation));

        $response->assertRedirect(route('admin.invitations.index'));
        $this->assertDatabaseMissing('invitations', ['id' => $invitation->id]);
        $this->assertDatabaseMissing('wedding_events', ['invitation_id' => $invitation->id]);
    }
}
