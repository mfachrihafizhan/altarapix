<x-app-layout>
    <x-slot name="title">Control Tower | AltaraPix</x-slot>

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-white">Control Tower</h1>
                <p class="mt-1 text-sm text-gray-500">Panel moderasi — semua foto termasuk yang hidden.</p>
            </div>
            <a href="{{ route('admin.insights') }}" class="btn-outline !py-1.5">Insights &rarr;</a>
        </div>

        <div class="card mt-6 overflow-x-auto">
            <table class="w-full min-w-[900px] text-sm">
                <thead class="bg-ink-850 text-left text-xs uppercase tracking-wide text-gray-400">
                    <tr>
                        <th class="px-4 py-3">Foto</th>
                        <th class="px-4 py-3">Registrasi</th>
                        <th class="px-4 py-3">Uploader</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Likes</th>
                        <th class="px-4 py-3">Komentar</th>
                        <th class="px-4 py-3">Report</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse ($photos as $p)
                        <tr class="hover:bg-ink-850">
                            <td class="px-4 py-2">
                                <a href="{{ route('photos.show', $p) }}">
                                    <img src="{{ photo_url($p->thumbnail_path) }}" alt="" class="h-12 w-16 rounded-sm border border-gray-700 object-cover">
                                </a>
                            </td>
                            <td class="px-4 py-2 font-mono text-cyan-300">{{ $p->registration ?? '—' }}</td>
                            <td class="px-4 py-2 text-gray-300">{{ $p->user->name }}</td>
                            <td class="px-4 py-2">
                                @if ($p->status === 'visible')
                                    <span class="badge-cyan">VISIBLE</span>
                                @else
                                    <span class="badge-amber">HIDDEN</span>
                                @endif
                            </td>
                            <td class="px-4 py-2 font-mono text-gray-300">{{ $p->likes_count }}</td>
                            <td class="px-4 py-2 font-mono text-gray-300">{{ $p->comments_count }}</td>
                            <td class="px-4 py-2 font-mono {{ $p->reports_count >= 3 ? 'font-bold text-red-400' : 'text-gray-300' }}">{{ $p->reports_count }}</td>
                            <td class="px-4 py-2">
                                <div class="flex items-center gap-2">
                                    @if ($p->status === 'hidden')
                                        <form method="POST" action="{{ route('admin.photos.unhide', $p) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-outline !px-2.5 !py-1 text-xs">Unhide</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.photos.destroy', $p) }}" onsubmit="return confirm('Hapus foto ini secara permanen?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger !px-2.5 !py-1 text-xs">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-gray-500">Belum ada foto.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $photos->links() }}
        </div>
    </div>
</x-app-layout>
