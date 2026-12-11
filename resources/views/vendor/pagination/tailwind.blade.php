@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between">
        <div class="flex flex-1 justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="btn-outline cursor-not-allowed opacity-50">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="btn-outline">Sebelumnya</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="btn-outline">Berikutnya</a>
            @else
                <span class="btn-outline cursor-not-allowed opacity-50">Berikutnya</span>
            @endif
        </div>

        <div class="hidden flex-1 items-center justify-between sm:flex">
            <div>
                <p class="text-sm text-gray-500">
                    Menampilkan
                    <span class="font-mono text-gray-300">{{ $paginator->firstItem() }}</span>
                    sampai
                    <span class="font-mono text-gray-300">{{ $paginator->lastItem() }}</span>
                    dari
                    <span class="font-mono text-gray-300">{{ $paginator->total() }}</span>
                    hasil
                </p>
            </div>

            <div>
                <span class="relative z-0 inline-flex -space-x-px rounded-sm">
                    {{-- Previous --}}
                    @if ($paginator->onFirstPage())
                        <span class="inline-flex cursor-not-allowed items-center rounded-l-sm border border-gray-700 px-3 py-2 text-sm text-gray-600">&laquo;</span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" class="inline-flex items-center rounded-l-sm border border-gray-700 px-3 py-2 text-sm text-gray-300 hover:bg-ink-800">&laquo;</a>
                    @endif

                    {{-- Elements --}}
                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span class="inline-flex items-center border border-gray-700 px-3 py-2 text-sm text-gray-500">{{ $element }}</span>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span class="inline-flex items-center border border-cyan-500 bg-cyan-500 px-3 py-2 text-sm font-semibold text-black">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="inline-flex items-center border border-gray-700 px-3 py-2 text-sm text-gray-300 hover:bg-ink-800">{{ $page }}</a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" class="inline-flex items-center rounded-r-sm border border-gray-700 px-3 py-2 text-sm text-gray-300 hover:bg-ink-800">&raquo;</a>
                    @else
                        <span class="inline-flex cursor-not-allowed items-center rounded-r-sm border border-gray-700 px-3 py-2 text-sm text-gray-600">&raquo;</span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
