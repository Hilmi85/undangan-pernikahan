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
            <a class="button button-secondary" href="{{ route('admin.invitations.media.index', $invitation) }}"><x-admin.icon name="photo" /><span>Kelola foto</span></a>
            <a class="button button-secondary" href="{{ route('admin.invitations.preview', $invitation) }}"><x-admin.icon name="preview" /><span>Lihat pratinjau</span></a>
        </div>
    </div>

    <form id="invitation-editor-form" action="{{ route('admin.invitations.update', $invitation) }}" method="post" class="panel form-panel invitation-editor-form">
        @csrf
        @method('PUT')
        <div class="editor-save-bar">
            <p><strong>Simpan perubahan</strong><span>Pratinjau menampilkan versi tersimpan. Simpan sebelum meninjau pembaruan terbaru.</span></p>
            <button class="button button-primary" type="submit"><x-admin.icon name="save" /><span>Simpan perubahan</span></button>
        </div>
        @include('admin.invitations._form', ['invitation' => $invitation, 'themes' => $themes, 'selectedThemeKey' => $selectedThemeKey])
        <div class="form-actions editor-form-actions">
            <a class="button button-secondary" href="{{ route('admin.invitations.index') }}"><x-admin.icon name="back" /><span>Kembali ke daftar</span></a>
            <button class="button button-primary" type="submit"><x-admin.icon name="save" /><span>Simpan perubahan</span></button>
        </div>
    </form>
@endsection
