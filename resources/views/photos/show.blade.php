@php
    $ogTitle = ($photo->registration ?? 'Aircraft') . ' — ' . ($photo->airline?->name ?? 'Aviation') . ' | AltaraPix';
    $ogDesc = $photo->description ?: ('Foto pesawat ' . ($photo->registration ?? '') . ' di AltaraPix — Spotting Real & Virtual Aviation.');
    $ogImage = url(photo_url($photo->thumbnail_path));
@endphp

<x-app-layout>
    <x-slot name="title">{{ $ogTitle }}</x-slot>
    <x-slot name="description">{{ \Illuminate\Support\Str::limit($ogDesc, 160) }}</x-slot>
    <x-slot name="meta">
        <meta property="og:title" content="{{ $ogTitle }}">
        <meta property="og:description" content="{{ \Illuminate\Support\Str::limit($ogDesc, 160) }}">
        <meta property="og:image" content="{{ $ogImage }}">
        <meta property="og:type" content="article">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $ogTitle }}">
        <meta name="twitter:image" content="{{ $ogImage }}">
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
        @if ($photo->status !== 'visible')
            <div class="mb-4 rounded-sm border border-amber-500/40 bg-amber-500/10 px-4 py-2 text-sm text-amber-300">
                Foto ini disembunyikan (hidden). Hanya pemilik &amp; admin yang dapat melihatnya.
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
            {{-- Left column: image + actions + comments --}}
            <div class="min-w-0">
                <div class="card overflow-hidden">
                    <img src="{{ photo_url($photo->image_path) }}" alt="{{ $ogTitle }}" class="max-h-[75vh] w-full bg-black object-contain">
                </div>

                {{-- Actions --}}
                <div class="mt-4 flex flex-wrap items-center gap-2">
                    @auth
                        <form method="POST" action="{{ route('photos.like', $photo) }}">
                            @csrf
                            <button type="submit" class="{{ $liked ? 'btn-danger' : 'btn-outline' }} !py-1.5">
                                @if ($liked)
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                @else
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                @endif
                                <span>{{ $liked ? 'Liked' : 'Like' }}</span>
                                <span class="font-mono">{{ $photo->likes->count() }}</span>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('photos.report', $photo) }}">
                            @csrf
                            <button type="submit" class="btn-outline !py-1.5 text-amber-400" @disabled($reported)>
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <span>{{ $reported ? 'Dilaporkan' : 'Report' }}</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-outline !py-1.5">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            Login untuk Like
                        </a>
                    @endauth

                    <span class="ml-auto inline-flex items-center gap-3 font-mono text-xs text-gray-500">
                        <span class="inline-flex items-center gap-1">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            {{ $photo->views_count }}
                        </span>
                        <span class="inline-flex items-center gap-1">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            {{ $photo->comments->count() }}
                        </span>
                    </span>
                </div>

                {{-- Description --}}
                @if ($photo->description)
                    <p class="mt-4 text-sm leading-relaxed text-gray-300">{{ $photo->description }}</p>
                @endif

                {{-- Comments --}}
                <section class="mt-8 border-t border-gray-800 pt-6">
                    <h3 class="mb-4 text-sm font-semibold uppercase tracking-wide text-gray-400">
                        Komentar ({{ $photo->comments->count() }})
                    </h3>

                    @auth
                        <form method="POST" action="{{ route('photos.comments.store', $photo) }}" class="mb-6">
                            @csrf
                            <textarea name="body" rows="2" class="input" placeholder="Tulis komentar..." required></textarea>
                            @error('body')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                            <button type="submit" class="btn-primary mt-2 !py-1.5">Kirim Komentar</button>
                        </form>
                    @else
                        <p class="mb-6 text-sm text-gray-500">
                            <a href="{{ route('login') }}" class="text-cyan-400 hover:underline">Login</a> untuk berkomentar.
                        </p>
                    @endauth

                    <div class="space-y-4">
                        @forelse ($topLevelComments as $comment)
                            <div class="card p-4">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-6 w-6 items-center justify-center rounded-sm bg-cyan-500/20 font-mono text-xs font-bold text-cyan-300">
                                        {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                                    </span>
                                    <span class="text-sm font-medium text-gray-200">{{ $comment->user->name }}</span>
                                    <span class="font-mono text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="mt-2 text-sm text-gray-300">{{ $comment->body }}</p>

                                @auth
                                    <div x-data="{ open: false }" class="mt-2">
                                        <button @click="open = !open" class="font-mono text-xs text-cyan-400 hover:underline">Balas</button>
                                        <form x-show="open" x-cloak method="POST" action="{{ route('photos.comments.store', $photo) }}" class="mt-2">
                                            @csrf
                                            <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                            <textarea name="body" rows="2" class="input" placeholder="Balas komentar ini..." required></textarea>
                                            <button type="submit" class="btn-outline mt-2 !py-1.5">Kirim Balasan</button>
                                        </form>
                                    </div>
                                @endauth

                                {{-- Replies --}}
                                @foreach ($photo->comments->where('parent_id', $comment->id) as $reply)
                                    <div class="mt-3 border-l-2 border-gray-700 pl-4">
                                        <div class="flex items-center gap-2">
                                            <span class="flex h-5 w-5 items-center justify-center rounded-sm bg-amber-500/20 font-mono text-[10px] font-bold text-amber-300">
                                                {{ strtoupper(substr($reply->user->name, 0, 1)) }}
                                            </span>
                                            <span class="text-xs font-medium text-gray-300">{{ $reply->user->name }}</span>
                                            <span class="font-mono text-[11px] text-gray-500">{{ $reply->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="mt-1 text-sm text-gray-400">{{ $reply->body }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Belum ada komentar. Jadilah yang pertama!</p>
                        @endforelse
                    </div>
                </section>
            </div>

            {{-- Right column: metadata + map --}}
            <aside class="space-y-4">
                <div class="card p-4">
                    <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-400">Data Foto</h3>
                    <dl class="space-y-2.5 text-sm">
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-gray-500">Registrasi</dt>
                            <dd class="font-mono text-base font-bold text-cyan-300">{{ $photo->registration ?? '—' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-gray-500">Maskapai</dt>
                            <dd class="text-right text-gray-200">
                                {{ $photo->airline?->name ?? '—' }}
                                @if ($photo->airline?->icao)<span class="mono text-xs">({{ $photo->airline->icao }})</span>@endif
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-gray-500">Tipe</dt>
                            <dd class="font-mono text-right text-gray-200">{{ $photo->aircraft?->name ?? '—' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-gray-500">Bandara</dt>
                            <dd class="text-right text-gray-200">
                                {{ $photo->airport?->name ?? '—' }}
                                @if ($photo->airport && ($photo->airport->iata || $photo->airport->icao))<span class="mono text-xs">({{ $photo->airport->iata }}/{{ $photo->airport->icao }})</span>@endif
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-gray-500">Kategori</dt>
                            <dd>
                                @if ($photo->is_virtual)
                                    <span class="badge-amber">VIRTUAL</span>
                                @else
                                    <span class="badge-cyan">REAL</span>
                                @endif
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-gray-500">Tanggal</dt>
                            <dd class="font-mono text-gray-200">{{ $photo->taken_at?->format('d M Y') ?? '—' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-gray-500">Fotografer</dt>
                            <dd class="text-gray-200">{{ $photo->user->name }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-gray-500">Views</dt>
                            <dd class="font-mono text-gray-200">{{ $photo->views_count }}</dd>
                        </div>
                    </dl>
                </div>

                @if ($photo->airport && $photo->airport->latitude && $photo->airport->longitude)
                    <div class="card p-4">
                        <h3 class="mb-2 text-sm font-semibold uppercase tracking-wide text-gray-400">Lokasi Bandara</h3>
                        <div id="map" class="h-56 w-full rounded-sm border border-gray-800"
                             data-lat="{{ $photo->airport->latitude }}"
                             data-lng="{{ $photo->airport->longitude }}"
                             data-name="{{ $photo->airport->name }}"></div>
                    </div>
                    <script>
                        (function () {
                            var el = document.getElementById('map');
                            if (!el || !window.L) return;
                            var map = L.map('map').setView([parseFloat(el.dataset.lat), parseFloat(el.dataset.lng)], 12);
                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                maxZoom: 18,
                                attribution: '&copy; OpenStreetMap contributors'
                            }).addTo(map);
                            L.marker([parseFloat(el.dataset.lat), parseFloat(el.dataset.lng)]).addTo(map)
                                .bindPopup(el.dataset.name).openPopup();
                        })();
                    </script>
                @endif
            </aside>
        </div>
    </div>
</x-app-layout>
