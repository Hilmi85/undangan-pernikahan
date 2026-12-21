<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\User;
use App\Support\InvitationThemeRegistry;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class InvitationThemeTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_theme_catalog_lists_the_full_catalog_and_implementation_counts(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.themes.index'));

        $response->assertOk()
            ->assertViewHas('totalThemeCount', 31)
            ->assertViewHas('implementedThemeCount', 31)
            ->assertViewHas('plannedThemeCount', 0)
            ->assertSeeText('Modern Minimalist')
            ->assertSeeText('Modern Editorial')
            ->assertSeeText('Monochrome')
            ->assertSeeText('Botanical Garden')
            ->assertSeeText('Sakura Blossom')
            ->assertSeeText('Comic Hero')
            ->assertSeeText('Ocean Cartoon')
            ->assertSeeText('Pixel Arcade')
            ->assertSeeText('Cosmic Nebula')
            ->assertSeeText('Cozy Coffee')
            ->assertSeeText('Javanese Heritage')
            ->assertSeeText('Polaroid Memories')
            ->assertSeeText('Scandinavian')
            ->assertSeeText('Bauhaus Modern')
            ->assertSee('class="admin-filter-search-control"', false)
            ->assertSee('class="admin-filter-chip"', false)
            ->assertSee('class="theme-filter-actions"', false)
            ->assertDontSeeText('Pratinjau belum tersedia');
    }

    public function test_admin_theme_catalog_previews_every_implemented_theme_with_the_first_invitation(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create([
            'slug' => 'andi-bima',
            'bride_name' => 'Andi',
            'groom_name' => 'Bima',
        ]);
        Invitation::factory()->create(['slug' => 'zara-yuni']);

        $response = $this->actingAs($admin)->get(route('admin.themes.index'));

        $response->assertOk()
            ->assertDontSee('id="theme-invitation"', false)
            ->assertSeeText('Semua pratinjau memakai data Andi & Bima');

        foreach (app(InvitationThemeRegistry::class)->implemented() as $themeKey => $theme) {
            $response->assertSee('src="'.route('admin.invitations.preview', [
                'invitation' => $invitation,
                'theme' => $themeKey,
            ]).'"', false)
                ->assertSee('title="Pratinjau langsung tema '.$theme['name'].' untuk Andi dan Bima"', false);
        }
    }

    /** @return array<string, array{string, string, string}> */
    public static function implementedThemeCases(): array
    {
        return [
            'modern minimalist' => ['starter', 'starter.css', 'Undangan'],
            'modern editorial' => ['modern-editorial', 'editorial.css', 'Sebuah perayaan'],
            'monochrome' => ['monochrome', 'monochrome.css', 'edisi monokrom'],
            'botanical garden' => ['botanical-garden', 'botanical.css', 'Hari bahagia kami'],
            'sakura blossom' => ['sakura-blossom', 'sakura.css', 'musim bunga sakura'],
            'comic hero' => ['comic-hero', 'comic.css', 'Edisi spesial'],
            'ocean cartoon' => ['ocean-cartoon', 'ocean.css', 'dunia bawah laut'],
            'pixel arcade' => ['pixel-arcade', 'pixel.css', 'mode 2 pemain'],
            'cosmic nebula' => ['cosmic-nebula', 'cosmic.css', 'di bawah langit malam'],
            'cozy coffee' => ['cozy-coffee', 'coffee.css', 'hangat seperti kopi'],
            'scandinavian' => ['scandinavian', 'scandinavian.css', 'Scandinavian'],
            'bauhaus modern' => ['bauhaus-modern', 'bauhaus-modern.css', 'Bauhaus Modern'],
            'soft romantic' => ['soft-romantic', 'soft-romantic.css', 'Soft Romantic'],
            'floral watercolor' => ['floral-watercolor', 'floral-watercolor.css', 'Floral Watercolor'],
            'olive garden' => ['olive-garden', 'olive-garden.css', 'Olive Garden'],
            'vintage floral' => ['vintage-floral', 'vintage-floral.css', 'Vintage Floral'],
            'luxury gold' => ['luxury-gold', 'luxury-gold.css', 'Luxury Gold'],
            'black tie' => ['black-tie', 'black-tie.css', 'Black Tie'],
            'art deco' => ['art-deco', 'art-deco.css', 'Art Deco'],
            'royal classic' => ['royal-classic', 'royal-classic.css', 'Royal Classic'],
            'emerald luxury' => ['emerald-luxury', 'emerald-luxury.css', 'Emerald Luxury'],
            'colorful modern' => ['colorful-modern', 'colorful-modern.css', 'Colorful Modern'],
            'watercolor dream' => ['watercolor-dream', 'watercolor-dream.css', 'Watercolor Dream'],
            'retro romance' => ['retro-romance', 'retro-romance.css', 'Retro Romance'],
            'newspaper wedding' => ['newspaper-wedding', 'newspaper-wedding.css', 'Newspaper Wedding'],
            'polaroid memories' => ['polaroid-memories', 'polaroid-memories.css', 'Polaroid Memories'],
            'mediterranean' => ['mediterranean', 'mediterranean.css', 'Mediterranean'],
            'coastal elegance' => ['coastal-elegance', 'coastal-elegance.css', 'Coastal Elegance'],
            'rustic elegance' => ['rustic-elegance', 'rustic-elegance.css', 'Rustic Elegance'],
            'javanese heritage' => ['javanese-heritage', 'javanese-heritage.css', 'Javanese Heritage'],
            'nusantara elegance' => ['nusantara-elegance', 'nusantara-elegance.css', 'Nusantara Elegance'],
        ];
    }

    #[DataProvider('implementedThemeCases')]
    public function test_public_page_renders_each_implemented_theme(string $themeKey, string $stylesheet, string $distinctiveText): void
    {
        $invitation = Invitation::factory()->create([
            'slug' => 'tema-'.$themeKey,
            'theme_key' => $themeKey,
            'status' => Invitation::STATUS_PUBLISHED,
            'published_at' => now(),
            'sections' => [],
        ]);

        $response = $this->get(route('invitations.public', ['slug' => $invitation->slug]));

        $response->assertOk()
            ->assertSee('theme-'.$themeKey, false)
            ->assertDontSee('class="admin-preview"', false)
            ->assertSee('css/themes/'.$stylesheet, false)
            ->assertSeeText($distinctiveText);
    }

    #[DataProvider('implementedThemeCases')]
    public function test_admin_preview_fills_missing_invitation_content_for_each_implemented_theme(string $themeKey, string $stylesheet, string $distinctiveText): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create([
            'slug' => 'pratinjau-kosong-'.$themeKey,
            'bride_name' => '',
            'groom_name' => '',
            'welcome_message' => null,
            'closing_message' => null,
            'wedding_date' => null,
            'sections' => ['story', 'events'],
        ]);

        $response = $this->actingAs($admin)->get(route('admin.invitations.preview', [
            'invitation' => $invitation,
            'theme' => $themeKey,
        ]));

        $response->assertOk()
            ->assertSee('theme-'.$themeKey, false)
            ->assertSee('css/themes/'.$stylesheet, false)
            ->assertSeeText($distinctiveText)
            ->assertSeeText('Nama Mempelai Wanita (contoh)')
            ->assertSeeText('Nama Mempelai Pria (contoh)')
            ->assertSeeText('Contoh sambutan pratinjau.')
            ->assertSeeText('Nama ayah mempelai wanita (contoh)')
            ->assertSeeText('Akad Nikah (contoh)')
            ->assertSeeText('Resepsi (contoh)')
            ->assertSeeText('Tanggal pernikahan belum diisi.')
            ->assertSeeText('Contoh pesan penutup pratinjau.');

        $this->assertDatabaseHas('invitations', [
            'id' => $invitation->id,
            'bride_name' => '',
            'groom_name' => '',
            'welcome_message' => null,
        ]);
        $this->assertDatabaseCount('wedding_events', 0);
    }

    public function test_public_theme_stylesheets_target_the_body_classes_rendered_for_each_theme(): void
    {
        $implementedThemes = app(InvitationThemeRegistry::class)->implemented();
        $sharedStylesheet = file_get_contents(public_path('css/app.css'));

        $this->assertCount(31, $implementedThemes);
        $this->assertIsString($sharedStylesheet);
        $this->assertStringContainsString('prefers-reduced-motion', $sharedStylesheet);
        $this->assertStringContainsString('html.admin-preview::-webkit-scrollbar', $sharedStylesheet);
        $this->assertStringContainsString('html.admin-preview::-webkit-scrollbar-button', $sharedStylesheet);

        foreach ($implementedThemes as $themeKey => $theme) {
            $stylesheetPath = public_path($theme['stylesheet']);
            $viewPath = resource_path('views/'.str_replace('.', '/', $theme['view']).'.blade.php');

            $this->assertFileExists($viewPath, "View tema {$themeKey} belum tersedia.");
            $this->assertFileExists($stylesheetPath, "Stylesheet tema {$themeKey} belum tersedia.");

            $stylesheet = file_get_contents($stylesheetPath);

            $this->assertIsString($stylesheet);
            $this->assertStringContainsString('body.theme-'.$themeKey, $stylesheet);

            if ($theme['view'] === 'invitations.themes.catalog') {
                $this->assertStringContainsString("@import './catalog-base.css';", $stylesheet);
                $this->assertStringContainsString('@media (max-width: 700px)', $stylesheet);
            }
        }
    }

    public function test_invitation_forms_offer_every_implemented_theme(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create(['theme_key' => 'starter']);
        $implementedThemeKeys = array_keys(app(InvitationThemeRegistry::class)->implemented());

        foreach ([route('admin.invitations.create'), route('admin.invitations.edit', $invitation)] as $url) {
            $response = $this->actingAs($admin)->get($url);

            $response->assertOk();

            foreach ($implementedThemeKeys as $themeKey) {
                $response->assertSee('value="'.$themeKey.'"', false);
            }

        }
    }

    public function test_public_theme_escapes_parent_names_in_the_shared_family_block(): void
    {
        $dangerousName = '<script>alert(1)</script>';
        $invitation = Invitation::factory()->create([
            'slug' => 'tema-keluarga',
            'bride_father_name' => $dangerousName,
            'theme_key' => 'starter',
            'status' => Invitation::STATUS_PUBLISHED,
            'published_at' => now(),
            'sections' => ['story'],
        ]);

        $response = $this->get(route('invitations.public', ['slug' => $invitation->slug]));

        $response->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee($dangerousName, false);
    }

    public function test_admin_theme_catalog_filters_by_category_and_status(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.themes.index', [
            'category' => 'Minimalist & Modern',
            'status' => 'implemented',
        ]));

        $response->assertOk()
            ->assertViewHas('filteredThemeCount', 5)
            ->assertSeeText('Modern Minimalist')
            ->assertSeeText('Modern Editorial')
            ->assertSeeText('Monochrome')
            ->assertSeeText('Scandinavian')
            ->assertSeeText('Bauhaus Modern')
            ->assertDontSeeText('Botanical Garden');
    }

    public function test_admin_theme_catalog_search_matches_visual_direction(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.themes.index', [
            'search' => 'timeline',
        ]));

        $response->assertOk()
            ->assertViewHas('filteredThemeCount', 1)
            ->assertSeeText('Modern Editorial')
            ->assertDontSeeText('Botanical Garden');
    }

    public function test_theme_cards_have_no_unavailable_preview_state(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.themes.index'));
        $adminStylesheet = file_get_contents(public_path('css/admin.css'));

        $response->assertOk()
            ->assertSeeText('Minimalist & Modern')
            ->assertSee('class="theme-category-pill"', false)
            ->assertSeeText('Siap digunakan')
            ->assertDontSeeText('Tata letak lapang dengan tipografi serif')
            ->assertDontSeeText('Hero simetris dan tenang')
            ->assertDontSeeText('Arah visual')
            ->assertDontSeeText('Aset dan lisensi')
            ->assertDontSeeText('Tes fitur tersedia.')
            ->assertDontSeeText('Pratinjau belum tersedia')
            ->assertDontSeeText('Belum tersedia untuk dipilih atau dipratinjau.')
            ->assertSeeText('Buat undangan agar setiap tema dapat menampilkan data aktual.')
            ->assertDontSee('<iframe', false)
            ->assertSee(route('admin.invitations.create', ['theme' => 'soft-romantic']), false)
            ->assertSee(route('admin.invitations.create', ['theme' => 'javanese-heritage']), false);

        $this->assertIsString($adminStylesheet);
        $this->assertStringContainsString('.theme-catalog-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr));', $adminStylesheet);
        $this->assertStringContainsString('aspect-ratio: 16 / 9', $adminStylesheet);
    }

    public function test_guest_cannot_access_admin_theme_catalog(): void
    {
        $response = $this->get(route('admin.themes.index'));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_preselect_an_implemented_theme_for_a_new_invitation(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.invitations.create', [
            'theme' => 'soft-romantic',
        ]));

        $response->assertOk()
            ->assertViewHas('selectedThemeKey', 'soft-romantic')
            ->assertSee('value="soft-romantic" selected', false);
    }

    public function test_catalog_offers_preview_and_editor_links_for_a_selected_invitation(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create(['slug' => 'aulia-bima']);

        $response = $this->actingAs($admin)->get(route('admin.themes.index', [
            'invitation' => $invitation->id,
        ]));

        $response->assertOk()
            ->assertSee(route('admin.invitations.preview', [
                'invitation' => $invitation,
                'theme' => 'modern-editorial',
            ]), false)
            ->assertSee(route('admin.invitations.edit', [
                'invitation' => $invitation,
                'theme' => 'modern-editorial',
            ]), false);
    }

    public function test_admin_can_save_an_implemented_theme_on_an_invitation(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(route('admin.invitations.store'), [
            'slug' => 'andi-siti',
            'bride_name' => 'Siti',
            'groom_name' => 'Andi',
            'theme_key' => 'javanese-heritage',
        ]);

        $response->assertRedirect(route('admin.invitations.index'));
        $this->assertDatabaseHas('invitations', [
            'slug' => 'andi-siti',
            'theme_key' => 'javanese-heritage',
        ]);
    }

    public function test_admin_cannot_save_a_theme_that_is_not_implemented(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $createUrl = route('admin.invitations.create');

        $response = $this->actingAs($admin)
            ->from($createUrl)
            ->post(route('admin.invitations.store'), [
                'slug' => 'andi-siti',
                'bride_name' => 'Siti',
                'groom_name' => 'Andi',
                'theme_key' => 'theme-that-does-not-exist',
            ]);

        $response->assertRedirect($createUrl)->assertSessionHasErrors('theme_key');
        $this->assertDatabaseCount('invitations', 0);
    }

    public function test_admin_can_preview_another_theme_without_changing_the_saved_theme(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create([
            'slug' => 'aulia-bima',
            'theme_key' => 'starter',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.invitations.preview', [
            'invitation' => $invitation,
            'theme' => 'botanical-garden',
        ]));

        $response->assertOk()
            ->assertSee('theme-botanical-garden', false)
            ->assertSee('class="admin-preview"', false)
            ->assertSeeText('Keluar')
            ->assertSee('class="preview-exit-link"', false)
            ->assertDontSee('preview-toolbar', false)
            ->assertSee(route('admin.themes.index', ['invitation' => $invitation]), false)
            ->assertSee('target="_top"', false);
        $this->assertSame('starter', $invitation->fresh()->theme_key);
    }

    public function test_admin_cannot_preview_a_theme_that_is_not_implemented(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create(['slug' => 'draft-undangan']);
        $editUrl = route('admin.invitations.edit', $invitation);

        $response = $this->actingAs($admin)
            ->from($editUrl)
            ->get(route('admin.invitations.preview', [
                'invitation' => $invitation,
                'theme' => 'theme-that-does-not-exist',
            ]));

        $response->assertRedirect($editUrl)->assertSessionHasErrors('theme');
    }

    public function test_public_page_falls_back_to_the_default_for_an_unavailable_saved_theme(): void
    {
        $invitation = Invitation::factory()->create([
            'slug' => 'undangan-lama',
            'theme_key' => 'theme-that-does-not-exist',
            'status' => Invitation::STATUS_PUBLISHED,
            'published_at' => now(),
            'sections' => [],
        ]);

        $response = $this->get(route('invitations.public', ['slug' => $invitation->slug]));

        $response->assertOk()
            ->assertSee('theme-starter', false)
            ->assertDontSee('theme-that-does-not-exist', false);
    }
}
