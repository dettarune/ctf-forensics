@props(['route', 'label'])

@php
    // Cek apakah route saat ini aktif
    $isActive = request()->routeIs($route);
    $classes = $isActive 
        ? 'block py-1 md:py-3 pl-1 align-middle text-blue-400 no-underline border-b-2 border-blue-400' 
        : 'block py-1 md:py-3 pl-1 align-middle text-gray-500 no-underline hover:text-gray-100 border-b-2 border-gray-900 hover:border-blue-400';
@endphp

<li class="mr-3 flex-1">
    <a href="{{ route($route) }}" class="{{ $classes }}">
        <span class="pb-1 md:pb-0 text-xs md:text-base block md:inline-block">{{ $label }}</span>
    </a>
</li>