<x-app-layout>
    <x-slot name="title">Profil Saya | AltaraPix</x-slot>

    <div class="mx-auto max-w-4xl px-4 py-6 sm:px-6 lg:px-8">
        <h1 class="text-xl font-bold text-white">Profil Saya</h1>
        <p class="mt-1 text-sm text-gray-500">Statistik dan pengaturan akun.</p>

        {{-- Stats --}}
        <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="card p-4 text-center">
                <p class="font-mono text-2xl font-bold text-cyan-300">{{ $user->photos_count }}</p>
                <p class="mt-1 text-xs text-gray-500">Foto Diunggah</p>
            </div>
            <div class="card p-4 text-center">
                <p class="font-mono text-2xl font-bold text-red-400">{{ $totalLikesReceived }}</p>
                <p class="mt-1 text-xs text-gray-500">Likes Diterima</p>
            </div>
            <div class="card p-4 text-center">
                <p class="font-mono text-2xl font-bold text-cyan-300">{{ $user->comments_count }}</p>
                <p class="mt-1 text-xs text-gray-500">Komentar Ditulis</p>
            </div>
            <div class="card p-4 text-center">
                <p class="font-mono text-2xl font-bold text-amber-300">{{ number_format($totalViews) }}</p>
                <p class="mt-1 text-xs text-gray-500">Total Views</p>
            </div>
        </div>

        {{-- Edit profile + avatar --}}
        <div class="card mt-6 p-6">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400">Profil &amp; Avatar</h2>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-4 space-y-5">
                @csrf
                @method('PATCH')

                <div class="flex items-center gap-4">
                    @if ($user->avatar_path)
                        <img src="{{ photo_url($user->avatar_path) }}" alt="Avatar" class="h-16 w-16 rounded-sm border border-gray-700 object-cover">
                    @else
                        <span class="flex h-16 w-16 items-center justify-center rounded-sm bg-cyan-500/20 font-mono text-2xl font-bold text-cyan-300">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </span>
                    @endif
                    <div>
                        <p class="text-sm font-medium text-gray-200">{{ $user->name }}</p>
                        <p class="font-mono text-xs text-gray-500">{{ $user->email }}</p>
                        <p class="text-xs text-gray-500">
                            {{ $user->isAdmin() ? 'Role: Admin' : 'Role: User' }}
                        </p>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="name">Nama</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" class="input mt-1" required autocomplete="name">
                        @error('name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label" for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="input mt-1" required autocomplete="username">
                        @error('email')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="label" for="avatar">Ganti Avatar</label>
                    <input id="avatar" type="file" name="avatar" accept=".jpg,.jpeg,.png"
                           class="input mt-1 file:mr-3 file:rounded-sm file:border-0 file:bg-ink-750 file:px-3 file:py-1.5 file:text-sm file:text-gray-200">
                    <p class="mt-1 text-xs text-gray-500">Opsional — .jpg / .jpeg / .png, maks 2MB.</p>
                    @error('avatar')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                    @if (session('status') === 'profile-updated')
                        <span x-data="{ show: true }" x-init="setTimeout(() => show = false, 2500)" x-show="show" class="font-mono text-sm text-green-400">Tersimpan.</span>
                    @endif
                </div>
            </form>
        </div>

        {{-- Password --}}
        <div class="card mt-6 p-6">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400">Ubah Password</h2>

            <form method="POST" action="{{ route('password.update') }}" class="mt-4 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="label" for="current_password">Password Saat Ini</label>
                    <input id="current_password" type="password" name="current_password" class="input mt-1" autocomplete="current-password" required>
                    @error('current_password')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="password">Password Baru</label>
                        <input id="password" type="password" name="password" class="input mt-1" autocomplete="new-password" required>
                        @error('password')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label" for="password_confirmation">Konfirmasi Password Baru</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="input mt-1" autocomplete="new-password" required>
                    </div>
                </div>

                <button type="submit" class="btn-primary">Update Password</button>
            </form>
        </div>
    </div>
</x-app-layout>
