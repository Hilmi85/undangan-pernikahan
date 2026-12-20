@php
    $venueName = trim((string) $event->venue_name);
    $address = trim((string) $event->address);
    $mapUrl = trim((string) $event->google_maps_url);
    $navigationUrl = trim((string) $event->navigation_url);
    $eventTitle = trim((string) $event->title) !== '' ? $event->title : 'acara';
@endphp

@if ($venueName !== '' || $address !== '')
    <div class="event-venue">
        @if ($venueName !== '')
            <p class="event-venue-name">
                <svg class="event-icon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 21s7-6.1 7-11a7 7 0 1 0-14 0c0 4.9 7 11 7 11Z"/>
                    <circle cx="12" cy="10" r="2.5"/>
                </svg>
                <span>{{ $venueName }}</span>
            </p>
        @endif
        @if ($address !== '')
            <p class="event-venue-address">{{ $address }}</p>
        @endif
    </div>
@endif

@if ($mapUrl !== '' || $navigationUrl !== '')
    <div class="event-actions">
        @if ($mapUrl !== '')
            <a class="event-action" href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Buka lokasi {{ $eventTitle }} di Google Maps (tab baru)">
                <svg class="event-icon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 21s7-6.1 7-11a7 7 0 1 0-14 0c0 4.9 7 11 7 11Z"/>
                    <circle cx="12" cy="10" r="2.5"/>
                </svg>
                <span>Google Maps</span>
            </a>
        @endif
        @if ($navigationUrl !== '')
            <a class="event-action" href="{{ $navigationUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Buka petunjuk arah ke {{ $eventTitle }} (tab baru)">
                <svg class="event-icon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m3 11 18-8-8 18-2-8-8-2Z"/>
                </svg>
                <span>Petunjuk arah</span>
            </a>
        @endif
    </div>
@endif
