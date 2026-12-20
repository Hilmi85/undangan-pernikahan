@extends('admin.layouts.app')

@section('title', 'Katalog tema')

@section('content')
    <div class="page-heading">
        <div>
            <p class="admin-eyebrow">Tampilan undangan</p>
            <h1>Katalog tema</h1>
            <p class="muted">Bandingkan tema aktif lewat pratinjau langsung dengan data undangan.</p>
        </div>
        <a class="button button-primary" href="{{ route('admin.invitations.create') }}">Buat undangan</a>
    </div>

    <section class="stat-grid theme-stat-grid" aria-label="Ringkasan katalog tema">
        <article class="stat-card"><span>Jumlah tema</span><strong>{{ $totalThemeCount }}</strong></article>
        <article class="stat-card"><span>Siap digunakan</span><strong>{{ $implementedThemeCount }}</strong></article>
        <article class="stat-card"><span>Dalam rencana</span><strong>{{ $plannedThemeCount }}</strong></article>
    </section>

    <form action="{{ route('admin.themes.index') }}" method="get" class="panel theme-filter-panel" aria-label="Filter katalog tema">
        <div class="theme-filter-grid">
            <div class="field">
                <label for="theme-search">Cari tema</label>
                <input id="theme-search" name="search" type="search" value="{{ $filters['search'] }}" placeholder="Nama, kategori, atau arah visual">
            </div>
            <div class="field">
                <label for="theme-category">Kategori</label>
                <select id="theme-category" name="category">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected($filters['category'] === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="theme-status">Status tema</label>
                <select id="theme-status" name="status">
                    <option value="">Semua status</option>
                    <option value="implemented" @selected($filters['status'] === 'implemented')>Siap digunakan</option>
                    <option value="planned" @selected($filters['status'] === 'planned')>Dalam rencana</option>
                </select>
            </div>
            <div class="field">
                <label for="theme-invitation">Data undangan untuk pratinjau</label>
                <select id="theme-invitation" name="invitation">
                    @if ($invitations->isEmpty())
                        <option value="">Belum ada undangan</option>
                    @endif
                    @foreach ($invitations as $invitation)
                        <option value="{{ $invitation->id }}" @selected((string) $filters['invitation'] === (string) $invitation->id)>{{ $invitation->bride_name }} &amp; {{ $invitation->groom_name }} — /{{ $invitation->slug }}</option>
                    @endforeach
                </select>
            </div>
            <div class="theme-filter-actions">
                <button class="button button-primary" type="submit">Terapkan</button>
                <a class="text-link" href="{{ route('admin.themes.index') }}">Reset</a>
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
                                        <a class="button button-secondary theme-card-action-button" href="{{ route('admin.invitations.preview', ['invitation' => $selectedInvitation, 'theme' => $themeKey]) }}">Pratinjau tema</a>
                                        <a class="button button-secondary theme-card-action-button" href="{{ route('admin.invitations.edit', ['invitation' => $selectedInvitation, 'theme' => $themeKey]) }}">Pilih di editor</a>
                                    @else
                                        <a class="button button-secondary theme-card-action-button" href="{{ route('admin.invitations.create', ['theme' => $themeKey]) }}">Gunakan pada undangan baru</a>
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
