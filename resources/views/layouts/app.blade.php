<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'AltaraPix') }}</title>
    <meta name="description" content="{{ $description ?? 'AltaraPix — Galeri & database foto pesawat. Spotting Real & Virtual Aviation.' }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    @isset($meta)
        {{ $meta }}
    @endisset

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-200">
    <div class="flex min-h-screen flex-col">
        @include('layouts.navigation')

        <main class="flex-1">
            {{ $slot }}
        </main>

        <footer class="mt-12 border-t border-gray-800 bg-ink-900">
            <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:px-6 md:grid-cols-3 lg:px-8">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-lg font-bold text-white">Altara<span class="text-cyan-400">Pix</span></span>
                    </div>
                    <p class="mt-2 font-mono text-xs text-gray-500">Spotting Real &amp; Virtual Aviation.</p>
                    <p class="mt-4 text-xs text-gray-600">&copy; {{ date('Y') }} AltaraPix. All rights reserved.</p>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-gray-300">Community</h3>
                    <ul class="mt-3 space-y-2 text-sm text-gray-400">
                        <li>
                            <a href="https://discord.gg/XpQk9EUz" target="_blank" rel="noopener" class="inline-flex items-center gap-2 hover:text-cyan-400">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.317 4.369a19.79 19.79 0 00-4.885-1.515.074.074 0 00-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 00-5.487 0 12.64 12.64 0 00-.617-1.25.077.077 0 00-.079-.037A19.736 19.736 0 003.677 4.37a.07.07 0 00-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 00.031.057 19.9 19.9 0 005.993 3.03.078.078 0 00.084-.028c.462-.63.874-1.295 1.226-1.994a.076.076 0 00-.041-.106 13.107 13.107 0 01-1.872-.892.077.077 0 01-.008-.128c.126-.094.252-.192.372-.291a.074.074 0 01.077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 01.078.01c.12.099.246.198.373.292a.077.077 0 01-.006.127 12.3 12.3 0 01-1.873.892.077.077 0 00-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 00.084.028 19.84 19.84 0 006.002-3.03.077.077 0 00.032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 00-.031-.03zM8.02 15.331c-1.182 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/></svg>
                                Discord Developer
                            </a>
                        </li>
                        <li><a href="{{ route('home') }}" class="hover:text-cyan-400">Browse Photos</a></li>
                        <li><a href="{{ route('photos.create') }}" class="hover:text-cyan-400">Upload Photo</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-gray-300">Tentang</h3>
                    <ul class="mt-3 space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('about') }}" class="hover:text-cyan-400">Tentang AltaraPix</a></li>
                        <li><a href="{{ route('about') }}#support" class="hover:text-cyan-400">Support AltaraPix</a></li>
                    </ul>
                </div>
            </div>
        </footer>
    </div>

    <x-toast />

    @stack('scripts')
</body>
</html>
