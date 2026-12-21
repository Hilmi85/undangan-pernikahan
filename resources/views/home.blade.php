@extends('layouts.app')

@section('title', 'Undangan Pernikahan — Nama Mempelai')

@section('navigation')
    <a href="#cerita">Cerita</a>
    <a href="#acara">Acara</a>
    <a href="{{ route('themes.index') }}">Jelajahi tema</a>
@endsection

@section('content')
    <section class="hero" aria-labelledby="hero-title">
        <div class="hero-ornament" aria-hidden="true"><span></span><span></span><span></span></div>
        <p class="eyebrow">Dengan penuh kebahagiaan</p>
        <h1 id="hero-title">Undangan<br><em>Pernikahan</em></h1>
        <div class="hero-rule" aria-hidden="true"></div>
        <p class="couple-names">Nama Mempelai Pria <span>&amp;</span><br>Nama Mempelai Wanita</p>
        <p class="event-date">Hari <span>•</span> Tanggal <span>•</span> Tahun</p>
        <a class="button button-light" href="#acara">Lihat detail acara <span aria-hidden="true">↓</span></a>
    </section>

    <section class="intro section-wrap" id="cerita" aria-labelledby="story-title">
        <p class="eyebrow">Sebuah awal yang baru</p>
        <h2 id="story-title">Dua hati, satu perjalanan.</h2>
        <p class="intro-copy">Dengan memohon rahmat dan berkah Tuhan Yang Maha Esa, kami mengundang keluarga dan sahabat untuk hadir dan berbagi kebahagiaan pada hari istimewa kami.</p>
        <p class="signature">Nama Mempelai Pria <span>&amp;</span> Nama Mempelai Wanita</p>
    </section>

    <section class="event-section" id="acara" aria-labelledby="event-title">
        <div class="section-wrap">
            <p class="eyebrow">Catat waktunya</p>
            <h2 id="event-title">Rangkaian acara</h2>
            <div class="event-grid">
                <article class="event-card">
                    <p class="event-number">01</p>
                    <h3>Akad Nikah</h3>
                    <p>Hari, tanggal, dan waktu acara</p>
                    <p class="event-location">Nama tempat<br>Alamat lengkap</p>
                </article>
                <article class="event-card">
                    <p class="event-number">02</p>
                    <h3>Resepsi</h3>
                    <p>Hari, tanggal, dan waktu acara</p>
                    <p class="event-location">Nama tempat<br>Alamat lengkap</p>
                </article>
            </div>
            <p class="event-note">Silakan sesuaikan nama, tanggal, waktu, dan lokasi dengan detail acara sebenarnya.</p>
        </div>
    </section>

    <section class="closing section-wrap" aria-labelledby="closing-title">
        <p class="eyebrow">Kehadiran Anda adalah kebahagiaan bagi kami</p>
        <h2 id="closing-title">Sampai jumpa di hari bahagia.</h2>
        <p>Terima kasih atas doa dan restu yang diberikan.</p>
    </section>
@endsection
