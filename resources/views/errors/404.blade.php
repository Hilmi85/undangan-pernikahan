@extends('layouts.app')

@section('title', 'Undangan tidak tersedia')
@section('description', 'Undangan yang Anda cari tidak tersedia atau belum diterbitkan.')
@section('body-class', 'page-not-found')

@section('navigation')
    <a href="{{ route('home') }}">Beranda</a>
@endsection

@section('content')
    <section class="not-found section-wrap" aria-labelledby="not-found-title">
        <p class="eyebrow">Tautan tidak tersedia</p>
        <h1 id="not-found-title">Undangan tidak ditemukan</h1>
        <p>Undangan mungkin belum diterbitkan, sudah tidak aktif, atau alamat yang dibuka keliru.</p>
        <a class="button button-dark" href="{{ route('home') }}">Kembali ke halaman utama</a>
    </section>
@endsection
