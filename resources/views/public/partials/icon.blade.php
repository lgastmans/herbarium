@php($designed = ['search', 'pin', 'calendar', 'person', 'leaf', 'arrow-left', 'arrow-right', 'chevron-down', 'download', 'fullscreen', 'plus', 'minus'])
@if (in_array($icon, $designed, true))
<span class="icon icon-mask" style="--icon-src: url('{{ asset('icons/'.$icon.'.png') }}')" aria-hidden="true"></span>
@else
<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($icon)
        @case('clock')
            <circle cx="12" cy="12" r="10"/><path d="M12 6v6h4"/>
            @break
        @case('mail')
            <rect x="3" y="5" width="18" height="14" rx="1"/><path d="m3 7 9 6 9-6"/>
            @break
        @case('image')
            <rect x="3" y="2" width="18" height="20"/><path d="m3 17 6-6 5 5 3-3 4 4"/><circle cx="16" cy="7" r="2"/>
            @break
        @case('flower')
            <circle cx="12" cy="12" r="2.5"/><path d="M12 9.5C9 6 10 2 12 2s3 4 0 7.500Zm2.500 2.500c3.500-3 7.500-2 7.500 0s-4 3-7.500 0Zm-2.500 2.500c3 3.500 2 7.500 0 7.500s-3-4 0-7.500ZM9.500 12C6 15 2 14 2 12s4-3 7.500 0Z"/>
            @break
        @case('chevron-right')
            <path d="m9 6 6 6-6 6"/>
            @break
        @case('chevron-left')
            <path d="m15 6-6 6 6 6"/>
            @break
        @case('close')
            <path d="m6 6 12 12M18 6 6 18"/>
            @break
    @endswitch
</svg>
@endif
