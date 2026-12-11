<?php

use Illuminate\Support\Facades\Storage;

if (! function_exists('photo_disk')) {
    /**
     * The disk photos are stored on (reads .env PHOTO_DISK, defaults to the
     * public/local disk so images are web-accessible under /storage).
     */
    function photo_disk(): string
    {
        return (string) env('PHOTO_DISK', 'public');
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
