@props(['name', 'size' => 20])
<svg {{ $attributes }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
@switch($name)
    @case('book') <path d="M12 6v15M3 3c4-1 6 0 9 3 3-3 5-4 9-3v15c-4-1-6 0-9 3-3-3-5-4-9-3Z"/> @break
    @case('sun') <circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.4 1.4m11.2 11.2L19 19M5 19l1.4-1.4M17.6 6.4 19 5"/> @break
    @case('moon') <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/> @break
    @case('github') <path d="M9 19c-4.3 1.3-4.3-2-6-2m12 5v-3.9a3.4 3.4 0 0 0-.9-2.6c3-.3 6.2-1.5 6.2-6.9a5.4 5.4 0 0 0-1.5-3.7 5 5 0 0 0-.1-3.7S17.5.9 15 2.6a13 13 0 0 0-6 0C6.5.9 5.3 1.2 5.3 1.2a5 5 0 0 0-.1 3.7 5.4 5.4 0 0 0-1.5 3.7c0 5.4 3.2 6.6 6.2 6.9A3.4 3.4 0 0 0 9 18.1V22"/> @break
    @case('linkedin') <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7 10v7m0-10h.01M11 17v-7m0 3c0-4 6-4 6 0v4"/> @break
    @case('mail') <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 6 9 7 9-7"/> @break
    @case('phone') <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.1-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2Z"/> @break
    @case('code') <path d="m8 7-5 5 5 5m8-10 5 5-5 5m-3-14-2 18"/> @break
    @case('database') <ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 4 16 4 16 0V5M4 12c0 4 16 4 16 0"/> @break
    @case('download') <path d="M12 3v12m-4-4 4 4 4-4M4 16v5h16v-5"/> @break
    @case('close') <path d="m6 6 12 12M6 18 18 6"/> @break
    @case('chevron-left') <path d="m14 6-6 6 6 6"/> @break
    @case('chevron-right') <path d="m10 6 6 6-6 6"/> @break
    @case('leaf') <path d="M20 3c-11-1-17 4-15 11s14 8 15-11ZM4 21 15 9"/> @break
    @case('file') <path d="M14 2H5v20h14V7Zm0 0v5h5M8 12h8m-8 4h8"/> @break
    @case('check') <path d="m5 12 4 4L19 6"/> @break
    @default <path d="M4 6h16M4 12h16M4 18h16"/>
@endswitch
</svg>
