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
                Bergabunglah dengan Grup WhatsApp kami untuk diskusi, berbagi foto, dan informasi lainnya.
            </p>
            <!-- GANTI LINK DI BAWAH DENGAN LINK GRUP WA LO -->
            <a href="https://chat.whatsapp.com/H6OEm9Y3PKB8VNOl4Yxwoi" target="_blank" rel="noopener" class="btn-primary mt-4">
                <!-- Ini Ikon WhatsApp (SVG) -->
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                Gabung Grup WhatsApp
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
