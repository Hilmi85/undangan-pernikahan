@extends('admin.layouts.app')

@section('title', 'Ringkasan')

@section('content')
    <div class="page-heading dashboard-heading">
        <div class="dashboard-heading-copy">
            <p class="admin-eyebrow">Panel pengelola</p>
            <h1>Ringkasan</h1>
            <p class="muted">Pantau status undangan dan lanjutkan pekerjaan dari satu tempat.</p>
        </div>
        <a class="button button-primary dashboard-create-button" href="{{ route('admin.invitations.create') }}">
            <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M12 5v14M5 12h14" />
            </svg>
            <span>Buat undangan</span>
        </a>
    </div>

    <section class="stat-grid dashboard-stat-grid" aria-label="Ringkasan undangan">
        <article class="stat-card dashboard-stat-card">
            <span class="dashboard-stat-icon dashboard-stat-icon-total" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M5 4.5h14A1.5 1.5 0 0 1 20.5 6v12a1.5 1.5 0 0 1-1.5 1.5H5A1.5 1.5 0 0 1 3.5 18V6A1.5 1.5 0 0 1 5 4.5Z" /><path d="M7.5 8h9M7.5 12h9M7.5 16h5" /></svg>
            </span>
            <span class="dashboard-stat-label">Total undangan</span>
            <strong class="dashboard-stat-value">{{ $totalInvitations }}</strong>
        </article>
        <article class="stat-card dashboard-stat-card">
            <span class="dashboard-stat-icon dashboard-stat-icon-published" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="8.5" /><path d="m8 12.2 2.6 2.6 5.5-5.6" /></svg>
            </span>
            <span class="dashboard-stat-label">Terbit</span>
            <strong class="dashboard-stat-value">{{ $publishedInvitations }}</strong>
        </article>
        <article class="stat-card dashboard-stat-card">
            <span class="dashboard-stat-icon dashboard-stat-icon-draft" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M5 4.5h14A1.5 1.5 0 0 1 20.5 6v12a1.5 1.5 0 0 1-1.5 1.5H5A1.5 1.5 0 0 1 3.5 18V6A1.5 1.5 0 0 1 5 4.5Z" /><path d="M7.5 8h5M7.5 12h9M7.5 16h7" /></svg>
            </span>
            <span class="dashboard-stat-label">Draft</span>
            <strong class="dashboard-stat-value">{{ $draftInvitations }}</strong>
        </article>
    </section>

    <section class="panel dashboard-recent-panel" aria-labelledby="recent-title">
        <div class="panel-heading dashboard-recent-heading">
            <div>
                <p class="admin-eyebrow">Terakhir diperbarui</p>
                <h2 id="recent-title">Undangan terbaru</h2>
            </div>
            <a class="text-link dashboard-view-all" href="{{ route('admin.invitations.index') }}">Lihat semua undangan</a>
        </div>
        @if ($recentInvitations->isEmpty())
            <div class="empty-state dashboard-empty-state">
                <span class="dashboard-empty-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M5 4.5h14A1.5 1.5 0 0 1 20.5 6v12a1.5 1.5 0 0 1-1.5 1.5H5A1.5 1.5 0 0 1 3.5 18V6A1.5 1.5 0 0 1 5 4.5Z" /><path d="M7.5 8h9M7.5 12h6" /></svg>
                </span>
                <h3>Belum ada undangan</h3>
                <p>Undangan yang dibuat akan tampil di sini untuk memudahkan Anda melanjutkan pengelolaan.</p>
                <a class="button button-secondary" href="{{ route('admin.invitations.create') }}">Buat undangan pertama</a>
            </div>
        @else
            <div class="table-wrap">
                <table class="dashboard-recent-table">
                    <caption class="sr-only">Lima undangan terakhir diperbarui</caption>
                    <thead>
                        <tr>
                            <th scope="col">Pasangan</th>
                            <th scope="col">Alamat undangan</th>
                            <th scope="col">Status</th>
                            <th scope="col">Jumlah acara</th>
                            <th scope="col"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($recentInvitations as $invitation)
                        <tr>
                            <td data-label="Pasangan"><span class="dashboard-couple-name">{{ $invitation->bride_name }} &amp; {{ $invitation->groom_name }}</span></td>
                            <td data-label="Alamat undangan"><code>/{{ $invitation->slug }}</code></td>
                            <td data-label="Status"><span @class(['status-pill', 'status-published' => $invitation->status === 'published', 'status-draft' => $invitation->status === 'draft'])>{{ $invitation->status === 'published' ? 'Terbit' : 'Draft' }}</span></td>
                            <td data-label="Jumlah acara"><span class="dashboard-event-count">{{ $invitation->events_count }}</span></td>
                            <td data-label="Aksi"><a class="text-link dashboard-edit-link" href="{{ route('admin.invitations.edit', $invitation) }}">Edit undangan</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
