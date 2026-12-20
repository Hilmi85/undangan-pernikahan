@php
    $brideParents = collect([$invitation->bride_father_name, $invitation->bride_mother_name])->filter()->implode(' & ');
    $groomParents = collect([$invitation->groom_father_name, $invitation->groom_mother_name])->filter()->implode(' & ');
@endphp

@if ($brideParents !== '' || $groomParents !== '')
    <div class="{{ $className }}" data-reveal="up">
        @if ($brideParents !== '')<p><strong>Keluarga mempelai wanita</strong><br>{{ $brideParents }}</p>@endif
        @if ($groomParents !== '')<p><strong>Keluarga mempelai pria</strong><br>{{ $groomParents }}</p>@endif
    </div>
@endif
