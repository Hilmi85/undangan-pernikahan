<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\InvitationThemePricing;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ThemeCatalogTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_root_route_redirects_visitors_to_the_public_theme_catalog(): void
    {
        $this->get(route('home'))
            ->assertRedirect(route('themes.index'));
    }

    public function test_public_catalog_shows_themes_prices_and_personalized_whatsapp_order_links(): void
    {
        config(['services.whatsapp.admin_number' => '087744976537']);

        $response = $this->get(route('themes.index'));

        $response->assertOk()
            ->assertViewHas('themesByCategory', fn ($themesByCategory): bool => $themesByCategory->flatten(1)->count() === 31)
            ->assertSeeText('Modern Minimalist')
            ->assertSeeText('Rp 30.000')
            ->assertSeeText('Rp 50.000')
            ->assertSeeText('Coba tema')
            ->assertSeeText('Order via WhatsApp')
            ->assertSee(
                'https://wa.me/6287744976537?text='.rawurlencode(
                    'Hi Admin, saya ingin order undangan dengan tema ini: Modern Minimalist. Harga: Rp 50.000.',
                ),
                false,
            );
    }

    public function test_public_catalog_shows_all_categories_without_a_filter(): void
    {
        $response = $this->get(route('themes.index'));

        $response->assertOk()
            ->assertViewHas('activeCategory', null)
            ->assertSee('data-theme-filter="all"', false);

        $this->assertCount(7, $this->visibleCategorySlugs((string) $response->getContent()));
    }

    public function test_public_catalog_filter_query_only_displays_the_selected_category(): void
    {
        $themesByCategory = collect(app(InvitationThemePricing::class)->catalog())->groupBy('category');

        foreach ($themesByCategory as $category => $themes) {
            $slug = Str::slug($category);
            $response = $this->get(route('themes.index', ['kategori' => $slug]));

            $response->assertOk()
                ->assertViewHas('activeCategory', $category)
                ->assertSee(
                    'Menampilkan <strong>'.count($themes).'</strong> tema dari kategori <strong>'.e($category).'</strong>.',
                    false,
                );

            $html = (string) $response->getContent();
            $this->assertSame([$slug], $this->visibleCategorySlugs($html));

            $activeChips = $this->xpath($html)->query(
                '//a[contains(concat(" ", normalize-space(@class), " "), " theme-storefront-filter-chip ")'
                .' and contains(concat(" ", normalize-space(@class), " "), " is-active ")]',
            );

            $this->assertSame(1, $activeChips->length);
            $this->assertSame($slug, $activeChips->item(0)?->getAttribute('data-theme-filter'));
            $this->assertSame('page', $activeChips->item(0)?->getAttribute('aria-current'));
        }
    }

    public function test_public_catalog_falls_back_to_all_themes_for_an_unknown_filter(): void
    {
        $response = $this->get(route('themes.index', ['kategori' => 'kategori-yang-tidak-ada']));

        $response->assertOk()
            ->assertViewHas('activeCategory', null);

        $this->assertCount(7, $this->visibleCategorySlugs((string) $response->getContent()));
    }

    public function test_public_catalog_omits_broken_order_links_when_whatsapp_is_not_configured(): void
    {
        config(['services.whatsapp.admin_number' => '']);

        $this->get(route('themes.index'))
            ->assertOk()
            ->assertDontSee('https://wa.me/', false)
            ->assertSeeText('WhatsApp admin belum dikonfigurasi');
    }

    public function test_theme_demo_uses_example_data_without_creating_an_invitation(): void
    {
        $response = $this->get(route('themes.demo', ['themeKey' => 'botanical-garden']));

        $response->assertOk()
            ->assertSee('theme-botanical-garden', false)
            ->assertSeeText('Nama Mempelai Wanita (contoh)')
            ->assertSeeText('Pratinjau Botanical Garden')
            ->assertSee('aria-label="Kembali ke katalog tema">Katalog</a>', false)
            ->assertSee('name="robots" content="noindex,nofollow"', false)
            ->assertDontSee('class="admin-preview"', false)
            ->assertDontSee('rel="canonical"', false);

        $this->assertDatabaseCount('invitations', 0);
    }

    public function test_theme_demo_shows_sample_gallery_photos_without_creating_an_invitation(): void
    {
        $response = $this->get(route('themes.demo', ['themeKey' => 'botanical-garden']));

        $response->assertOk()
            ->assertSee('id="galeri"', false)
            ->assertSee('href="#galeri"', false)
            ->assertSeeText('Galeri foto')
            ->assertSee('images/demo/prewedding-1.webp', false)
            ->assertSee('images/demo/prewedding-2.webp', false)
            ->assertSee('images/demo/prewedding-3.webp', false)
            ->assertSee('images/demo/prewedding-4.webp', false)
            ->assertSee('alt="Contoh foto pasangan mempelai dalam busana adat."', false)
            ->assertSee('loading="lazy"', false)
            ->assertSee('decoding="async"', false);

        $this->assertDatabaseCount('invitations', 0);
        $this->assertDatabaseCount('invitation_media', 0);
    }

    public function test_every_implemented_theme_has_a_public_demo(): void
    {
        $implementedThemes = array_filter(
            config('invitation-themes.themes'),
            static fn (array $theme): bool => $theme['status'] === 'implemented',
        );

        foreach (array_keys($implementedThemes) as $themeKey) {
            $this->get(route('themes.demo', ['themeKey' => $themeKey]))
                ->assertOk()
                ->assertSee('theme-'.$themeKey, false)
                ->assertSee('id="galeri"', false);
        }

        $this->assertDatabaseCount('invitations', 0);
        $this->assertDatabaseCount('invitation_media', 0);
    }

    public function test_theme_demo_banner_has_a_prominent_back_link_to_the_previous_page(): void
    {
        $response = $this->get(route('themes.demo', ['themeKey' => 'starter']));

        $response->assertOk()
            ->assertSee('class="theme-starter theme-demo-page"', false)
            ->assertSee('class="theme-demo-banner"', false)
            ->assertSee('class="theme-demo-back"', false)
            ->assertSee('href="'.route('themes.index').'"', false)
            ->assertSee('data-demo-back', false)
            ->assertSee('aria-label="Kembali ke halaman sebelumnya"', false)
            ->assertSeeText('Kembali')
            ->assertSeeText('Pratinjau Modern Minimalist · data yang tampil adalah contoh.')
            ->assertSee('js/theme-demo.js', false);
    }

    public function test_embedded_theme_demo_uses_the_compact_preview_scrollbar(): void
    {
        $response = $this->get(route('themes.demo', [
            'themeKey' => 'starter',
            'embed' => 1,
        ]));

        $response->assertOk()
            ->assertSee('<html lang="id" class="theme-demo-embed">', false)
            ->assertDontSee('class="admin-preview"', false)
            ->assertDontSee('class="theme-demo-banner"', false)
            ->assertDontSee('theme-demo-page', false)
            ->assertDontSee('data-demo-back', false)
            ->assertDontSee('js/theme-demo.js', false);
    }

    public function test_unknown_theme_demo_returns_not_found(): void
    {
        $this->get(route('themes.demo', ['themeKey' => 'theme-that-does-not-exist']))
            ->assertNotFound();
    }

    public function test_theme_price_settings_require_an_admin(): void
    {
        $this->get(route('admin.themes.pricing.edit'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_cannot_view_theme_price_settings(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->get(route('admin.themes.pricing.edit'))
            ->assertForbidden();
    }

    public function test_admin_can_update_theme_type_and_price(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $payload = $this->defaultThemePricingPayload();
        $payload['themes']['starter'] = [
            'theme_type' => 'animated',
            'price' => 62000,
        ];

        $response = $this->actingAs($admin)
            ->from(route('admin.themes.pricing.edit'))
            ->put(route('admin.themes.pricing.update'), $payload);

        $response->assertRedirect(route('admin.themes.pricing.edit'))
            ->assertSessionHas('status', 'Tipe dan harga tema berhasil disimpan.');
        $this->assertDatabaseHas('invitation_theme_prices', [
            'theme_key' => 'starter',
            'theme_type' => 'animated',
            'price' => 62000,
        ]);

        $this->actingAs($admin)
            ->get(route('themes.index'))
            ->assertSeeText('Rp 62.000');
    }

    public function test_admin_price_settings_reject_an_unknown_type_without_saving(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $payload = $this->defaultThemePricingPayload();
        $payload['themes']['starter']['theme_type'] = 'premium';
        $editUrl = route('admin.themes.pricing.edit');

        $response = $this->actingAs($admin)
            ->from($editUrl)
            ->put(route('admin.themes.pricing.update'), $payload);

        $response->assertRedirect($editUrl)
            ->assertSessionHasErrors('themes.starter.theme_type');
        $this->assertDatabaseCount('invitation_theme_prices', 0);
    }

    public function test_admin_price_settings_reject_an_unregistered_theme_key(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $payload = $this->defaultThemePricingPayload();
        $payload['themes']['unknown-theme'] = [
            'theme_type' => 'regular',
            'price' => 30000,
        ];
        $editUrl = route('admin.themes.pricing.edit');

        $response = $this->actingAs($admin)
            ->from($editUrl)
            ->put(route('admin.themes.pricing.update'), $payload);

        $response->assertRedirect($editUrl)
            ->assertSessionHasErrors('themes');
        $this->assertDatabaseCount('invitation_theme_prices', 0);
    }

    public function test_admin_price_settings_reject_negative_prices_without_saving(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $payload = $this->defaultThemePricingPayload();
        $payload['themes']['starter']['price'] = -1;
        $editUrl = route('admin.themes.pricing.edit');

        $response = $this->actingAs($admin)
            ->from($editUrl)
            ->put(route('admin.themes.pricing.update'), $payload);

        $response->assertRedirect($editUrl)
            ->assertSessionHasErrors('themes.starter.price');
        $this->assertDatabaseCount('invitation_theme_prices', 0);
    }

    public function test_theme_catalog_sidebar_marks_only_the_catalog_link_as_active(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.themes.index'));

        $response->assertOk()
            ->assertSee('class="admin-nav-group"', false)
            ->assertSee('class="admin-nav-link is-active"', false)
            ->assertSee('href="'.route('admin.themes.pricing.edit').'" class="admin-nav-sublink"', false)
            ->assertDontSee('class="admin-nav-sublink is-active"', false);
    }

    public function test_theme_pricing_sidebar_marks_only_the_pricing_submenu_as_active(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.themes.pricing.edit'));

        $response->assertOk()
            ->assertSee('class="admin-nav-group"', false)
            ->assertDontSee('class="admin-nav-link is-active"', false)
            ->assertSee('class="admin-nav-sublink is-active"', false)
            ->assertSee('aria-current="page"', false);
    }

    public function test_admin_can_view_pricing_controls_for_every_implemented_theme(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.themes.pricing.edit'));

        $response->assertOk()
            ->assertSeeText('Atur tipe dan harga tema')
            ->assertSeeText('Modern Minimalist')
            ->assertSeeText('Cozy Coffee')
            ->assertSee('name="themes[starter][theme_type]"', false)
            ->assertSee('name="themes[sakura-blossom][price]"', false);
    }

    /** @return list<string> */
    private function visibleCategorySlugs(string $html): array
    {
        $slugs = [];

        foreach ($this->xpath($html)->query('//*[@data-theme-category]') as $node) {
            if ($node instanceof \DOMElement && ! $node->hasAttribute('hidden')) {
                $slugs[] = $node->getAttribute('data-theme-category');
            }
        }

        return $slugs;
    }

    private function xpath(string $html): \DOMXPath
    {
        $document = new \DOMDocument;
        libxml_use_internal_errors(true);
        $document->loadHTML($html);
        libxml_clear_errors();

        return new \DOMXPath($document);
    }

    /** @return array{themes: array<string, array{theme_type: string, price: int}>} */
    private function defaultThemePricingPayload(): array
    {
        $themeKeys = array_keys(array_filter(
            config('invitation-themes.themes'),
            static fn (array $theme): bool => $theme['status'] === 'implemented',
        ));
        $themeValues = [];

        foreach ($themeKeys as $themeKey) {
            $themeValues[$themeKey] = [
                'theme_type' => 'regular',
                'price' => 30000,
            ];
        }

        return ['themes' => $themeValues];
    }
}
