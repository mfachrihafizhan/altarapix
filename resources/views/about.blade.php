<x-app-layout>
    <x-slot name="title">Tentang AltaraPix</x-slot>

    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold text-white">Tentang AltaraPix</h1>
        <p class="mt-2 font-mono text-sm text-cyan-400">Spotting Real &amp; Virtual Aviation.</p>

        <div class="card mt-6 space-y-4 p-6 text-sm leading-relaxed text-gray-300">
            <p>
                AltaraPix adalah platform galeri &amp; database foto pesawat — tempat para spotter dan penggemar
                penerbangan berbagi foto pesawat <strong class="text-white">real</strong> maupun
                <strong class="text-white">virtual</strong> (simulasi penerbangan).
            </p>
            <p>
                Setiap foto dilengkapi metadata teknis: registrasi, maskapai, tipe pesawat, dan lokasi bandara.
                Foto virtual ditandai khusus agar komunitas bisa membedakannya dari foto dunia nyata.
            </p>
            <p>
                AltaraPix dikembangkan dan dirawat oleh komunitas, untuk komunitas.
            </p>
        </div>

        <div class="card mt-6 p-6">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400">Komunitas</h2>
            <p class="mt-2 text-sm text-gray-300">
                Bergabunglah dengan Discord kami untuk diskusi, berbagi foto, dan event spotting.
            </p>
            <a href="https://discord.gg/XpQk9EUz" target="_blank" rel="noopener" class="btn-primary mt-4">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.317 4.369a19.79 19.79 0 00-4.885-1.515.074.074 0 00-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 00-5.487 0 12.64 12.64 0 00-.617-1.25.077.077 0 00-.079-.037A19.736 19.736 0 003.677 4.37a.07.07 0 00-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 00.031.057 19.9 19.9 0 005.993 3.03.078.078 0 00.084-.028c.462-.63.874-1.295 1.226-1.994a.076.076 0 00-.041-.106 13.107 13.107 0 01-1.872-.892.077.077 0 01-.008-.128c.126-.094.252-.192.372-.291a.074.074 0 01.077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 01.078.01c.12.099.246.198.373.292a.077.077 0 01-.006.127 12.3 12.3 0 01-1.873.892.077.077 0 00-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 00.084.028 19.84 19.84 0 006.002-3.03.077.077 0 00.032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 00-.031-.03zM8.02 15.331c-1.182 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/></svg>
                Discord Developer
            </a>
        </div>

        <div id="support" class="card mt-6 p-6">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400">Support AltaraPix</h2>
            <p class="mt-2 text-sm text-gray-300">
                AltaraPix berjalan di server yang kami biayai sendiri. Donasi Anda membantu menjaga server
                tetap online dan pengembangan terus berlanjut.
            </p>
            <div class="mt-4 flex flex-col items-start gap-4 sm:flex-row sm:items-center">
                <div class="rounded-sm border border-gray-700 bg-white p-2">
                    <img src="{{ asset('images/qris.png') }}" alt="QRIS Donasi" class="h-36 w-36 object-contain">
                </div>
                <div class="text-sm text-gray-400">
                    <p class="text-gray-200">Scan QRIS untuk berdonasi.</p>
                    <p class="mt-1 text-xs">Terima kasih atas dukungan Anda! 🙏</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
