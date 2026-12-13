<x-app-layout>
    <x-slot name="title">Insights | Control Tower</x-slot>

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-white">Insights</h1>
                <p class="mt-1 text-sm text-gray-500">Apa yang orang cari &amp; halaman yang nggak ketemu.</p>
            </div>
            <a href="{{ route('admin.index') }}" class="btn-outline !py-1.5">&larr; Moderasi</a>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="card p-4 text-center">
                <p class="font-mono text-2xl font-bold text-cyan-300">{{ number_format($searchTotal) }}</p>
                <p class="mt-1 text-xs text-gray-500">Total Pencarian</p>
            </div>
            <div class="card p-4 text-center">
                <p class="font-mono text-2xl font-bold text-amber-300">{{ number_format($notFoundTotal) }}</p>
                <p class="mt-1 text-xs text-gray-500">Total 404</p>
            </div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <div class="card p-4">
                <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400">Kata Kunci Pencarian</h2>
                <p class="mt-1 text-xs text-gray-500">"Kosong" = search yang hasilnya 0 &rarr; sinyal konten/fitur yang dibutuhin.</p>
                <div class="mt-3 overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="text-left text-xs uppercase text-gray-500">
                            <tr>
                                <th class="py-2">Kata kunci</th>
                                <th class="py-2 text-right">Cari</th>
                                <th class="py-2 text-right">Kosong</th>
                                <th class="py-2 text-right">Terakhir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @forelse ($searches as $s)
                                <tr>
                                    <td class="py-2 font-mono text-gray-200">{{ $s->query }}</td>
                                    <td class="py-2 text-right font-mono text-gray-300">{{ $s->searches }}</td>
                                    <td class="py-2 text-right font-mono {{ $s->empty_searches > 0 ? 'font-bold text-amber-400' : 'text-gray-600' }}">{{ $s->empty_searches }}</td>
                                    <td class="py-2 text-right font-mono text-xs text-gray-500">{{ \Illuminate\Support\Carbon::parse($s->last_searched_at ?? now())->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-8 text-center text-gray-500">Belum ada pencarian.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card p-4">
                <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400">404 &mdash; Halaman Tak Ditemukan</h2>
                <p class="mt-1 text-xs text-gray-500">Path yang sering 404 = orang harap halaman itu ada.</p>
                <div class="mt-3 overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="text-left text-xs uppercase text-gray-500">
                            <tr>
                                <th class="py-2">Path</th>
                                <th class="py-2 text-right">Hits</th>
                                <th class="py-2 text-right">Terakhir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @forelse ($notFounds as $n)
                                <tr>
                                    <td class="max-w-[220px] truncate py-2 font-mono text-gray-200" title="{{ $n->path }}">{{ $n->path }}</td>
                                    <td class="py-2 text-right font-mono text-gray-300">{{ $n->hits }}</td>
                                    <td class="py-2 text-right font-mono text-xs text-gray-500">{{ $n->last_seen_at?->diffForHumans() ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-8 text-center text-gray-500">Belum ada 404.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
