@extends('admin.layouts.app')

@section('title', 'Kelola foto undangan')

@php
    $mediaDisk = Storage::disk((string) config('invitation-media.disk', 'public'));
    $mediaCount = $media->count();
@endphp

@section('content')
    <div class="page-heading">
        <div>
            <p class="admin-eyebrow">/{{ $invitation->slug }}</p>
            <h1>Kelola foto</h1>
            <p class="muted">{{ $mediaCount }} dari {{ $imageLimit }} foto digunakan.</p>
        </div>
        <a class="button button-secondary" href="{{ route('admin.invitations.edit', $invitation) }}"><x-admin.icon name="back" /><span>Kembali ke editor</span></a>
    </div>

    @if ($errors->any())
        <div class="notice notice-error" role="alert" tabindex="-1">
            <strong>Foto belum tersimpan.</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <section class="panel media-upload-panel" aria-labelledby="upload-title">
        <div class="panel-heading">
            <div>
                <p class="admin-eyebrow">Galeri undangan</p>
                <h2 id="upload-title">Unggah foto</h2>
            </div>
        </div>

        @if ($mediaCount >= $imageLimit)
            <p class="notice notice-error" role="status">Batas {{ $imageLimit }} foto tercapai. Hapus satu foto untuk menambah foto baru.</p>
        @endif

        <form action="{{ route('admin.invitations.media.store', $invitation) }}" method="post" enctype="multipart/form-data" class="media-upload-form">
            @csrf
            <div class="field">
                <label for="image">File foto <span aria-hidden="true">*</span></label>
                <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="image-help" @disabled($mediaCount >= $imageLimit) required>
                <small id="image-help">JPG, PNG, atau WebP; maksimal 5 MB dan 6000 × 6000 piksel. Foto disimpan sebagai WebP.</small>
            </div>
            <div class="field">
                <label for="alt_text">Deskripsi foto <span aria-hidden="true">*</span></label>
                <input id="alt_text" name="alt_text" value="{{ old('alt_text') }}" maxlength="255" @disabled($mediaCount >= $imageLimit) required aria-describedby="alt-text-help">
                <small id="alt-text-help">Jelaskan isi foto secara singkat untuk pembaca layar.</small>
            </div>
            <button class="button button-primary" type="submit" @disabled($mediaCount >= $imageLimit)><x-admin.icon name="upload" /><span>Unggah foto</span></button>
        </form>
    </section>

    <section class="media-library" aria-labelledby="media-list-title">
        <div class="panel-heading">
            <div>
                <p class="admin-eyebrow">Urutan galeri</p>
                <h2 id="media-list-title">Foto tersimpan</h2>
            </div>
            <p class="muted">Gunakan tombol naik atau turun untuk mengubah urutan.</p>
        </div>

        @if ($media->isEmpty())
            <div class="panel empty-state">
                <h3>Belum ada foto</h3>
                <p>Unggah foto untuk menampilkan bagian galeri pada undangan.</p>
            </div>
        @else
            <div class="media-grid">
                @foreach ($media as $item)
                    <article class="media-card" aria-labelledby="media-title-{{ $item->id }}">
                        <figure class="media-preview">
                            <img
                                src="{{ $mediaDisk->url($item->path) }}"
                                width="{{ $item->width }}"
                                height="{{ $item->height }}"
                                alt="{{ $item->alt_text }}"
                                loading="lazy"
                                decoding="async"
                            >
                            <figcaption>{{ number_format($item->file_size / 1024, 0, ',', '.') }} KB · {{ $item->width }} × {{ $item->height }} px</figcaption>
                        </figure>

                        <div class="media-card-body">
                            <h3 id="media-title-{{ $item->id }}">Foto {{ $loop->iteration }}</h3>
                            <form action="{{ route('admin.invitations.media.update', [$invitation, $item]) }}" method="post" enctype="multipart/form-data" class="media-edit-form">
                                @csrf
                                @method('PUT')
                                <div class="field">
                                    <label for="alt-text-{{ $item->id }}">Deskripsi foto</label>
                                    <input id="alt-text-{{ $item->id }}" name="alt_text" value="{{ $item->alt_text }}" maxlength="255" aria-describedby="alt-text-help-{{ $item->id }}" required>
                                    <small id="alt-text-help-{{ $item->id }}">Teks ini menjadi deskripsi alternatif foto di galeri.</small>
                                </div>
                                <div class="field">
                                    <label for="replace-image-{{ $item->id }}">Ganti file (opsional)</label>
                                    <input id="replace-image-{{ $item->id }}" name="image" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="replace-image-help-{{ $item->id }}">
                                    <small id="replace-image-help-{{ $item->id }}">Kosongkan jika hanya mengubah deskripsi.</small>
                                </div>
                                <button class="button button-secondary" type="submit"><x-admin.icon name="save" /><span>Simpan perubahan</span></button>
                            </form>

                            <div class="media-card-actions">
                                <div class="media-order-actions" aria-label="Urutan foto {{ $loop->iteration }}">
                                    <form action="{{ route('admin.invitations.media.move', [$invitation, $item]) }}" method="post">
                                        @csrf
                                        <input type="hidden" name="direction" value="up">
                                        <button class="button button-secondary" type="submit" @disabled($loop->first) aria-label="Naikkan foto {{ $loop->iteration }}" title="Naikkan foto"><x-admin.icon name="move-up" /><span>Naikkan</span></button>
                                    </form>
                                    <form action="{{ route('admin.invitations.media.move', [$invitation, $item]) }}" method="post">
                                        @csrf
                                        <input type="hidden" name="direction" value="down">
                                        <button class="button button-secondary" type="submit" @disabled($loop->last) aria-label="Turunkan foto {{ $loop->iteration }}" title="Turunkan foto"><x-admin.icon name="move-down" /><span>Turunkan</span></button>
                                    </form>
                                </div>
                                <form action="{{ route('admin.invitations.media.destroy', [$invitation, $item]) }}" method="post" onsubmit="return confirm('Hapus foto ini dari undangan?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="button button-danger media-delete-button" type="submit"><x-admin.icon name="delete" /><span>Hapus foto {{ $loop->iteration }}</span></button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
