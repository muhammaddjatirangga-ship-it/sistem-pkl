@props(['name'])

<svg xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => 'w-4 h-4 flex-shrink-0']) }}
    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
    @switch($name)
        @case('dashboard')
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 10v10h14V10" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 20v-6h6v6" />
        @break

        @case('laporan')
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
            <path stroke-linecap="round" d="M9 8h6M9 12h6M9 16h4" />
        @break

        @case('temuan')
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 11l3 3L22 4" />
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11" />
        @break

        @case('order')
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4M12 3v3m0 12v3M3 12h3m12 0h3" />
            <circle cx="12" cy="12" r="4" />
        @break

        @case('weekly')
            <rect x="3" y="4" width="18" height="17" rx="2" />
            <path stroke-linecap="round" d="M8 2v4M16 2v4M3 9h18" />
        @break

        @case('feature')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 2L2 7l10 5 10-5-10-5z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M2 17l10 5 10-5M2 12l10 5 10-5" />
        @break

        @case('user')
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
        @break
    @endswitch
</svg>
