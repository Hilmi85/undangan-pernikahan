@extends('layouts.app')

@section('title', 'Pilih Tema Undangan Pernikahan')
@section('description', 'Jelajahi 31 tema undangan, lihat demo langsung, dan hubungi admin untuk memesan tema pilihan.')
@section('robots', 'index,follow')
@section('body-class', 'theme-storefront')
@section('theme-stylesheet', asset('css/theme-catalog.css'))

@section('navigation')
    <a href="#koleksi">Koleksi tema</a>
    <a href="#kategori">Kategori</a>
@endsection

@php
    $activeCategory = $activeCategory ?? null;
    $activeCategorySlug = $activeCategory !== null ? \Illuminate\Support\Str::slug($activeCategory) : null;
    $allThemes = $themesByCategory->flatten(1);
    $totalThemeCount = $allThemes->count();
    $categoryCount = $themesByCategory->count();
    $startingPrice = $allThemes->pluck('price')->filter(static fn ($price): bool => is_numeric($price))->min();
    $activeCategoryThemeCount = $activeCategory !== null
        ? $themesByCategory->get($activeCategory, collect())->count()
        : $totalThemeCount;

    $categoryVisuals = [
        'Minimalist & Modern' => ['accent' => '#2d5941', 'soft' => '#e7f1ea', 'deep' => '#1d3a2a', 'icon' => 'minimal'],
        'Romantic & Botanical' => ['accent' => '#bd4c70', 'soft' => '#fbe8ee', 'deep' => '#7f2c49', 'icon' => 'flower'],
        'Luxury & Classic' => ['accent' => '#9c7428', 'soft' => '#f7eeda', 'deep' => '#674b16', 'icon' => 'diamond'],
        'Creative & Artistic' => ['accent' => '#6a4bc4', 'soft' => '#ede9fb', 'deep' => '#45308c', 'icon' => 'palette'],
        'Destination & Cultural' => ['accent' => '#b4572c', 'soft' => '#fbeadd', 'deep' => '#7a3719', 'icon' => 'compass'],
        'Playful & Pop' => ['accent' => '#cf2f68', 'soft' => '#ffe8f0', 'deep' => '#8c1541', 'icon' => 'bolt'],
        'Atmospheric & Cozy' => ['accent' => '#365f92', 'soft' => '#e6eff9', 'deep' => '#213c61', 'icon' => 'moon'],
    ];
    $defaultCategoryVisual = ['accent' => '#2d5941', 'soft' => '#e7f1ea', 'deep' => '#1d3a2a', 'icon' => 'minimal'];

    $categoryIcons = [
        'minimal' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 9h8M8 13h5"/></svg>',
        'flower' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="2.2"/><circle cx="12" cy="6.4" r="2"/><circle cx="12" cy="17.6" r="2"/><circle cx="6.4" cy="12" r="2"/><circle cx="17.6" cy="12" r="2"/></svg>',
        'diamond' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 4h10l4 6-9 10L3 10l4-6Z"/><path d="M3 10h18M9 4l3 16M15 4l-3 16"/></svg>',
        'palette' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a9 9 0 1 0 0 18c1.4 0 2-.9 2-1.9 0-.8-.4-1.4-.4-2.1 0-1 .8-1.8 2-1.8H17a4 4 0 0 0 4-4.1C20.7 6.3 16.7 3 12 3Z"/><circle cx="7.8" cy="10.5" r=".9"/><circle cx="10.4" cy="7.3" r=".9"/><circle cx="14.4" cy="7.4" r=".9"/><circle cx="17" cy="10.3" r=".9"/></svg>',
        'compass' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m15.6 8.4-2.2 5-5 2.2 2.2-5 5-2.2Z"/></svg>',
        'bolt' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2.5 4.5 13.5H10L9 21.5l8.5-11H12l1-8Z"/></svg>',
        'moon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.5 14.6A8.6 8.6 0 0 1 9.4 3.5 8.6 8.6 0 1 0 20.5 14.6Z"/><path d="M17 4v2.5M15.8 5.3h2.5"/></svg>',
    ];

    $typeIcons = [
        'animated' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 1.7 5 5 1.7-5 1.7-1.7 5-1.7-5-5-1.7 5-1.7L12 3Z"/><path d="m19 15 .8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8L19 15Z"/></svg>',
        'regular' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 19c.3-7 4.7-12.2 14-13.5C18 14 13.4 18.5 6.5 19"/><path d="M5 19c2.5-4.5 5.5-7.5 9-9.5"/></svg>',
    ];

    $previewIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>';
    $orderIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L4 20l1.2-4.2A8.5 8.5 0 1 1 21 11.5Z"/><path d="M9 9.5c.3 2.6 2.4 4.7 5 5l1.2-1.5-2-1-1 .8c-1-.5-1.8-1.3-2.3-2.3l.8-1-1-2L9 9.5Z"/></svg>';
    $allThemesIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5"/><rect x="13" y="13" width="7" height="7" rx="1.5"/></svg>';
