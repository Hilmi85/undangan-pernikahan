@php
    $eventRecords = $invitation->exists ? $invitation->events->keyBy('event_type') : collect();
    $selectedSections = (array) old('sections', $invitation->sections ?? []);
@endphp

@if ($errors->any())
    <div class="notice notice-error editor-error-summary" role="alert">
        <strong>Beberapa isian perlu diperbaiki sebelum disimpan.</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<nav class="editor-section-nav" aria-label="Bagian editor undangan">
    <a href="#editor-information">Informasi utama</a>
    <a href="#editor-family">Orang tua</a>
    <a href="#editor-messages">Pesan</a>
    <a href="#editor-events">Acara</a>
    <a href="#editor-sections">Bagian tampil</a>
    <a href="#editor-seo">Metadata</a>
</nav>

<section id="editor-information" class="form-section editor-section" aria-labelledby="basic-info-title">
    <p class="admin-eyebrow">Konten utama</p>
    <h2 id="basic-info-title">Informasi undangan</h2>
    <p class="field-help editor-section-help">Identitas dan tema yang dipakai khusus untuk undangan ini.</p>
    <div class="form-grid">
        <div class="field">
            <label for="client_name">Nama klien / order</label>
            <input id="client_name" name="client_name" value="{{ old('client_name', $invitation->client_name) }}" maxlength="255" aria-describedby="{{ $errors->has('client_name') ? 'client-name-help field-error-client-name' : 'client-name-help' }}" @error('client_name') aria-invalid="true" @enderror>
            <small id="client-name-help">Catatan admin; tidak ditampilkan di halaman publik.</small>
            @include('admin.invitations._field-error', ['fieldName' => 'client_name', 'fieldId' => 'client-name'])
        </div>
        <div class="field">
            <label for="slug">Slug URL <span aria-hidden="true">*</span></label>
            <input id="slug" name="slug" value="{{ old('slug', $invitation->slug) }}" maxlength="120" pattern="[A-Za-z0-9_-]+" required aria-describedby="{{ $errors->has('slug') ? 'slug-help field-error-slug' : 'slug-help' }}" @error('slug') aria-invalid="true" @enderror>
            <small id="slug-help">Contoh: andi-siti. Hanya huruf, angka, tanda hubung, dan garis bawah.</small>
            @include('admin.invitations._field-error', ['fieldName' => 'slug', 'fieldId' => 'slug'])
        </div>
        <div class="field">
            <label for="bride_name">Nama mempelai wanita <span aria-hidden="true">*</span></label>
            <input id="bride_name" name="bride_name" value="{{ old('bride_name', $invitation->bride_name) }}" maxlength="255" required @error('bride_name') aria-invalid="true" aria-describedby="field-error-bride-name" @enderror>
            @include('admin.invitations._field-error', ['fieldName' => 'bride_name', 'fieldId' => 'bride-name'])
        </div>
        <div class="field">
            <label for="groom_name">Nama mempelai pria <span aria-hidden="true">*</span></label>
            <input id="groom_name" name="groom_name" value="{{ old('groom_name', $invitation->groom_name) }}" maxlength="255" required @error('groom_name') aria-invalid="true" aria-describedby="field-error-groom-name" @enderror>
            @include('admin.invitations._field-error', ['fieldName' => 'groom_name', 'fieldId' => 'groom-name'])
        </div>
        <div class="field">
            <label for="wedding_date">Tanggal pernikahan</label>
            <input id="wedding_date" name="wedding_date" type="date" value="{{ old('wedding_date', $invitation->wedding_date?->format('Y-m-d')) }}" @error('wedding_date') aria-invalid="true" aria-describedby="field-error-wedding-date" @enderror>
            @include('admin.invitations._field-error', ['fieldName' => 'wedding_date', 'fieldId' => 'wedding-date'])
        </div>
        <div class="field">
            <label for="theme_key">Tema</label>
            <select id="theme_key" name="theme_key" required aria-describedby="{{ $errors->has('theme_key') ? 'theme-help field-error-theme' : 'theme-help' }}" @error('theme_key') aria-invalid="true" @enderror>
                @foreach ($themes as $themeKey => $theme)
                    <option value="{{ $themeKey }}" @selected(old('theme_key', $selectedThemeKey) === $themeKey)>{{ $theme['name'] }} — {{ $theme['category'] }}</option>
                @endforeach
            </select>
            <small id="theme-help">Pilihan hanya berlaku untuk undangan ini. Pratinjau editor memakai data yang sudah tersimpan.</small>
            @include('admin.invitations._field-error', ['fieldName' => 'theme_key', 'fieldId' => 'theme'])
        </div>
    </div>
