@extends('admin.layouts.app')

@section('title', 'Edit undangan')

@section('content')
    <div class="page-heading editor-page-heading">
        <div>
            <p class="admin-eyebrow">/{{ $invitation->slug }}</p>
            <h1>Edit undangan</h1>
            <p class="muted">Status saat ini: <span @class(['status-pill', 'status-published' => $invitation->status === 'published', 'status-draft' => $invitation->status === 'draft'])>{{ $invitation->status === 'published' ? 'Terbit' : 'Draft' }}</span></p>
        </div>
        <div class="invitation-heading-actions editor-heading-actions">
            <a class="button button-secondary" href="{{ route('admin.invitations.media.index', $invitation) }}">Kelola foto</a>
            <a class="button button-secondary" href="{{ route('admin.invitations.preview', $invitation) }}">Lihat pratinjau</a>
        </div>
    </div>

    <form id="invitation-editor-form" action="{{ route('admin.invitations.update', $invitation) }}" method="post" class="panel form-panel invitation-editor-form">
        @csrf
        @method('PUT')
        <div class="editor-save-bar">
            <p><strong>Simpan perubahan</strong><span>Pratinjau menampilkan versi tersimpan. Simpan sebelum meninjau pembaruan terbaru.</span></p>
            <button class="button button-primary" type="submit">Simpan perubahan</button>
        </div>
        @include('admin.invitations._form', ['invitation' => $invitation, 'themes' => $themes, 'selectedThemeKey' => $selectedThemeKey])
        <div class="form-actions editor-form-actions">
            <a class="button button-secondary" href="{{ route('admin.invitations.index') }}">Kembali ke daftar</a>
            <button class="button button-primary" type="submit">Simpan perubahan</button>
        </div>
    </form>
@endsection