@endphp

@section('content')
    <section class="theme-storefront-intro" aria-labelledby="theme-storefront-title">
        <span class="theme-storefront-sticker theme-storefront-sticker-sparkle theme-storefront-sticker-1" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.8 5 2.8 7.2 8 8-5.2.8-7.2 3-8 8-.8-5-2.8-7.2-8-8 5.2-.8 7.2-3 8-8Z"/></svg>
        </span>
        <span class="theme-storefront-sticker theme-storefront-sticker-flower theme-storefront-sticker-2" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="2.4"/><circle cx="12" cy="6" r="2.2"/><circle cx="12" cy="18" r="2.2"/><circle cx="6" cy="12" r="2.2"/><circle cx="18" cy="12" r="2.2"/></svg>
        </span>
        <span class="theme-storefront-sticker theme-storefront-sticker-ring theme-storefront-sticker-3" aria-hidden="true"></span>
        <span class="theme-storefront-sticker theme-storefront-sticker-sparkle theme-storefront-sticker-4" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.8 5 2.8 7.2 8 8-5.2.8-7.2 3-8 8-.8-5-2.8-7.2-8-8 5.2-.8 7.2-3 8-8Z"/></svg>
        </span>
        <span class="theme-storefront-sticker theme-storefront-sticker-heart theme-storefront-sticker-5" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"><path d="M12 20s-7-4.4-7-9.5A3.9 3.9 0 0 1 12 8a3.9 3.9 0 0 1 7 2.5C19 15.6 12 20 12 20Z"/></svg>
        </span>
        <span class="theme-storefront-sticker theme-storefront-sticker-mail theme-storefront-sticker-6" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"><rect x="3" y="5.5" width="18" height="13" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
        </span>

        <div class="theme-storefront-intro-copy">
            <p class="theme-storefront-eyebrow">Koleksi tema undangan</p>
            <h1 id="theme-storefront-title">Temukan tampilan yang paling mewakili <em>hari istimewa Anda.</em></h1>
            <p class="theme-storefront-intro-text">Lihat contoh setiap tema, cek harganya, lalu hubungi admin untuk memesan.</p>

            <div class="theme-storefront-hero-actions">
                <a class="theme-storefront-button theme-storefront-button-gold" href="#koleksi">
                    Jelajahi koleksi
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M6 13l6 6 6-6"/></svg>
                </a>
                <a class="theme-storefront-button theme-storefront-button-ghost" href="#kategori">Lihat kategori</a>
            </div>

            <ul class="theme-storefront-hero-stats" aria-label="Ringkasan katalog tema">
                <li>
                    <span class="theme-storefront-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5"/><rect x="13" y="13" width="7" height="7" rx="1.5"/></svg></span>
                    <span><strong>{{ $totalThemeCount }}</strong> tema</span>
                </li>
                <li>
                    <span class="theme-storefront-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M4 12h16M4 17h10"/></svg></span>
                    <span><strong>{{ $categoryCount }}</strong> kategori</span>
                </li>
                @if ($startingPrice !== null)
                    <li>
                        <span class="theme-storefront-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8Z"/><circle cx="7.5" cy="7.5" r="1.4"/></svg></span>
                        <span>Harga mulai <strong>Rp {{ number_format((int) $startingPrice, 0, ',', '.') }}</strong></span>
                    </li>
                @endif
            </ul>
        </div>
    </section>

    <nav id="kategori" class="theme-storefront-jump theme-storefront-filter" aria-label="Filter kategori tema">
        <div class="theme-storefront-filter-copy">
            <p class="theme-storefront-jump-label">Filter kategori</p>
            <p class="theme-storefront-filter-status" data-filter-status aria-live="polite">
                @if ($activeCategory !== null)
                    Menampilkan <strong>{{ $activeCategoryThemeCount }}</strong> tema dari kategori <strong>{{ $activeCategory }}</strong>.
                @else
                    Menampilkan <strong>{{ $totalThemeCount }}</strong> tema dari <strong>{{ $categoryCount }}</strong> kategori.
                @endif
            </p>
        </div>
        <div class="theme-storefront-jump-list">
            <a
                class="theme-storefront-jump-chip theme-storefront-filter-chip {{ $activeCategorySlug === null ? 'is-active' : '' }}"
                href="{{ route('themes.index') }}"
                data-theme-filter="all"
                @if ($activeCategorySlug === null) aria-current="page" @endif
                style="--cat-accent: #2d5941; --cat-soft: #e7f1ea;"
            >
                <span class="theme-storefront-jump-icon" aria-hidden="true">{!! $allThemesIcon !!}</span>
                <span>Semua tema</span>
                <small>{{ $totalThemeCount }}</small>
            </a>
            @foreach ($themesByCategory as $category => $themes)
                @php
                    $visual = $categoryVisuals[$category] ?? $defaultCategoryVisual;
                    $categoryIcon = $categoryIcons[$visual['icon']] ?? $categoryIcons['minimal'];
                    $categorySlug = \Illuminate\Support\Str::slug($category);
                @endphp
                <a
                    class="theme-storefront-jump-chip theme-storefront-filter-chip {{ $activeCategorySlug === $categorySlug ? 'is-active' : '' }}"
                    href="{{ route('themes.index', ['kategori' => $categorySlug]) }}"
                    data-theme-filter="{{ $categorySlug }}"
                    @if ($activeCategorySlug === $categorySlug) aria-current="page" @endif
                    style="--cat-accent: {{ $visual['accent'] }}; --cat-soft: {{ $visual['soft'] }};"
                >
                    <span class="theme-storefront-jump-icon" aria-hidden="true">{!! $categoryIcon !!}</span>
                    <span>{{ $category }}</span>
                    <small>{{ count($themes) }}</small>
                </a>
            @endforeach
        </div>
    </nav>

    <div id="koleksi" class="theme-storefront-collections">
        @foreach ($themesByCategory as $category => $themes)
            @php
                $visual = $categoryVisuals[$category] ?? $defaultCategoryVisual;
                $categoryIcon = $categoryIcons[$visual['icon']] ?? $categoryIcons['minimal'];
                $categorySlug = \Illuminate\Support\Str::slug($category);
            @endphp
            <section
                id="kategori-{{ $loop->index }}"
                class="theme-storefront-category"
                data-theme-category="{{ $categorySlug }}"
                data-theme-category-label="{{ $category }}"
                data-theme-count="{{ count($themes) }}"
                @if ($activeCategorySlug !== null && $activeCategorySlug !== $categorySlug) hidden @endif
                style="--cat-accent: {{ $visual['accent'] }}; --cat-soft: {{ $visual['soft'] }}; --cat-deep: {{ $visual['deep'] }};"
                aria-labelledby="theme-category-{{ $loop->index }}"
            >
                <div class="theme-storefront-category-heading" data-reveal="up">
                    <div class="theme-storefront-category-title">
                        <span class="theme-storefront-category-icon" aria-hidden="true">{!! $categoryIcon !!}</span>
                        <div>
                            <p class="theme-storefront-eyebrow">Koleksi</p>
                            <h2 id="theme-category-{{ $loop->index }}">{{ $category }}</h2>
                        </div>
                    </div>
                    <span class="theme-storefront-category-count">{{ count($themes) }} tema</span>
                </div>

                <div class="theme-storefront-grid" data-reveal-group>
                    @foreach ($themes as $theme)
                        @php
                            $themeType = $theme['theme_type'] ?? 'regular';
                            $typeIcon = $typeIcons[$themeType] ?? $typeIcons['regular'];
                        @endphp
                        <article class="theme-storefront-card" style="--theme-accent: {{ $theme['theme_color'] ?? '#6a806f' }}" data-reveal="up">
                            <div class="theme-storefront-preview">
                                <div class="theme-storefront-browser" aria-hidden="true">
                                    <span class="theme-storefront-browser-dots"><i></i><i></i><i></i></span>
                                    <span class="theme-storefront-browser-label">Demo langsung</span>
                                </div>
                                <iframe
                                    src="{{ $theme['demo_url'] }}"
                                    title="Demo tema {{ $theme['name'] }}"
                                    loading="lazy"
                                ></iframe>
                            </div>

                            <div class="theme-storefront-card-content">
                                <div class="theme-storefront-card-heading">
                                    <div>
                                        <p class="theme-storefront-type {{ $themeType === 'animated' ? 'is-animated' : 'is-regular' }}">
                                            <span class="theme-storefront-type-icon">{!! $typeIcon !!}</span>
                                            <span>{{ $theme['theme_type_label'] }}</span>
                                        </p>
                                        <h3>{{ $theme['name'] }}</h3>
                                    </div>
                                    <p class="theme-storefront-price">{{ $theme['price_label'] }}</p>
                                </div>

                                <p class="theme-storefront-description">{{ $theme['description'] }}</p>

                                <div class="theme-storefront-actions">
                                    <a class="theme-storefront-button theme-storefront-button-secondary" href="{{ route('themes.demo', ['themeKey' => $theme['key']]) }}">
                                        <span class="theme-storefront-button-icon">{!! $previewIcon !!}</span>
                                        <span>Coba tema</span>
                                    </a>
                                    @if ($theme['order_url'])
                                        <a class="theme-storefront-button theme-storefront-button-primary" href="{{ $theme['order_url'] }}" target="_blank" rel="noopener noreferrer">
                                            <span class="theme-storefront-button-icon">{!! $orderIcon !!}</span>
                                            <span>Order via WhatsApp</span>
                                        </a>
                                    @else
                                        <span class="theme-storefront-order-unavailable">WhatsApp admin belum dikonfigurasi</span>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/theme-storefront.js') }}" defer></script>
@endpush
