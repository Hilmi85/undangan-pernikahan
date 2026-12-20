<div class="theme-layout theme-coffee">
    <section class="coffee-hero" aria-labelledby="invitation-title">
        <div class="coffee-ring" aria-hidden="true"></div>
        <div class="coffee-hero-inner">
            <div class="coffee-hero-copy">
                <p class="coffee-kicker">Undangan pernikahan · hangat seperti kopi</p>
                <h1 id="invitation-title">
                    <span>{{ $invitation->bride_name }}</span>
                    <span class="coffee-amp">&amp;</span>
                    <span>{{ $invitation->groom_name }}</span>
                </h1>
                @if ($invitation->wedding_date)
                    <p class="coffee-ticket"><span>Simpan tanggal</span><time datetime="{{ $invitation->wedding_date->format('Y-m-d') }}">{{ $invitation->wedding_date->format('d.m.Y') }}</time></p>
                @elseif ($preview)
                    <p class="coffee-ticket"><span>Simpan tanggal</span><span class="preview-placeholder">Tanggal pernikahan belum diisi.</span></p>
                @endif
                @if (in_array('events', $invitation->sections ?? [], true))
                    <a class="button coffee-button" href="#acara">Lihat acara <span aria-hidden="true">↓</span></a>
                @endif
            </div>
            <div class="coffee-cup" aria-hidden="true">
                <div class="coffee-steam"><span></span><span></span><span></span></div>
                <div class="coffee-cup-body"></div>
                <div class="coffee-saucer"></div>
            </div>
        </div>
    </section>

    @if (in_array('story', $invitation->sections ?? [], true))
        <section class="coffee-story" id="cerita" aria-labelledby="story-title">
            <div class="section-wrap coffee-story-inner" data-reveal-group>
                <p class="coffee-label" data-reveal="up">Cerita kami</p>
                <h2 id="story-title" data-reveal="up">Cerita yang diseduh perlahan.</h2>
                @if ($invitation->welcome_message)<p class="intro-copy coffee-copy" data-reveal="up">{{ $invitation->welcome_message }}</p>@endif
                @include('invitations.shared.parents', ['invitation' => $invitation, 'className' => 'parent-names coffee-parents'])
            </div>
        </section>
    @endif

    @if (in_array('events', $invitation->sections ?? [], true))
        <section class="coffee-events" id="acara" aria-labelledby="event-title">
            <div class="section-wrap">
                <div class="coffee-heading" data-reveal-group>
                    <p class="coffee-label" data-reveal="up">Jadwal acara</p>
                    <h2 id="event-title" data-reveal="up">Rangkaian acara</h2>
                </div>
                @if ($invitation->events->isEmpty())
                    <p class="event-note coffee-event-note" data-reveal="up">Informasi acara akan segera diperbarui.</p>
                @else
                    <div class="coffee-event-grid" data-reveal-group>
                        @foreach ($invitation->events as $event)
                            <article class="coffee-event-card" data-reveal="up">
                                <span class="coffee-event-stamp" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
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
            'sectionClass' => 'coffee-gallery',
            'contentClass' => 'section-wrap',
            'gridClass' => 'coffee-gallery-grid',
            'itemClass' => 'coffee-gallery-item',
            'imageSizes' => '(max-width: 640px) 50vw, 33vw',
        ])
    @endif

    <section class="coffee-closing" aria-labelledby="closing-title">
        <div class="section-wrap coffee-closing-inner" data-reveal-group>
            <p class="coffee-label coffee-label-light" data-reveal="up">Sampai bertemu</p>
            <h2 id="closing-title" data-reveal="up">Terima kasih sudah hadir dalam cerita kami.</h2>
            @if ($invitation->closing_message)<p class="signature" data-reveal="up">{{ $invitation->closing_message }}</p>@endif
            @if ($invitation->thank_you_message)<p data-reveal="up">{{ $invitation->thank_you_message }}</p>@else<p data-reveal="up">Terima kasih atas doa dan restu yang diberikan.</p>@endif
        </div>
    </section>
</div>