</section>

<section id="editor-family" class="form-section editor-section" aria-labelledby="family-title">
    <p class="admin-eyebrow">Keluarga</p>
    <h2 id="family-title">Nama orang tua</h2>
    <p class="field-help editor-section-help">Nama yang diisi akan mengikuti tata letak tema undangan.</p>
    <div class="form-grid">
        <div class="field">
            <label for="bride_father_name">Ayah mempelai wanita</label>
            <input id="bride_father_name" name="bride_father_name" value="{{ old('bride_father_name', $invitation->bride_father_name) }}" maxlength="255" @error('bride_father_name') aria-invalid="true" aria-describedby="field-error-bride-father" @enderror>
            @include('admin.invitations._field-error', ['fieldName' => 'bride_father_name', 'fieldId' => 'bride-father'])
        </div>
        <div class="field">
            <label for="bride_mother_name">Ibu mempelai wanita</label>
            <input id="bride_mother_name" name="bride_mother_name" value="{{ old('bride_mother_name', $invitation->bride_mother_name) }}" maxlength="255" @error('bride_mother_name') aria-invalid="true" aria-describedby="field-error-bride-mother" @enderror>
            @include('admin.invitations._field-error', ['fieldName' => 'bride_mother_name', 'fieldId' => 'bride-mother'])
        </div>
        <div class="field">
            <label for="groom_father_name">Ayah mempelai pria</label>
            <input id="groom_father_name" name="groom_father_name" value="{{ old('groom_father_name', $invitation->groom_father_name) }}" maxlength="255" @error('groom_father_name') aria-invalid="true" aria-describedby="field-error-groom-father" @enderror>
            @include('admin.invitations._field-error', ['fieldName' => 'groom_father_name', 'fieldId' => 'groom-father'])
        </div>
        <div class="field">
            <label for="groom_mother_name">Ibu mempelai pria</label>
            <input id="groom_mother_name" name="groom_mother_name" value="{{ old('groom_mother_name', $invitation->groom_mother_name) }}" maxlength="255" @error('groom_mother_name') aria-invalid="true" aria-describedby="field-error-groom-mother" @enderror>
            @include('admin.invitations._field-error', ['fieldName' => 'groom_mother_name', 'fieldId' => 'groom-mother'])
        </div>
    </div>
</section>

<section id="editor-messages" class="form-section editor-section" aria-labelledby="message-title">
    <p class="admin-eyebrow">Pesan</p>
    <h2 id="message-title">Pembuka dan penutup</h2>
    <p class="field-help editor-section-help">Pesan ini ditampilkan pada bagian yang disediakan tema terpilih.</p>
    <div class="form-grid">
        <div class="field field-wide">
            <label for="welcome_message">Pesan pembuka</label>
            <textarea id="welcome_message" name="welcome_message" rows="4" maxlength="10000" @error('welcome_message') aria-invalid="true" aria-describedby="field-error-welcome-message" @enderror>{{ old('welcome_message', $invitation->welcome_message) }}</textarea>
            @include('admin.invitations._field-error', ['fieldName' => 'welcome_message', 'fieldId' => 'welcome-message'])
        </div>
        <div class="field field-wide">
            <label for="closing_message">Pesan penutup</label>
            <textarea id="closing_message" name="closing_message" rows="3" maxlength="10000" @error('closing_message') aria-invalid="true" aria-describedby="field-error-closing-message" @enderror>{{ old('closing_message', $invitation->closing_message) }}</textarea>
            @include('admin.invitations._field-error', ['fieldName' => 'closing_message', 'fieldId' => 'closing-message'])
        </div>
        <div class="field field-wide">
            <label for="thank_you_message">Ucapan terima kasih</label>
            <textarea id="thank_you_message" name="thank_you_message" rows="3" maxlength="10000" @error('thank_you_message') aria-invalid="true" aria-describedby="field-error-thank-you-message" @enderror>{{ old('thank_you_message', $invitation->thank_you_message) }}</textarea>
            @include('admin.invitations._field-error', ['fieldName' => 'thank_you_message', 'fieldId' => 'thank-you-message'])
        </div>
    </div>
