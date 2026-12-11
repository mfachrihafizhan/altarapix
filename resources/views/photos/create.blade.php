<x-app-layout>
    <x-slot name="title">Upload Foto | AltaraPix</x-slot>

    <div class="mx-auto max-w-3xl px-4 py-6 sm:px-6 lg:px-8">
        <h1 class="text-xl font-bold text-white">Upload Foto</h1>
        <p class="mt-1 text-sm text-gray-500">
            Foto langsung tayang setelah diunggah. Maks 5 upload/jam, file maks 5MB (.jpg / .jpeg / .png).
        </p>

        <form method="POST" action="{{ route('photos.store') }}" enctype="multipart/form-data" class="card mt-6 space-y-5 p-6">
            @csrf

            <div>
                <label class="label" for="image">Gambar <span class="text-red-400">*</span></label>
                <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png"
                       class="input mt-1 file:mr-3 file:rounded-sm file:border-0 file:bg-ink-750 file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-gray-200 hover:file:bg-ink-700"
                       required>
                @error('image')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="airline">Nama Maskapai <span class="text-red-400">*</span></label>
                    <input type="text" id="airline" name="airline" value="{{ old('airline') }}"
                           placeholder="Contoh: Garuda Indonesia"
                           class="input mt-1" maxlength="100" required>
                    @error('airline')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="aircraft">Tipe Pesawat</label>
                    <input type="text" id="aircraft" name="aircraft" value="{{ old('aircraft') }}"
                           placeholder="Contoh: Boeing 737-800"
                           class="input mt-1" maxlength="100">
                    @error('aircraft')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="airport">Bandara</label>
                    <input type="text" id="airport" name="airport" value="{{ old('airport') }}"
                           placeholder="Contoh: Soekarno-Hatta International"
                           class="input mt-1" maxlength="100">
                    @error('airport')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="registration">Registrasi</label>
                    <input type="text" id="registration" name="registration" value="{{ old('registration') }}"
                           placeholder="Contoh: PK-GFM atau pk-gfm atau PK GFM"
                           class="input mt-1 font-mono uppercase" maxlength="32">
                    <p class="mt-1 text-xs text-gray-500">Input bebas — huruf besar/kecil, dengan/tanpa strip.</p>
                    @error('registration')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="taken_at">Tanggal Pengambilan</label>
                    <input type="date" id="taken_at" name="taken_at" value="{{ old('taken_at') }}" class="input mt-1">
                    @error('taken_at')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>
                <div class="flex items-end">
                    <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-300">
                        <input type="checkbox" name="is_virtual" value="1" @checked(old('is_virtual')) class="rounded-sm border-gray-600 bg-ink-800 text-cyan-500 focus:ring-cyan-500/40">
                        Ini penerbangan Virtual (simulator)
                    </label>
                </div>
            </div>

            <div>
                <label class="label" for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="input mt-1" placeholder="Ceritakan momen spotting ini...">{{ old('description') }}</textarea>
                @error('description')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="btn-primary">Upload Foto</button>
                <a href="{{ route('home') }}" class="btn-outline">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
