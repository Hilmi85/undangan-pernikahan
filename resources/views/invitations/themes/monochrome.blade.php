<div class="theme-layout theme-monochrome">
    <section class="mono-hero" aria-labelledby="invitation-title">
        <div class="mono-orbit" aria-hidden="true"></div>
        <div class="mono-bars" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
        <div class="mono-hero-inner">
            <p class="mono-kicker">Undangan pernikahan · edisi monokrom</p>
            <h1 id="invitation-title">
                <span class="mono-name">{{ $invitation->bride_name }}</span>
                <span class="mono-amp">&amp;</span>
                <span class="mono-name mono-name-offset">{{ $invitation->groom_name }}</span>
            </h1>
            <div class="mono-meta">
                @if ($invitation->wedding_date)
                    <p class="mono-date"><span>Tanggal</span><time datetime="{{ $invitation->wedding_date->format('Y-m-d') }}">{{ $invitation->wedding_date->format('d.m.Y') }}</time></p>
                @elseif ($preview)
                    <p class="mono-date"><span>Tanggal</span><span class="preview-placeholder">Tanggal pernikahan belum diisi.</span></p>
                @endif
                @if (in_array('events', $invitation->sections ?? [], true))
                    <a class="button mono-button" href="#acara">Lihat acara <span aria-hidden="true">→</span></a>
                @endif
            </div>
        </div>
    </section>

    @if (in_array('story', $invitation->sections ?? [], true))
        <section class="mono-story" id="cerita" aria-labelledby="story-title">
            <div class="mono-wrap mono-story-grid">
                <p class="mono-index" data-reveal="fade">01 / Cerita</p>
                <div class="mono-story-content" data-reveal-group>
                    <h2 id="story-title" data-reveal="up">Dua nama,<br>satu cerita.</h2>
                    @if ($invitation->welcome_message)<p class="mono-copy" data-reveal="up">{{ $invitation->welcome_message }}</p>@endif
                    @include('invitations.shared.parents', ['invitation' => $invitation, 'className' => 'parent-names mono-parents'])
                </div>
            </div>
        </section>
    @endif

    @if (in_array('events', $invitation->sections ?? [], true))
        <section class="mono-events" id="acara" aria-labelledby="event-title">
            <div class="mono-wrap">
                <div class="mono-events-head" data-reveal-group>
                    <p class="mono-index mono-index-light" data-reveal="up">02 / Acara</p>
                    <h2 id="event-title" data-reveal="up">Rangkaian<br>acara.</h2>
                </div>
                @if ($invitation->events->isEmpty())
                    <p class="event-note mono-event-note" data-reveal="up">Informasi acara akan segera diperbarui.</p>
                @else
                    <div class="mono-event-grid" data-reveal-group>
                        @foreach ($invitation->events as $event)
                            <article class="mono-event-card" data-reveal="up">
                                <p class="mono-event-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }} / Acara</p>
                                <h3>{{ $event->title }}</h3>
                                @if ($event->starts_at)<p><time datetime="{{ $event->starts_at->toAtomString() }}">{{ $event->starts_at->format('d.m.Y · H:i') }}</time></p>@endif
                                @if ($event->ends_at)<p>Sampai <time datetime="{{ $event->ends_at->toAtomString() }}">{{ $event->ends_at->format('H:i') }}</time></p>@endif
                                @include('invitations.shared.event-venue', ['event' => $event])
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    @if (in_array('gallery', $invitation->sections ?? [], true) && $invitation->media->isNotEmpty())
        @include('invitations.shared.gallery', [
            'invitation' => $invitation,
            'sectionClass' => 'mono-gallery',
            'contentClass' => 'mono-wrap',
            'gridClass' => 'mono-gallery-grid',
            'itemClass' => 'mono-gallery-item',
            'imageSizes' => '(max-width: 640px) 50vw, 33vw',
        ])
    @endif

    <section class="mono-closing" aria-labelledby="closing-title">
        <div class="mono-wrap mono-closing-inner" data-reveal-group>
            <p class="mono-index" data-reveal="up">03 / Penutup</p>
            <h2 id="closing-title" data-reveal="up">Sampai jumpa.</h2>
            @if ($invitation->closing_message)<p class="signature" data-reveal="up">{{ $invitation->closing_message }}</p>@endif
            @if ($invitation->thank_you_message)<p data-reveal="up">{{ $invitation->thank_you_message }}</p>@else<p data-reveal="up">Terima kasih atas doa dan restu yang diberikan.</p>@endif
        </div>
    </section>
</div>
