@extends('admin.layouts.app')

@section('title', 'Atur harga tema')

@section('content')
    <div class="page-heading">
        <div>
            <p class="admin-eyebrow">Katalog tema</p>
            <h1>Atur tipe dan harga tema</h1>
            <p class="muted">Pilih jenis dan harga untuk setiap tema yang sudah tersedia. Perubahan tampil pada katalog publik.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="notice notice-error" role="alert">
            Periksa kembali jenis dan harga tema yang dimasukkan.
        </div>
    @endif

    <form action="{{ route('admin.themes.pricing.update') }}" method="post" class="theme-pricing-form">
        @csrf
        @method('PUT')

        @foreach ($themesByCategory as $category => $themes)
            <section class="panel theme-pricing-section" aria-labelledby="pricing-category-{{ $loop->index }}">
                <div class="panel-heading">
                    <div>
                        <p class="admin-eyebrow">Pengaturan harga</p>
                        <h2 id="pricing-category-{{ $loop->index }}">{{ $category }}</h2>
                    </div>
                    <span class="muted">{{ count($themes) }} tema</span>
                </div>

                <div class="theme-pricing-grid">
                    @foreach ($themes as $themeKey => $theme)
                        @php
                            $themeKey = $theme['key'];
                            $typeField = 'themes.'.$themeKey.'.theme_type';
                            $priceField = 'themes.'.$themeKey.'.price';
                        @endphp
                        <article class="theme-pricing-card">
                            <div class="theme-pricing-card-heading">
                                <h3>{{ $theme['name'] }}</h3>
                                <span>{{ $theme['key'] }}</span>
                            </div>

                            <div class="theme-pricing-fields">
                                <div class="field">
                                    <label for="theme-type-{{ $themeKey }}">Jenis tema</label>
                                    <select id="theme-type-{{ $themeKey }}" name="themes[{{ $themeKey }}][theme_type]" aria-describedby="theme-type-help-{{ $themeKey }}">
                                        <option value="regular" @selected(old($typeField, $theme['theme_type']) === 'regular')>Reguler</option>
                                        <option value="animated" @selected(old($typeField, $theme['theme_type']) === 'animated')>Animasi</option>
                                    </select>
                                    <small id="theme-type-help-{{ $themeKey }}">Pilih Reguler atau Animasi.</small>
                                    @error($typeField)<span class="field-error">{{ $message }}</span>@enderror
                                </div>

                                <div class="field">
                                    <label for="theme-price-{{ $themeKey }}">Harga (rupiah)</label>
                                    <input id="theme-price-{{ $themeKey }}" name="themes[{{ $themeKey }}][price]" type="number" min="0" max="1000000000" step="1" value="{{ old($priceField, $theme['price']) }}" inputmode="numeric">
                                    @error($priceField)<span class="field-error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endforeach

        <div class="theme-pricing-save-bar">
            <p>Default: Reguler Rp 30.000 dan Animasi Rp 50.000. Harga bisa disesuaikan per tema.</p>
            <button class="button button-primary" type="submit"><x-admin.icon name="save" /><span>Simpan harga tema</span></button>
        </div>
    </form>
@endsection
