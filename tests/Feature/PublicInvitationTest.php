<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\User;
use App\Models\WeddingEvent;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PublicInvitationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_draft_invitation_is_not_publicly_accessible(): void
    {
        $invitation = Invitation::factory()->create(['slug' => 'draft-undangan']);

        $response = $this->get(route('invitations.public', ['slug' => $invitation->slug]));

        $response->assertNotFound()->assertSeeText('Undangan tidak ditemukan');
    }

    public function test_unknown_slug_shows_the_public_not_found_page(): void
    {
        $response = $this->get(route('invitations.public', ['slug' => 'slug-tidak-ada']));

        $response->assertNotFound()->assertSeeText('Undangan tidak ditemukan');
    }

    public function test_published_invitation_renders_escaped_content(): void
    {
        $dangerousName = '<script>alert(1)</script>';
        $invitation = Invitation::factory()->create([
            'slug' => 'andi-siti',
            'bride_name' => $dangerousName,
            'groom_name' => 'Andi',
            'sections' => ['story'],
            'status' => Invitation::STATUS_PUBLISHED,
            'published_at' => now(),
            'welcome_message' => '<img src=x onerror=alert(2)>',
        ]);

        $response = $this->get(route('invitations.public', ['slug' => $invitation->slug]));

        $response->assertOk()
            ->assertSee($dangerousName)
            ->assertSee('<img src=x onerror=alert(2)>')
            ->assertDontSee('preview-exit-link', false)
            ->assertDontSee($dangerousName, false)
            ->assertDontSee('<img src=x onerror=alert(2)>', false);
    }

    public function test_public_page_only_renders_the_requested_invitation(): void
    {
        $requested = Invitation::factory()->create([
            'slug' => 'andi-siti',
            'bride_name' => 'Siti',
            'groom_name' => 'Andi',
            'status' => Invitation::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);
        $other = Invitation::factory()->create([
            'slug' => 'budi-rina',
            'bride_name' => 'Rina',
            'groom_name' => 'Budi',
            'status' => Invitation::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);
        WeddingEvent::factory()->for($requested)->create([
            'event_type' => 'akad',
            'venue_name' => 'Gedung Andi dan Siti',
        ]);
        WeddingEvent::factory()->for($other)->create([
            'event_type' => 'akad',
            'venue_name' => 'Tempat Pribadi Undangan Lain',
        ]);

        $response = $this->get(route('invitations.public', ['slug' => 'andi-siti']));

        $response->assertOk()
            ->assertSeeText('Siti')
            ->assertSeeText('Gedung Andi dan Siti')
            ->assertDontSeeText('Rina')
            ->assertDontSeeText('Tempat Pribadi Undangan Lain');
    }

    public function test_public_page_uses_invitation_metadata_and_does_not_expose_admin_notes(): void
    {
        $invitation = Invitation::factory()->create([
            'slug' => 'aulia-bima',
            'client_name' => 'Catatan internal pelanggan',
            'seo_title' => 'Undangan Aulia dan Bima',
            'seo_description' => 'Kami mengundang Anda untuk hadir.',
            'status' => Invitation::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        $response = $this->get(route('invitations.public', ['slug' => $invitation->slug]));

        $response->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('invitations.public', ['slug' => $invitation->slug]).'">', false)
            ->assertSee('<meta property="og:title" content="Undangan Aulia dan Bima">', false)
            ->assertSee('<meta property="og:description" content="Kami mengundang Anda untuk hadir.">', false)
            ->assertSee('<meta name="twitter:card" content="summary">', false)
            ->assertSee('<meta name="robots" content="index,follow">', false)
            ->assertDontSeeText('Catatan internal pelanggan');
    }

    public function test_disabled_sections_do_not_render_their_content(): void
    {
        $invitation = Invitation::factory()->create([
            'slug' => 'tanpa-bagian',
            'sections' => [],
            'welcome_message' => 'Pesan cerita yang harus disembunyikan.',
            'status' => Invitation::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);
        WeddingEvent::factory()->for($invitation)->create([
            'event_type' => 'akad',
            'venue_name' => 'Gedung yang disembunyikan',
        ]);

        $response = $this->get(route('invitations.public', ['slug' => $invitation->slug]));

        $response->assertOk()
            ->assertDontSeeText('Pesan cerita yang harus disembunyikan.')
            ->assertDontSeeText('Gedung yang disembunyikan')
            ->assertDontSee('href="#cerita"', false)
            ->assertDontSee('href="#acara"', false);
    }

    public function test_public_event_links_use_the_event_specific_map_and_navigation_urls_for_each_theme(): void
    {
        $themeKeys = ['starter', 'modern-editorial', 'monochrome', 'botanical-garden', 'sakura-blossom', 'comic-hero', 'ocean-cartoon', 'pixel-arcade', 'cosmic-nebula', 'cozy-coffee'];

        foreach ($themeKeys as $themeKey) {
            $invitation = Invitation::factory()->create([
                'slug' => 'lokasi-'.str_replace('_', '-', $themeKey),
                'theme_key' => $themeKey,
                'sections' => ['events'],
                'status' => Invitation::STATUS_PUBLISHED,
                'published_at' => now(),
            ]);
            $mapUrl = 'https://maps.example.test/'.str_replace('_', '-', $themeKey);
            $navigationUrl = 'https://navigate.example.test/'.str_replace('_', '-', $themeKey);
            WeddingEvent::factory()->for($invitation)->create([
                'title' => 'Akad Nikah',
                'venue_name' => 'Gedung Serbaguna',
                'address' => 'Jl. Melati No. 10',
                'google_maps_url' => $mapUrl,
                'navigation_url' => $navigationUrl,
            ]);

            $response = $this->get(route('invitations.public', ['slug' => $invitation->slug]));

            $response->assertOk()
                ->assertSee('href="'.$mapUrl.'" target="_blank" rel="noopener noreferrer"', false)
                ->assertSee('href="'.$navigationUrl.'" target="_blank" rel="noopener noreferrer"', false)
                ->assertSee('aria-label="Buka lokasi Akad Nikah di Google Maps (tab baru)"', false)
                ->assertSee('aria-label="Buka petunjuk arah ke Akad Nikah (tab baru)"', false)
                ->assertSeeText('Gedung Serbaguna')
                ->assertSeeText('Jl. Melati No. 10')
                ->assertSeeText('Google Maps')
                ->assertSeeText('Petunjuk arah');
        }
    }

    public function test_public_page_uses_progressive_lightweight_motion_without_external_animation_libraries(): void
    {
        $invitation = Invitation::factory()->create([
            'slug' => 'animasi-ringan',
            'sections' => ['story', 'events'],
            'status' => Invitation::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);
        WeddingEvent::factory()->for($invitation)->create(['title' => 'Akad Nikah']);

        $response = $this->get(route('invitations.public', ['slug' => $invitation->slug]));

        $response->assertOk()
            ->assertSee('js/invitation-motion.js', false)
            ->assertSee('data-reveal="up"', false)
            ->assertSee('data-reveal-group', false)
            ->assertDontSee('aos@', false)
            ->assertDontSee('splide', false);

        $this->get(route('home'))
            ->assertRedirect(route('themes.index'));

        $this->get(route('themes.index'))
            ->assertOk()
            ->assertDontSee('js/invitation-motion.js', false);
    }

    public function test_public_page_does_not_render_music_controls_while_the_music_feature_is_unavailable(): void
    {
        $invitation = Invitation::factory()->create([
            'slug' => 'tanpa-musik',
            'status' => Invitation::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        $response = $this->get(route('invitations.public', ['slug' => $invitation->slug]));

        $response->assertOk()
            ->assertDontSee('<audio', false)
            ->assertDontSeeText('Putar musik')
            ->assertDontSeeText('Jeda musik');
    }

    public function test_public_event_venue_omits_location_actions_when_urls_are_missing(): void
    {
        $invitation = Invitation::factory()->create([
            'slug' => 'tanpa-tautan-lokasi',
            'sections' => ['events'],
            'status' => Invitation::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);
        WeddingEvent::factory()->for($invitation)->create([
            'venue_name' => 'Balai Desa',
            'address' => 'Jl. Kenanga No. 2',
            'google_maps_url' => null,
            'navigation_url' => null,
        ]);

        $response = $this->get(route('invitations.public', ['slug' => $invitation->slug]));

        $response->assertOk()
            ->assertSeeText('Balai Desa')
            ->assertSeeText('Jl. Kenanga No. 2')
            ->assertDontSee('class="event-actions"', false)
            ->assertDontSeeText('Google Maps')
            ->assertDontSeeText('Petunjuk arah');
    }

    public function test_admin_preview_is_not_indexable_and_has_no_public_canonical(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create(['slug' => 'pratinjau-aulia']);

        $response = $this->actingAs($admin)->get(route('admin.invitations.preview', $invitation));

        $response->assertOk()
            ->assertSee('<meta name="robots" content="noindex,nofollow">', false)
            ->assertDontSee('<link rel="canonical"', false);
    }
}
