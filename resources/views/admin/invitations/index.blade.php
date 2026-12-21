@extends('admin.layouts.app')

@section('title', 'Kelola undangan')

@section('content')
    @php
        $hasActiveFilters = $search !== '' || $status !== '' || $sort !== 'updated_desc';
    @endphp

    @if ($errors->any())
        <div class="notice notice-error invitation-list-errors" role="alert">
            <strong>Periksa kembali isian berikut.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="page-heading invitation-index-heading">
        <div>
            <p class="admin-eyebrow">Konten website</p>
            <h1>Kelola undangan</h1>
            <p class="muted">Cari, tinjau, dan kelola publikasi undangan Anda.</p>
        </div>
        <a class="button button-primary" href="{{ route('admin.invitations.create') }}">
            <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M12 5v14M5 12h14" />
            </svg>
            <span>Buat undangan</span>
        </a>
    </div>

    <section class="stat-grid stat-grid-compact invitation-stat-grid" aria-label="Jumlah undangan">
        <article class="stat-card"><span>Total undangan</span><strong>{{ $totalInvitations }}</strong></article>
        <article class="stat-card"><span>Terbit</span><strong>{{ $publishedInvitations }}</strong></article>
        <article class="stat-card"><span>Draft</span><strong>{{ $draftInvitations }}</strong></article>
    </section>

    <section class="panel admin-filter-panel invitation-list-panel" aria-labelledby="invitation-list-heading">
        <div class="invitation-list-heading">
            <div>
                <p class="admin-eyebrow">Data undangan</p>
                <h2 id="invitation-list-heading">Daftar undangan</h2>
            </div>
            <p class="invitation-result-count">
                <strong>{{ $invitations->total() }}</strong> hasil
            </p>
        </div>

        <form action="{{ route('admin.invitations.index') }}" method="get" class="invitation-filters" aria-label="Cari dan filter undangan">
            <div class="field invitation-search-field">
                <label class="sr-only" for="search">Cari undangan</label>
                <div class="admin-filter-search-control">
                    <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10.8" cy="10.8" r="6.8" /><path d="m16 16 4 4" /></svg>
                    <input id="search" name="search" type="search" value="{{ $search }}" placeholder="Cari nama pasangan, klien, atau slug">
                </div>
            </div>
            <div class="field invitation-filter-field">
                <label class="sr-only" for="status">Filter status undangan</label>
                <div class="admin-filter-chip">
                    <select id="status" class="admin-filter-select" name="status">
                        <option value="">Semua status</option>
                        <option value="draft" @selected($status === 'draft')>Draft</option>
                        <option value="published" @selected($status === 'published')>Terbit</option>
                    </select>
                    <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m7 10 5 5 5-5" /></svg>
                </div>
            </div>
            <div class="field invitation-sort-field">
                <label class="sr-only" for="sort">Urutan undangan</label>
                <div class="admin-filter-chip invitation-sort-chip">
                    <select id="sort" class="admin-filter-select" name="sort">
                        <option value="updated_desc" @selected($sort === 'updated_desc')>Terbaru diperbarui</option>
                        <option value="updated_asc" @selected($sort === 'updated_asc')>Terlama diperbarui</option>
                        <option value="couple_asc" @selected($sort === 'couple_asc')>Nama pasangan A–Z</option>
                    </select>
                    <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m7 10 5 5 5-5" /></svg>
                </div>
            </div>
            <div class="invitation-filter-actions">
                <button class="button button-primary" type="submit"><x-admin.icon name="filter" /><span>Terapkan</span></button>
                @if ($hasActiveFilters)
                    <a class="button button-quiet" href="{{ route('admin.invitations.index') }}"><x-admin.icon name="reset" /><span>Atur ulang</span></a>
                @endif
            </div>
        </form>

        @if ($invitations->isEmpty())
            <div class="empty-state invitation-empty-state">
                <span class="invitation-empty-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3.5" y="4.5" width="17" height="15" rx="2" /><path d="M7 8h10M7 12h6" /></svg>
                </span>
                @if ($totalInvitations === 0)
                    <h3>Belum ada undangan</h3>
                    <p>Buat undangan pertama untuk mulai mengisi informasi dan menyiapkan pratinjau.</p>
                    <a class="button button-primary" href="{{ route('admin.invitations.create') }}"><x-admin.icon name="add" /><span>Buat undangan pertama</span></a>
                @else
                    <h3>Tidak ada undangan yang cocok</h3>
                    <p>Ubah kata pencarian atau filter status untuk melihat hasil lainnya.</p>
                    <a class="button button-secondary" href="{{ route('admin.invitations.index') }}"><x-admin.icon name="reset" /><span>Hapus filter</span></a>
                @endif
            </div>
        @else
            <div class="table-wrap invitation-table-wrap">
                <table class="invitation-table">
                    <caption class="sr-only">Daftar undangan yang dapat dikelola administrator</caption>
                    <thead>
                        <tr>
                            <th scope="col">Pasangan dan klien</th>
                            <th scope="col">URL undangan</th>
                            <th scope="col">Status</th>
                            <th scope="col">Acara</th>
                            <th scope="col">Diperbarui</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($invitations as $invitation)
                        <tr>
                            <td data-label="Pasangan dan klien">
                                <span class="invitation-couple-details">
                                <strong class="invitation-couple-name">{{ $invitation->bride_name }} &amp; {{ $invitation->groom_name }}</strong>
                                <small>{{ $invitation->client_name ?: 'Klien belum diisi' }}</small>
                                </span>
                            </td>
                            <td data-label="URL undangan">
                                <span class="invitation-url-details">
                                @if ($invitation->status === 'published')
                                    <a class="text-link invitation-public-link" href="{{ route('invitations.public', ['slug' => $invitation->slug]) }}" target="_blank" rel="noopener noreferrer" aria-label="Buka undangan publik {{ $invitation->bride_name }} dan {{ $invitation->groom_name }} di tab baru">/{{ $invitation->slug }}</a>
                                    <button class="button button-secondary button-compact copy-button" type="button" data-copy-url="{{ route('invitations.public', ['slug' => $invitation->slug]) }}" aria-label="Salin URL undangan {{ $invitation->bride_name }} dan {{ $invitation->groom_name }}">
                                        <svg class="invitation-action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="8" width="12" height="12" rx="2" /><path d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2" /></svg>
                                        <span>Salin URL</span>
                                    </button>
                                @else
                                    <code>/{{ $invitation->slug }}</code>
                                    <small>Belum terbit</small>
                                @endif
                                </span>
                            </td>
                            <td data-label="Status">
                                <span @class(['status-pill', 'status-published' => $invitation->status === 'published', 'status-draft' => $invitation->status === 'draft'])>{{ $invitation->status === 'published' ? 'Terbit' : 'Draft' }}</span>
                            </td>
                            <td data-label="Acara">
                                <span class="invitation-event-summary">
                                    <span class="invitation-event-count">{{ $invitation->events_count }}</span>
                                    <span class="invitation-event-label">acara</span>
                                </span>
                            </td>
                            <td data-label="Diperbarui">
                                <span class="invitation-updated-details">
                                    <time class="invitation-updated-date" datetime="{{ $invitation->updated_at->format('Y-m-d') }}">{{ $invitation->updated_at->format('d-m-Y') }}</time>
                                    <time class="invitation-updated-time" datetime="{{ $invitation->updated_at->format('H:i:s') }}">{{ $invitation->updated_at->format('H:i') }}</time>
                                </span>
                            </td>
                            <td data-label="Aksi">
                                <div class="invitation-row-actions">
                                    <div class="invitation-action-row invitation-action-row-top">
                                        <a class="button button-secondary button-compact invitation-action-edit" href="{{ route('admin.invitations.edit', $invitation) }}">
                                            <svg class="invitation-action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m14 5 5 5" /><path d="M4 20l4.2-.9L19 8.3a2.1 2.1 0 0 0-3-3L5.2 16.1 4 20Z" /></svg>
                                            <span>Edit</span>
                                        </a>
                                        <a class="button button-secondary button-compact invitation-action-photo" href="{{ route('admin.invitations.media.index', $invitation) }}">
                                            <svg class="invitation-action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2" /><circle cx="8.5" cy="9" r="1.5" /><path d="m21 15-5-5L5 20" /></svg>
                                            <span>Foto</span>
                                        </a>
                                        <form method="post" action="{{ route('admin.invitations.destroy', $invitation) }}" onsubmit="return confirm('Hapus undangan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button button-danger button-compact invitation-action-delete" type="submit">
                                                <svg class="invitation-action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18m-2 0-.9 14H5.9L5 6m4 0V4h6v2m-5 4v6m4-6v6" /></svg>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="invitation-action-row invitation-action-row-bottom">
                                        <a class="button button-secondary button-compact invitation-action-preview" href="{{ route('admin.invitations.preview', $invitation) }}">
                                            <svg class="invitation-action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z" /><circle cx="12" cy="12" r="2.5" /></svg>
                                            <span>Pratinjau</span>
                                        </a>
                                        @if ($invitation->status === 'published')
                                            <form method="post" action="{{ route('admin.invitations.unpublish', $invitation) }}">
                                                @csrf
                                                <button class="button button-secondary button-compact invitation-action-unpublish" type="submit">
                                                    <svg class="invitation-action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M10 9v6m4-6v6" /></svg>
                                                    <span>Batalkan terbit</span>
                                                </button>
                                            </form>
                                        @else
                                            <form method="post" action="{{ route('admin.invitations.publish', $invitation) }}">
                                                @csrf
                                                <button class="button button-secondary button-compact invitation-action-publish" type="submit">
                                                    <svg class="invitation-action-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 15V3m-5 5 5-5 5 5" /><path d="M5 14v4a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4" /></svg>
                                                    <span>Terbitkan</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="invitation-pagination">{{ $invitations->links('admin.pagination') }}</div>
        @endif
        <p class="copy-status" role="status" aria-live="polite" aria-atomic="true"></p>
    </section>

    <script>
        document.querySelectorAll('[data-copy-url]').forEach((button) => {
            button.addEventListener('click', async () => {
                const status = document.querySelector('.copy-status');

                try {
                    await navigator.clipboard.writeText(button.dataset.copyUrl);
                    status.textContent = 'URL undangan berhasil disalin.';
                } catch {
                    status.textContent = 'Clipboard tidak tersedia. Salin URL dari tautan undangan.';
                }
            });
        });
    </script>
@endsection
