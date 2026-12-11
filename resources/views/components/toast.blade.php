@php
    $success = session('success');
    $error = session('error');
@endphp

@if ($success || $error)
    <div
        x-data="{ open: true }"
        x-init="setTimeout(() => open = false, 4500)"
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-x-6"
        x-transition:enter-end="opacity-100 translate-x-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-x-0"
        x-transition:leave-end="opacity-0 translate-x-6"
        class="fixed bottom-4 right-4 z-[100] w-full max-w-sm space-y-2 px-4 sm:px-0"
    >
        @if ($success)
            <div class="flex items-start gap-3 rounded-sm border border-green-500/40 bg-ink-900 px-4 py-3 shadow-xl shadow-black/40">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm text-green-200">{{ $success }}</span>
            </div>
        @endif

        @if ($error)
            <div class="flex items-start gap-3 rounded-sm border border-red-500/40 bg-ink-900 px-4 py-3 shadow-xl shadow-black/40">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span class="text-sm text-red-200">{{ $error }}</span>
            </div>
        @endif
    </div>
@endif