</section>

<section id="editor-events" class="form-section editor-section" aria-labelledby="events-title">
    <p class="admin-eyebrow">Acara</p>
    <h2 id="events-title">Akad dan resepsi</h2>
    <p class="field-help editor-section-help">Isi detail untuk acara yang akan ditampilkan. Kosongkan satu kelompok acara jika tidak digunakan.</p>
    @foreach (['akad' => 'Akad Nikah', 'resepsi' => 'Resepsi'] as $eventType => $eventLabel)
        @php
            $event = $eventRecords->get($eventType);
            $startValue = $event?->starts_at?->format('Y-m-d\TH:i') ?? '';
            $endValue = $event?->ends_at?->format('Y-m-d\TH:i') ?? '';
        @endphp
        <fieldset class="event-fields editor-event-fields">
            <legend>{{ $eventLabel }}</legend>
            <div class="form-grid">
                <div class="field">
                    <label for="event-{{ $eventType }}-title">Judul acara</label>
                    <input id="event-{{ $eventType }}-title" name="events[{{ $eventType }}][title]" value="{{ old('events.'.$eventType.'.title', $event?->title ?? '') }}" maxlength="255" @error('events.'.$eventType.'.title') aria-invalid="true" aria-describedby="field-error-event-{{ $eventType }}-title" @enderror>
                    @include('admin.invitations._field-error', ['fieldName' => 'events.'.$eventType.'.title', 'fieldId' => 'event-'.$eventType.'-title'])
                </div>
                <div class="field">
                    <label for="event-{{ $eventType }}-start">Mulai</label>
                    <input id="event-{{ $eventType }}-start" name="events[{{ $eventType }}][starts_at]" type="datetime-local" value="{{ old('events.'.$eventType.'.starts_at', $startValue) }}" @error('events.'.$eventType.'.starts_at') aria-invalid="true" aria-describedby="field-error-event-{{ $eventType }}-start" @enderror>
                    @include('admin.invitations._field-error', ['fieldName' => 'events.'.$eventType.'.starts_at', 'fieldId' => 'event-'.$eventType.'-start'])
                </div>
                <div class="field">
                    <label for="event-{{ $eventType }}-end">Selesai</label>
                    <input id="event-{{ $eventType }}-end" name="events[{{ $eventType }}][ends_at]" type="datetime-local" value="{{ old('events.'.$eventType.'.ends_at', $endValue) }}" @error('events.'.$eventType.'.ends_at') aria-invalid="true" aria-describedby="field-error-event-{{ $eventType }}-end" @enderror>
                    @include('admin.invitations._field-error', ['fieldName' => 'events.'.$eventType.'.ends_at', 'fieldId' => 'event-'.$eventType.'-end'])
                </div>
                <div class="field">
                    <label for="event-{{ $eventType }}-venue">Nama tempat</label>
                    <input id="event-{{ $eventType }}-venue" name="events[{{ $eventType }}][venue_name]" value="{{ old('events.'.$eventType.'.venue_name', $event?->venue_name ?? '') }}" maxlength="255" @error('events.'.$eventType.'.venue_name') aria-invalid="true" aria-describedby="field-error-event-{{ $eventType }}-venue" @enderror>
                    @include('admin.invitations._field-error', ['fieldName' => 'events.'.$eventType.'.venue_name', 'fieldId' => 'event-'.$eventType.'-venue'])
                </div>
                <div class="field field-wide">
                    <label for="event-{{ $eventType }}-address">Alamat</label>
                    <textarea id="event-{{ $eventType }}-address" name="events[{{ $eventType }}][address]" rows="2" maxlength="5000" @error('events.'.$eventType.'.address') aria-invalid="true" aria-describedby="field-error-event-{{ $eventType }}-address" @enderror>{{ old('events.'.$eventType.'.address', $event?->address ?? '') }}</textarea>
                    @include('admin.invitations._field-error', ['fieldName' => 'events.'.$eventType.'.address', 'fieldId' => 'event-'.$eventType.'-address'])
                </div>
                <div class="field">
                    <label for="event-{{ $eventType }}-maps">URL Google Maps</label>
                    <input id="event-{{ $eventType }}-maps" name="events[{{ $eventType }}][google_maps_url]" type="url" value="{{ old('events.'.$eventType.'.google_maps_url', $event?->google_maps_url ?? '') }}" maxlength="2048" @error('events.'.$eventType.'.google_maps_url') aria-invalid="true" aria-describedby="field-error-event-{{ $eventType }}-maps" @enderror>
                    @include('admin.invitations._field-error', ['fieldName' => 'events.'.$eventType.'.google_maps_url', 'fieldId' => 'event-'.$eventType.'-maps'])
                </div>
                <div class="field">
                    <label for="event-{{ $eventType }}-navigation">URL navigasi</label>
                    <input id="event-{{ $eventType }}-navigation" name="events[{{ $eventType }}][navigation_url]" type="url" value="{{ old('events.'.$eventType.'.navigation_url', $event?->navigation_url ?? '') }}" maxlength="2048" @error('events.'.$eventType.'.navigation_url') aria-invalid="true" aria-describedby="field-error-event-{{ $eventType }}-navigation" @enderror>
                    @include('admin.invitations._field-error', ['fieldName' => 'events.'.$eventType.'.navigation_url', 'fieldId' => 'event-'.$eventType.'-navigation'])
                </div>
            </div>
        </fieldset>
    @endforeach
