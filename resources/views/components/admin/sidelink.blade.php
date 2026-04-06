@props(['href' => '#', 'icon' => '', 'label' => ''])

@php
    // Lebih fleksibel: cocok juga untuk route seperti /students/1/edit
    $isActive = request()->is(trim(parse_url($href, PHP_URL_PATH), '/').'*');
@endphp

<a href="{{ $href }}"
   class="flex items-center gap-3 px-4 py-2 rounded-md transition duration-150
          {{ $isActive ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">

    {{-- Icon set --}}
    @if($icon === 'home')
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9v9a2 2 0 01-2 2h-4a2 2 0 01-2-2H5a2 2 0 01-2-2v-9z" />
        </svg>
    @elseif($icon === 'users')
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5V10l-7-7-7 7v10h5" />
        </svg>
    @elseif($icon === 'user')
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 12a4 4 0 100-8 4 4 0 000 8zM6 20a6 6 0 0112 0" />
        </svg>
    @elseif($icon === 'book')
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 016.5 17H20" />
        </svg>
    @elseif($icon === 'settings')
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317a1 1 0 011.35 0l.948.684a1 1 0 001.087 0l.948-.684a1 1 0 011.35 0l1.06.766a1 1 0 01.364 1.118l-.364 1.06a1 1 0 000 1.087l.364 1.06a1 1 0 01-.364 1.118l-1.06.766a1 1 0 01-1.35 0l-.948-.684a1 1 0 00-1.087 0l-.948.684a1 1 0 01-1.35 0l-1.06-.766a1 1 0 01-.364-1.118l.364-1.06a1 1 0 000-1.087l-.364-1.06a1 1 0 01.364-1.118l1.06-.766z" />
        </svg>
    @endif

    <span>{{ $label }}</span>
</a>
