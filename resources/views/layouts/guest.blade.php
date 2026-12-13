<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'AltaraPix') }}</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-200">
    <div class="flex min-h-screen flex-col items-center justify-center bg-ink-950 px-4 py-10">
        <a href="{{ route('home') }}" class="mb-8 flex items-center gap-2">
            <span class="text-2xl font-bold text-white">Altara<span class="text-cyan-400">Pix</span></span>
        </a>

        <div class="card w-full max-w-md p-6 sm:p-8">
            {{ $slot }}
        </div>
    </div>

    <x-toast />
</body>
</html>
