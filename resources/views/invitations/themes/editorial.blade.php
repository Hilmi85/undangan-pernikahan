<div class="theme-layout theme-editorial">
    <section class="editorial-hero" aria-labelledby="invitation-title">
        <p class="editorial-index">Undangan <span>01</span></p>
        <div class="editorial-hero-main">
            <p class="eyebrow">Sebuah perayaan untuk dua keluarga</p>
            <h1 id="invitation-title"><span>{{ $invitation->bride_name }}</span><i aria-hidden="true">&amp;</i><span>{{ $invitation->groom_name }}</span></h1>
        </div>
        <aside class="editorial-date">
            <span>Tanggal pernikahan</span>
            @if ($invitation->wedding_date)<time datetime="{{ $invitation->wedding_date->format('Y-m-d') }}">{{ $invitation->wedding_date->format('d.m.Y') }}</time>@else<span>{{ $preview ? 'Tanggal pernikahan belum diisi.' : 'Akan diumumkan' }}</span>@endif
            @if (in_array('events', $invitation->sections ?? [], true))<a href="#acara">Lihat jadwal <span aria-hidden="true">↘</span></a>@endif
        </aside>
        <div class="editorial-rule" aria-hidden="true"></div>
    </section>

    @if (in_array('story', $invitation->sections ?? [], true))
        <section class="editorial-story" id="cerita" aria-labelledby="story-title">
            <p class="editorial-section-number" data-reveal="fade">01 / Cerita</p>
            <div class="editorial-story-content" data-reveal-group>
                <h2 id="story-title" data-reveal="up">Hari baru,<br>cerita bersama.</h2>
                @if ($invitation->welcome_message)<p class="editorial-copy" data-reveal="up">{{ $invitation->welcome_message }}</p>@endif
                @include('invitations.shared.parents', ['invitation' => $invitation, 'className' => 'editorial-parents'])
            </div>
        </section>
    @endif

    @if (in_array('events', $invitation->sections ?? [], true))
        <section class="editorial-events" id="acara" aria-labelledby="event-title">
            <div class="editorial-events-heading" data-reveal-group>
                <p class="editorial-section-number" data-reveal="up">02 / Acara</p>
                <h2 id="event-title" data-reveal="up">Waktu<br>&amp; tempat</h2>
            </div>
            @if ($invitation->events->isEmpty())
                <p class="event-note" data-reveal="up">Informasi acara akan segera diperbarui.</p>
            @else
                <div class="editorial-timeline" data-reveal-group>
                    @foreach ($invitation->events as $event)
                        <article class="editorial-event-card" data-reveal="up">
                            <span class="editorial-event-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <h3>{{ $event->title }}</h3>
                                @if ($event->starts_at)<p><time datetime="{{ $event->starts_at->toAtomString() }}">{{ $event->starts_at->format('d F Y · H:i') }}</time></p>@endif
                                @if ($event->ends_at)<p>Sampai <time datetime="{{ $event->ends_at->toAtomString() }}">{{ $event->ends_at->format('H:i') }}</time></p>@endif
                                @include('invitations.shared.event-venue', ['event' => $event])
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    @endif

    @if (in_array('gallery', $invitation->sections ?? [], true) && $invitation->media->isNotEmpty())
        @include('invitations.shared.gallery', [
            'invitation' => $invitation,
            'sectionClass' => 'editorial-gallery',
            'contentClass' => 'editorial-gallery-content',
            'gridClass' => 'editorial-gallery-grid',
            'itemClass' => 'editorial-gallery-item',
            'imageSizes' => '(max-width: 700px) 50vw, 42vw',
        ])
    @endif

    <section class="editorial-closing" aria-labelledby="closing-title">
        <p class="editorial-section-number" data-reveal="fade">03 / Penutup</p>
        <div data-reveal-group>
            <h2 id="closing-title" data-reveal="up">Sampai jumpa.</h2>
            @if ($invitation->closing_message)<p class="signature" data-reveal="up">{{ $invitation->closing_message }}</p>@endif
            @if ($invitation->thank_you_message)<p data-reveal="up">{{ $invitation->thank_you_message }}</p>@else<p data-reveal="up">Terima kasih atas doa dan kehadiran Anda.</p>@endif
        </div>
    </section>
</div>
