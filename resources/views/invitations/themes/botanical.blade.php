<div class="theme-layout theme-botanical">
    <section class="botanical-hero" aria-labelledby="invitation-title">
        <div class="botanical-frame" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
        <div class="botanical-hero-content">
            <p class="eyebrow">Bersama keluarga, kami mengundang Anda</p>
            <p class="botanical-kicker">Hari bahagia kami</p>
            <h1 id="invitation-title">{{ $invitation->bride_name }} <span>&amp;</span> {{ $invitation->groom_name }}</h1>
            @if ($invitation->wedding_date)
                <p class="botanical-date"><time datetime="{{ $invitation->wedding_date->format('Y-m-d') }}">{{ $invitation->wedding_date->format('d-m-Y') }}</time></p>
            @elseif ($preview)
                <p class="botanical-date preview-placeholder">Tanggal pernikahan belum diisi.</p>
            @endif
            @if (in_array('events', $invitation->sections ?? [], true))<a class="button button-botanical" href="#acara">Lihat rangkaian acara</a>@endif
        </div>
        <p class="botanical-side-note" aria-hidden="true">Satu hari, satu cerita</p>
    </section>

    @if (in_array('story', $invitation->sections ?? [], true))
        <section class="botanical-story section-wrap" id="cerita" aria-labelledby="story-title">
            <div class="botanical-section-mark" aria-hidden="true" data-reveal="fade">01</div>
            <div data-reveal-group>
                <p class="eyebrow" data-reveal="up">Dengan penuh syukur</p>
                <h2 id="story-title" data-reveal="up">Awal dari perjalanan bersama</h2>
                @if ($invitation->welcome_message)<p class="intro-copy" data-reveal="up">{{ $invitation->welcome_message }}</p>@endif
                @include('invitations.shared.parents', ['invitation' => $invitation, 'className' => 'parent-names botanical-parents'])
            </div>
        </section>
    @endif

    @if (in_array('events', $invitation->sections ?? [], true))
        <section class="botanical-events" id="acara" aria-labelledby="event-title">
            <div class="section-wrap" data-reveal-group>
                <p class="eyebrow" data-reveal="up">Waktu dan tempat</p>
                <h2 id="event-title" data-reveal="up">Rangkaian acara</h2>
                @if ($invitation->events->isEmpty())
                    <p class="event-note" data-reveal="up">Informasi acara akan segera diperbarui.</p>
                @else
                    <div class="botanical-event-list" data-reveal-group>
                        @foreach ($invitation->events as $event)
                            <article class="botanical-event-card" data-reveal="up">
                                <div class="botanical-event-label"><span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $event->title }}</h3></div>
                                <div class="botanical-event-details">
                                    @if ($event->starts_at)<p><time datetime="{{ $event->starts_at->toAtomString() }}">{{ $event->starts_at->format('d-m-Y · H:i') }}</time></p>@endif
                                    @if ($event->ends_at)<p>Sampai <time datetime="{{ $event->ends_at->toAtomString() }}">{{ $event->ends_at->format('H:i') }}</time></p>@endif
                                    @include('invitations.shared.event-venue', ['event' => $event])
                                </div>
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
            'sectionClass' => 'botanical-gallery',
            'contentClass' => 'section-wrap',
            'gridClass' => 'botanical-gallery-grid',
            'itemClass' => 'botanical-gallery-item',
            'imageSizes' => '50vw',
        ])
    @endif

    <section class="botanical-closing" aria-labelledby="closing-title">
        <div class="section-wrap" data-reveal-group>
            <p class="botanical-kicker" data-reveal="up">Dengan cinta dan restu keluarga</p>
            <h2 id="closing-title" data-reveal="up">Sampai bertemu di hari istimewa.</h2>
            @if ($invitation->closing_message)<p class="signature" data-reveal="up">{{ $invitation->closing_message }}</p>@endif
            @if ($invitation->thank_you_message)<p data-reveal="up">{{ $invitation->thank_you_message }}</p>@else<p data-reveal="up">Terima kasih atas doa dan perhatian Anda.</p>@endif
        </div>
    </section>
</div>
