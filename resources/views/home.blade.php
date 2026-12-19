<x-app-layout>
    <x-slot name="title">AltaraPix — Galeri Foto Pesawat</x-slot>

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        {{-- Top Photo of the Week --}}
        @if ($topPhotos->isNotEmpty())
            <section class="mb-8">
                <h2 class="mb-3 flex flex-wrap items-center gap-2 text-lg font-bold text-white">
                    <span class="badge-amber">TOP</span>
                    Photo of the Week
                    @if (! empty($topWeekRange))
                        <span class="font-mono text-xs font-normal text-gray-500">{{ $topWeekRange }}</span>
                    @endif
                </h2>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    @foreach ($topPhotos as $p)
                        <x-photo-card :photo="$p" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Search --}}
        <form method="GET" action="{{ route('home') }}" class="card mb-6 p-4">
            <div class="flex flex-col gap-2 sm:flex-row">
                <div class="relative flex-1">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                    </svg>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari registrasi, maskapai, tipe pesawat, atau bandara..." class="input py-2 pl-9">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="btn-primary">Cari</button>
                    <a href="{{ route('home') }}" class="btn-outline">Reset</a>
                </div>
            </div>
            @if (request('q'))
                <p class="mt-2 font-mono text-xs text-gray-500">Hasil pencarian untuk "{{ request('q') }}"</p>
            @endif
        </form>

        {{-- Grid --}}
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
            @forelse ($photos as $p)
                <x-photo-card :photo="$p" />
            @empty
                <p class="col-span-full py-20 text-center text-gray-500">
                    Tidak ada foto ditemukan.
                    <a href="{{ route('home') }}" class="text-cyan-400 hover:underline">Reset pencarian</a>
                </p>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $photos->links() }}
        </div>
    </div>
</x-app-layout>