</section>

<section id="editor-sections" class="form-section editor-section" aria-labelledby="sections-title">
    <p class="admin-eyebrow">Tampilan</p>
    <h2 id="sections-title">Bagian undangan</h2>
    <p id="sections-help" class="field-help editor-section-help">Pilih bagian yang tersedia dan ingin ditampilkan di undangan publik.</p>
    <div class="checkbox-grid">
        <label class="checkbox-row"><input type="checkbox" name="sections[]" value="story" @checked(in_array('story', $selectedSections, true)) aria-describedby="{{ $errors->has('sections') ? 'sections-help field-error-sections' : 'sections-help' }}" @error('sections') aria-invalid="true" @enderror><span>Pesan dan cerita</span></label>
        <label class="checkbox-row"><input type="checkbox" name="sections[]" value="events" @checked(in_array('events', $selectedSections, true)) aria-describedby="{{ $errors->has('sections') ? 'sections-help field-error-sections' : 'sections-help' }}" @error('sections') aria-invalid="true" @enderror><span>Informasi acara</span></label>
        <label class="checkbox-row"><input type="checkbox" name="sections[]" value="gallery" @checked(in_array('gallery', $selectedSections, true)) aria-describedby="{{ $errors->has('sections') ? 'sections-help field-error-sections' : 'sections-help' }}" @error('sections') aria-invalid="true" @enderror><span>Galeri foto</span></label>
    </div>
    @include('admin.invitations._field-error', ['fieldName' => 'sections', 'fieldId' => 'sections'])
    <p class="field-help">Foto dikelola pada halaman khusus setelah undangan disimpan. Kisah terpisah dan hadiah digital belum tersedia.</p>
</section>

<section id="editor-seo" class="form-section editor-section" aria-labelledby="seo-title-heading">
    <p class="admin-eyebrow">Metadata</p>
    <h2 id="seo-title-heading">SEO dan social sharing</h2>
    <p class="field-help editor-section-help">Judul dan deskripsi untuk metadata halaman undangan.</p>
    <div class="form-grid">
        <div class="field field-wide">
            <label for="seo_title">Judul halaman</label>
            <input id="seo_title" name="seo_title" value="{{ old('seo_title', $invitation->seo_title) }}" maxlength="255" @error('seo_title') aria-invalid="true" aria-describedby="field-error-seo-title" @enderror>
            @include('admin.invitations._field-error', ['fieldName' => 'seo_title', 'fieldId' => 'seo-title'])
        </div>
        <div class="field field-wide">
            <label for="seo_description">Deskripsi halaman</label>
            <textarea id="seo_description" name="seo_description" rows="3" maxlength="1000" @error('seo_description') aria-invalid="true" aria-describedby="field-error-seo-description" @enderror>{{ old('seo_description', $invitation->seo_description) }}</textarea>
            @include('admin.invitations._field-error', ['fieldName' => 'seo_description', 'fieldId' => 'seo-description'])
        </div>
    </div>
</section>
