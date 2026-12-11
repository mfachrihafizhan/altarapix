<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-gray-800 bg-ink-900/95 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-14 items-center justify-between gap-4">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2">
                <svg class="h-6 w-6 text-cyan-400" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M21.5 15.5v-2l-8.5-5V3.5A1.5 1.5 0 0011.5 2a1.5 1.5 0 00-1.5 1.5v5l-8.5 5v2l8.5-2.5v5.5l-2 1.5V21l3.5-1 3.5 1v-1.5l-2-1.5V13l8.5 2.5z"/>
                </svg>
                <span class="text-lg font-bold text-white">Altara<span class="text-cyan-400">Pix</span></span>
                <span class="hidden font-mono text-[10px] uppercase tracking-wider text-gray-500 sm:inline">Spotting Real &amp; Virtual Aviation</span>
            </a>

            <!-- Search (desktop) -->
            <form method="GET" action="{{ route('home') }}" class="relative hidden max-w-md flex-1 md:block">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                </svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari registrasi, maskapai, bandara..." class="input py-1.5 pl-9">
            </form>

            <!-- Right side -->
            <div class="flex shrink-0 items-center gap-2">
                @auth
                    <a href="{{ route('photos.create') }}" class="btn-primary !px-3 !py-1.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        <span class="hidden sm:inline">Upload</span>
                    </a>

                    <a href="https://discord.gg/XpQk9EUz" target="_blank" rel="noopener" class="btn-outline !px-2.5 !py-1.5" title="Discord">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.317 4.369a19.79 19.79 0 00-4.885-1.515.074.074 0 00-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 00-5.487 0 12.64 12.64 0 00-.617-1.25.077.077 0 00-.079-.037A19.736 19.736 0 003.677 4.37a.07.07 0 00-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 00.031.057 19.9 19.9 0 005.993 3.03.078.078 0 00.084-.028c.462-.63.874-1.295 1.226-1.994a.076.076 0 00-.041-.106 13.107 13.107 0 01-1.872-.892.077.077 0 01-.008-.128c.126-.094.252-.192.372-.291a.074.074 0 01.077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 01.078.01c.12.099.246.198.373.292a.077.077 0 01-.006.127 12.3 12.3 0 01-1.873.892.077.077 0 00-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 00.084.028 19.84 19.84 0 006.002-3.03.077.077 0 00.032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 00-.031-.03zM8.02 15.331c-1.182 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/></svg>
                    </a>

                    <!-- Profile dropdown -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2 rounded-sm border border-gray-700 p-1 hover:border-gray-500">
                            @if (Auth::user()->avatar_path)
                                <img src="{{ photo_url(Auth::user()->avatar_path) }}" class="h-6 w-6 rounded-sm object-cover" alt="{{ Auth::user()->name }}">
                            @else
                                <span class="flex h-6 w-6 items-center justify-center rounded-sm bg-cyan-500/20 font-mono text-xs font-bold text-cyan-300">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                            @endif
                        </button>

                        <div x-show="open" x-transition @click.outside="open = false" class="card absolute right-0 mt-2 w-48 overflow-hidden py-1 shadow-xl shadow-black/50">
                            <div class="border-b border-gray-800 px-4 py-2">
                                <p class="truncate text-sm font-medium text-gray-100">{{ Auth::user()->name }}</p>
                                <p class="truncate font-mono text-xs text-gray-500">{{ Auth::user()->email }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-ink-800 hover:text-white">Profil Saya</a>
                            <a href="{{ route('photos.create') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-ink-800 hover:text-white">Upload Foto</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-red-400 hover:bg-ink-800">Logout</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="https://discord.gg/XpQk9EUz" target="_blank" rel="noopener" class="btn-outline !px-2.5 !py-1.5" title="Discord">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.317 4.369a19.79 19.79 0 00-4.885-1.515.074.074 0 00-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 00-5.487 0 12.64 12.64 0 00-.617-1.25.077.077 0 00-.079-.037A19.736 19.736 0 003.677 4.37a.07.07 0 00-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 00.031.057 19.9 19.9 0 005.993 3.03.078.078 0 00.084-.028c.462-.63.874-1.295 1.226-1.994a.076.076 0 00-.041-.106 13.107 13.107 0 01-1.872-.892.077.077 0 01-.008-.128c.126-.094.252-.192.372-.291a.074.074 0 01.077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 01.078.01c.12.099.246.198.373.292a.077.077 0 01-.006.127 12.3 12.3 0 01-1.873.892.077.077 0 00-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 00.084.028 19.84 19.84 0 006.002-3.03.077.077 0 00.032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 00-.031-.03zM8.02 15.331c-1.182 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/></svg>
                    </a>
                    <a href="{{ route('login') }}" class="btn-outline !px-3 !py-1.5">Login</a>
                    <a href="{{ route('register') }}" class="btn-primary !px-3 !py-1.5">Register</a>
                @endauth
            </div>
        </div>

        <!-- Search (mobile) -->
        <form method="GET" action="{{ route('home') }}" class="pb-3 md:hidden">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari registrasi, maskapai, bandara..." class="input py-1.5">
        </form>
    </div>
</nav>
