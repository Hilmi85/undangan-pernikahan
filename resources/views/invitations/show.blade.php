@extends('layouts.app')

@php
    $isThemeDemo = $isThemeDemo ?? false;
    $isThemeDemoEmbed = $isThemeDemoEmbed ?? false;
    $pageTitle = $invitation->seo_title ?: $invitation->bride_name.' & '.$invitation->groom_name;
    $pageDescription = $invitation->seo_description ?: 'Undangan pernikahan '.$invitation->bride_name.' dan '.$invitation->groom_name.'.';

    if ($isThemeDemo) {
        $pageTitle = 'Demo tema '.$theme['name'];
        $pageDescription = 'Pratinjau tema '.$theme['name'].' dengan data contoh undangan.';
    }
@endphp

@section('title', $pageTitle)
@section('description', $pageDescription)
@section('social-title', $pageTitle)
@section('social-description', $pageDescription)
@section('robots', $preview || $isThemeDemo ? 'noindex,nofollow' : 'index,follow')
@section('html-class', $preview ? 'admin-preview' : ($isThemeDemoEmbed ? 'theme-demo-embed' : ''))
@section('body-class', 'theme-'.$theme['key'].($isThemeDemo && ! $isThemeDemoEmbed ? ' theme-demo-page' : ''))
@section('theme-color', $theme['theme_color'] ?? '#f7f4ed')
@section('theme-stylesheet', asset($theme['stylesheet']))

@php
    $hasGallery = in_array('gallery', $invitation->sections ?? [], true) && $invitation->media->isNotEmpty();
@endphp

@if (! $preview && ! $isThemeDemo)
    @section('canonical', route('invitations.public', ['slug' => $invitation->slug]))
@endif

@section('navigation')
    @if (in_array('story', $invitation->sections ?? [], true))<a href="#cerita">Cerita</a>@endif
    @if (in_array('events', $invitation->sections ?? [], true))<a href="#acara">Acara</a>@endif
    @if ($hasGallery)<a href="#galeri">Galeri</a>@endif
    @if (! in_array('story', $invitation->sections ?? [], true) && ! in_array('events', $invitation->sections ?? [], true) && ! $hasGallery)<a href="{{ route('home') }}">Beranda</a>@endif
    @if ($preview)<a class="preview-exit-link" href="{{ $previewBackUrl }}" target="_top" aria-label="Keluar dari pratinjau admin">Keluar</a>
    @elseif ($isThemeDemo)<a class="preview-exit-link" href="{{ $previewBackUrl }}" target="_top" aria-label="Kembali ke katalog tema">Katalog</a>@endif
@endsection

@section('content')
    @if ($isThemeDemo && ! $isThemeDemoEmbed)
        <aside class="theme-demo-banner" aria-label="Informasi pratinjau tema">
            <a
                class="theme-demo-back"
                href="{{ $previewBackUrl }}"
                data-demo-back
                aria-label="Kembali ke halaman sebelumnya"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m11 6-6 6 6 6"/></svg>
                <span>Kembali</span>
            </a>
            <p class="theme-demo-banner-text">Pratinjau {{ $theme['name'] }} · data yang tampil adalah contoh.</p>
            <span class="theme-demo-banner-spacer" aria-hidden="true"></span>
        </aside>
    @endif
    @include($theme['view'], ['invitation' => $invitation])
@endsection

@push('scripts')
    <script src="{{ asset('js/invitation-motion.js') }}" defer></script>
    @if ($isThemeDemo && ! $isThemeDemoEmbed)
        <script src="{{ asset('js/theme-demo.js') }}" defer></script>
    @endif
@endpush
