@extends('layouts.app')

@php
    $pageTitle = $invitation->seo_title ?: $invitation->bride_name.' & '.$invitation->groom_name;
    $pageDescription = $invitation->seo_description ?: 'Undangan pernikahan '.$invitation->bride_name.' dan '.$invitation->groom_name.'.';
@endphp

@section('title', $pageTitle)
@section('description', $pageDescription)
@section('social-title', $pageTitle)
@section('social-description', $pageDescription)
@section('robots', $preview ? 'noindex,nofollow' : 'index,follow')
@section('html-class', $preview ? 'admin-preview' : '')
@section('body-class', 'theme-'.$theme['key'])
@section('theme-color', $theme['theme_color'] ?? '#f7f4ed')
@section('theme-stylesheet', asset($theme['stylesheet']))

@php
    $hasGallery = in_array('gallery', $invitation->sections ?? [], true) && $invitation->media->isNotEmpty();
@endphp

@if (! $preview)
    @section('canonical', route('invitations.public', ['slug' => $invitation->slug]))
@endif

@section('navigation')
    @if (in_array('story', $invitation->sections ?? [], true))<a href="#cerita">Cerita</a>@endif
    @if (in_array('events', $invitation->sections ?? [], true))<a href="#acara">Acara</a>@endif
    @if ($hasGallery)<a href="#galeri">Galeri</a>@endif
    @if (! in_array('story', $invitation->sections ?? [], true) && ! in_array('events', $invitation->sections ?? [], true) && ! $hasGallery)<a href="{{ route('home') }}">Beranda</a>@endif
    @if ($preview)<a class="preview-exit-link" href="{{ $previewBackUrl }}" target="_top" aria-label="Keluar dari pratinjau admin">Keluar</a>@endif
@endsection

@section('content')
    @include($theme['view'], ['invitation' => $invitation])
@endsection

@push('scripts')
    <script src="{{ asset('js/invitation-motion.js') }}" defer></script>
@endpush
