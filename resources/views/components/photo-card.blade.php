@props(['photo'])

<a href="{{ route('photos.show', $photo) }}" class="card group block overflow-hidden transition-colors hover:border-cyan-500/60">
    <div class="relative aspect-[4/3] overflow-hidden bg-ink-800">
        <img
            src="{{ photo_url($photo->thumbnail_path) }}"
            alt="{{ $photo->registration ?? 'Aircraft photo' }}"
            loading="lazy"
            class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
        >
        <div class="absolute left-2 top-2 flex gap-1">
            @if ($photo->is_virtual)
                <span class="badge-amber">VIRTUAL</span>
            @endif
        </div>
        <div class="absolute inset-x-0 bottom-0 flex items-end justify-between bg-gradient-to-t from-black/90 via-black/40 to-transparent p-2">
            <span class="font-mono text-xs font-bold text-cyan-300">{{ $photo->registration ?? 'N/A' }}</span>
            <span class="flex items-center gap-2 font-mono text-[11px] text-gray-300">
                <span class="inline-flex items-center gap-1">
                    <svg class="h-3.5 w-3.5 text-red-400" fill="currentColor" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    {{ $photo->likes_count ?? 0 }}
                </span>
                <span class="inline-flex items-center gap-1">
                    <svg class="h-3.5 w-3.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    {{ $photo->comments_count ?? 0 }}
                </span>
            </span>
        </div>
    </div>
    <div class="border-t border-gray-800 p-3">
        <p class="truncate text-sm font-medium text-gray-100">{{ $photo->airline?->name ?? '—' }}</p>
        <p class="mt-0.5 truncate font-mono text-xs text-gray-500">
            {{ $photo->aircraft?->name ?? '' }}
            @if ($photo->airport)
                &middot; {{ $photo->airport->iata ?? $photo->airport->icao ?? $photo->airport->name }}
            @endif
        </p>
    </div>
</a>
