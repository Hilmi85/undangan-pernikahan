@extends('admin.layouts.app')

@section('title', 'Katalog tema')

@section('content')
    <div class="page-heading">
        <div>
            <p class="admin-eyebrow">Tampilan undangan</p>
            <h1>Katalog tema</h1>
            <p class="muted">Bandingkan tema aktif lewat pratinjau langsung dengan data undangan.</p>
        </div>
        <div class="invitation-heading-actions">
            <a class="button button-secondary" href="{{ route('admin.themes.pricing.edit') }}"><x-admin.icon name="price" /><span>Atur tipe dan harga</span></a>
            <a class="button button-primary" href="{{ route('admin.invitations.create') }}"><x-admin.icon name="add" /><span>Buat undangan</span></a>
        </div>
    </div>

    <section class="stat-grid theme-stat-grid" aria-label="Ringkasan katalog tema">
        <article class="stat-card"><span>Jumlah tema</span><strong>{{ $totalThemeCount }}</strong></article>
        <article class="stat-card"><span>Siap digunakan</span><strong>{{ $implementedThemeCount }}</strong></article>
        <article class="stat-card"><span>Dalam rencana</span><strong>{{ $plannedThemeCount }}</strong></article>
    </section>

    <form action="{{ route('admin.themes.index') }}" method="get" class="panel admin-filter-panel theme-filter-panel" aria-label="Filter katalog tema">
        <div class="theme-filter-grid">
            <div class="field theme-filter-search-field">
                <label class="sr-only" for="theme-search">Cari tema</label>
                <div class="admin-filter-search-control">
                    <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10.8" cy="10.8" r="6.8" /><path d="m16 16 4 4" /></svg>
                    <input id="theme-search" name="search" type="search" value="{{ $filters['search'] }}" placeholder="Cari nama, kategori, atau arah visual">
                </div>
            </div>
            <div class="field theme-filter-category-field">
                <label class="sr-only" for="theme-category">Filter kategori tema</label>
                <div class="admin-filter-chip">
                    <select id="theme-category" class="admin-filter-select" name="category">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected($filters['category'] === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                    <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m7 10 5 5 5-5" /></svg>
                </div>
            </div>
            <div class="field theme-filter-status-field">
                <label class="sr-only" for="theme-status">Filter status tema</label>
                <div class="admin-filter-chip">
                    <select id="theme-status" class="admin-filter-select" name="status">
                        <option value="">Semua status</option>
                        <option value="implemented" @selected($filters['status'] === 'implemented')>Siap digunakan</option>
                        <option value="planned" @selected($filters['status'] === 'planned')>Dalam rencana</option>
                    </select>
                    <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m7 10 5 5 5-5" /></svg>
                </div>
            </div>
            <div class="theme-filter-actions">
                <button class="button button-primary" type="submit"><x-admin.icon name="filter" /><span>Terapkan</span></button>
                <a class="button button-quiet theme-reset-button" href="{{ route('admin.themes.index') }}"><x-admin.icon name="reset" /><span>Reset</span></a>
            </div>
        </div>
    </form>

    @if ($selectedInvitation)
        <div class="notice notice-success theme-context-notice" role="status">
            Semua pratinjau memakai data <strong>{{ $selectedInvitation->bride_name }} &amp; {{ $selectedInvitation->groom_name }}</strong>
            (<code>/{{ $selectedInvitation->slug }}</code>). Tema undangan tidak berubah sampai disimpan dari editor.
        </div>
    @else
        <div class="notice theme-context-notice" role="status">
            Belum ada undangan untuk dipratinjau. <a class="text-link" href="{{ route('admin.invitations.create') }}">Buat undangan</a> agar setiap tema dapat menampilkan data aktual.
        </div>
    @endif

    <p class="muted theme-result-count">Menampilkan {{ $filteredThemeCount }} dari {{ $totalThemeCount }} tema.</p>

    @forelse ($themesByCategory as $category => $categoryThemes)
        <section class="theme-category-section" aria-labelledby="theme-category-{{ $loop->index }}">
            <div class="theme-category-heading">
                <div><p class="admin-eyebrow">Koleksi tema</p><h2 id="theme-category-{{ $loop->index }}">{{ $category }}</h2></div>
                <span class="muted">{{ count($categoryThemes) }} tema</span>
            </div>

            <div class="theme-catalog-grid">
                @foreach ($categoryThemes as $themeKey => $theme)
                    @php
                        $isImplemented = $theme['status'] === 'implemented';
                    @endphp
                    <article class="theme-card">
                        <div class="theme-card-preview" style="--theme-accent: {{ $theme['theme_color'] ?? '#9aa69b' }}">
                            @if ($isImplemented && $selectedInvitation)
                                <iframe
                                    class="theme-preview-frame"
                                    src="{{ route('admin.invitations.preview', ['invitation' => $selectedInvitation, 'theme' => $themeKey]) }}"
                                    title="Pratinjau langsung tema {{ $theme['name'] }} untuk {{ $selectedInvitation->bride_name }} dan {{ $selectedInvitation->groom_name }}"
                                    loading="lazy"
                                ></iframe>
                            @elseif ($isImplemented)
                                <div class="theme-preview-empty">
                                    <span>Pratinjau langsung</span>
                                    <strong>Pilih data undangan untuk melihat tema ini.</strong>
                                </div>
                            @else
                                <div class="theme-concept-note"><span>Arah desain</span><strong>Pratinjau belum tersedia</strong></div>
                            @endif
                        </div>

                        <div class="theme-card-content">
                            <div class="theme-card-heading">
                                <div>
                                    <span class="theme-category-pill">{{ $category }}</span>
                                    <p class="theme-card-key">{{ $themeKey }}</p>
                                    <h3>{{ $theme['name'] }}</h3>
                                </div>
                                <span class="theme-status-pill {{ $isImplemented ? 'theme-status-ready' : 'theme-status-planned' }}">{{ $isImplemented ? 'Siap digunakan' : 'Dalam rencana' }}</span>
                            </div>
                            <div class="theme-card-actions">
                                @if ($isImplemented)
                                    @if ($selectedInvitation)
                                        <a class="button button-secondary button-small theme-card-action-button" href="{{ route('admin.invitations.preview', ['invitation' => $selectedInvitation, 'theme' => $themeKey]) }}"><x-admin.icon name="preview" /><span>Pratinjau tema</span></a>
                                        <a class="button button-secondary button-small theme-card-action-button" href="{{ route('admin.invitations.edit', ['invitation' => $selectedInvitation, 'theme' => $themeKey]) }}"><x-admin.icon name="edit" /><span>Pilih di editor</span></a>
                                    @else
                                        <a class="button button-secondary button-small theme-card-action-button" href="{{ route('admin.invitations.create', ['theme' => $themeKey]) }}"><x-admin.icon name="add" /><span>Gunakan pada undangan baru</span></a>
                                    @endif
                                    @if ($selectedInvitation && $selectedInvitation->theme_key === $themeKey)
                                        <span class="theme-current-label">Tema tersimpan saat ini</span>
                                    @endif
                                @else
                                    <span class="muted">Belum tersedia untuk dipilih atau dipratinjau.</span>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @empty
        <section class="panel empty-state" aria-live="polite">
            <h2>Tema tidak ditemukan</h2>
            <p>Coba kata kunci atau filter kategori yang berbeda.</p>
        </section>
    @endforelse
@endsection
