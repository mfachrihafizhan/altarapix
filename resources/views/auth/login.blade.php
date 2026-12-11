<x-guest-layout>
    <x-slot name="title">Login | AltaraPix</x-slot>

    <h2 class="text-lg font-bold text-white">Login</h2>
    <p class="mt-1 text-sm text-gray-500">Masuk ke akun AltaraPix Anda.</p>

    @if (session('status'))
        <p class="mt-4 rounded-sm border border-green-500/40 bg-green-500/10 px-3 py-2 text-sm text-green-300">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label class="label" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="input mt-1" required autofocus autocomplete="username">
            @error('email')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="label" for="password">Password</label>
            <input id="password" type="password" name="password" class="input mt-1" required autocomplete="current-password">
            @error('password')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-sm text-gray-300">
                <input type="checkbox" name="remember" class="rounded-sm border-gray-600 bg-ink-800 text-cyan-500 focus:ring-cyan-500/40">
                Remember me
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-cyan-400 hover:underline">Lupa password?</a>
            @endif
        </div>

        <button type="submit" class="btn-primary w-full">Login</button>

        <p class="text-center text-sm text-gray-500">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-cyan-400 hover:underline">Register</a>
        </p>
    </form>
</x-guest-layout>
