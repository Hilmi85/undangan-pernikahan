@extends('admin.layouts.app')

@section('title', 'Buat undangan')

@section('content')
    <div class="page-heading editor-page-heading">
        <div>
            <p class="admin-eyebrow">Undangan baru</p>
            <h1>Buat undangan</h1>
            <p class="muted">Undangan disimpan sebagai draft dan belum tampil untuk pengunjung.</p>
        </div>
        <a class="button button-secondary" href="{{ route('admin.invitations.index') }}"><x-admin.icon name="back" /><span>Kembali ke daftar</span></a>
    </div>

    <form id="invitation-editor-form" action="{{ route('admin.invitations.store') }}" method="post" class="panel form-panel invitation-editor-form">
        @csrf
        <div class="editor-save-bar">
            <p><strong>Draft baru</strong><span>Anda dapat meninjau dan menerbitkannya setelah disimpan.</span></p>
            <button class="button button-primary" type="submit"><x-admin.icon name="save" /><span>Simpan draft</span></button>
        </div>
        @include('admin.invitations._form', ['invitation' => $invitation, 'themes' => $themes, 'selectedThemeKey' => $selectedThemeKey])
        <div class="form-actions editor-form-actions">
            <a class="button button-secondary" href="{{ route('admin.invitations.index') }}"><x-admin.icon name="back" /><span>Batal</span></a>
            <button class="button button-primary" type="submit"><x-admin.icon name="save" /><span>Simpan draft</span></button>
        </div>
    </form>
@endsection
