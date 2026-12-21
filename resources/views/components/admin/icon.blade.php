@props(['name'])

<svg {{ $attributes->merge(['class' => 'admin-icon']) }} aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
    @switch($name)
        @case('add')
            <path d="M12 5v14M5 12h14" />
            @break
        @case('price')
            <circle cx="12" cy="12" r="8.5" />
            <path d="M15.5 8.5c-.6-.7-1.5-1-2.7-1-1.5 0-2.5.7-2.5 1.8 0 2.7 5.1 1.1 5.1 3.8 0 1.1-1.1 2-2.7 2-1.3 0-2.4-.4-3-1.2M12.7 5.8v12.4" />
            @break
        @case('palette')
            <path d="M12 3.5a8.5 8.5 0 1 0 0 17h1.1a1.8 1.8 0 0 0 1.4-2.9 1.7 1.7 0 0 1 1.3-2.8h1.1A3.6 3.6 0 0 0 20.5 11 7.5 7.5 0 0 0 12 3.5Z" />
            <circle cx="7.7" cy="10" r=".9" />
            <circle cx="11" cy="7.3" r=".9" />
            <circle cx="15" cy="8.1" r=".9" />
            @break
        @case('back')
            <path d="M19 12H5m7 7-7-7 7-7" />
            @break
        @case('save')
            <path d="M5 4h12l3 3v13H4V5a1 1 0 0 1 1-1Z" />
            <path d="M8 4v5h8V4M8 20v-7h8v7" />
            @break
        @case('filter')
            <path d="M4 5h16l-6.5 7.2v5.1l-3 1.7v-6.8L4 5Z" />
            @break
        @case('reset')
            <path d="M4.5 8.5A8 8 0 1 1 4 13" />
            <path d="M4.5 4.5v4h4" />
            @break
        @case('photo')
            <rect x="3" y="4" width="18" height="16" rx="2" />
            <circle cx="8.5" cy="9" r="1.5" />
            <path d="m21 15-5-5L5 20" />
            @break
        @case('preview')
            <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" />
            <circle cx="12" cy="12" r="2.5" />
            @break
        @case('edit')
            <path d="m14 5 5 5M4 20l4.2-.9L19 8.3a2.1 2.1 0 0 0-3-3L5.2 16.1 4 20Z" />
            @break
        @case('upload')
            <path d="M12 15V3m-5 5 5-5 5 5" />
            <path d="M5 14v4a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4" />
            @break
        @case('move-up')
            <path d="M12 19V5m-6 6 6-6 6 6" />
            @break
        @case('move-down')
            <path d="M12 5v14m6-6-6 6-6-6" />
            @break
        @case('delete')
            <path d="M3 6h18m-2 0-.9 14H5.9L5 6m4 0V4h6v2m-5 4v6m4-6v6" />
            @break
        @case('list')
            <path d="M8 6h12M8 12h12M8 18h12" />
            <circle cx="4" cy="6" r=".8" />
            <circle cx="4" cy="12" r=".8" />
            <circle cx="4" cy="18" r=".8" />
            @break
        @case('chevron-left')
            <path d="m15 18-6-6 6-6" />
            @break
        @case('chevron-right')
            <path d="m9 18 6-6-6-6" />
            @break
    @endswitch
</svg>
