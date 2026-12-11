<x-guest-layout>
    <x-slot name="title">Register | AltaraPix</x-slot>

    <h2 class="text-lg font-bold text-white">Buat Akun</h2>
    <p class="mt-1 text-sm text-gray-500">Bergabung dengan komunitas spotting AltaraPix.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label class="label" for="name">Nama</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="input mt-1" required autofocus autocomplete="name">
            @error('name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="label" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="input mt-1" required autocomplete="username">
            @error('email')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="label" for="password">Password</label>
            <input id="password" type="password" name="password" class="input mt-1" required autocomplete="new-password">
            @error('password')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="label" for="password_confirmation">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="input mt-1" required autocomplete="new-password">
        </div>

        <p class="rounded-sm border border-gray-800 bg-ink-850 px-3 py-2 text-xs text-gray-400">
            Data yang Anda masukkan hanya digunakan untuk keperluan login dan tidak akan disalahgunakan.
        </p>

        <button type="submit" class="btn-primary w-full">Register</button>

        <p class="text-center text-sm text-gray-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-cyan-400 hover:underline">Login</a>
        </p>
    </form>
</x-guest-layout>
