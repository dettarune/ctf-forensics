<!DOCTYPE html>
<html lang="en" class="min-h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ $judul ?? 'Dashboard' }}</title>
</head>
<body class="min-h-full bg-gray-100">

    <div class="min-h-full">
        {{-- Panggil navbar component --}}
        <x-navbar></x-navbar>

        {{-- Header --}}
        @isset($judul)
            <x-header>{{ $judul }}</x-header>
        @endisset

        {{-- Main content --}}
        <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            @yield('content')
        </main>
    </div>
</body>
</html>
