<?php

use Illuminate\Support\Facades\Storage;

if (! function_exists('photo_disk')) {
    /**
     * The disk photos are stored on.
     * Priority:
     * 1. PHOTO_DISK (.env)
     * 2. FILESYSTEM_DISK (.env, default from config)
     * 3. 'public' (fallback for local dev)
     */
    function photo_disk(): string
    {
        return (string) env('PHOTO_DISK', config('filesystems.default', 'public'));
    }
}

if (! function_exists('photo_url')) {
    /**
     * Resolve a stored photo path to a public URL for the configured disk.
     */
    function photo_url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return Storage::disk(photo_disk())->url($path);
    }
}