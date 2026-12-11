<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageInterface;
use Intervention\Image\Typography\FontFactory;

class PhotoImageService
{
    /**
     * Process an uploaded photo: save the untouched original, then produce a
     * 600px-wide watermarked JPEG thumbnail at 80% quality.
     *
     * @return array{image_path: string, thumbnail_path: string}
     */
    public function store(UploadedFile $file, string $photographerName): array
    {
        $disk = photo_disk();
        $id = Str::uuid()->toString();
        $ext = strtolower($file->getClientOriginalExtension()) ?: 'jpg';

        // 1. Original — stored as-is.
        $originalPath = 'photos/'.$id.'.'.$ext;
        Storage::disk($disk)->putFileAs('photos', $file, $id.'.'.$ext);

        // 2. Thumbnail — 600px wide, watermarked, JPEG @ 80%.
        $manager = new ImageManager(new Driver());
        $image = $manager->decodePath($file->getRealPath());

        $image->scaleDown(width: 600);
        $this->applyWatermark($image, '© '.$photographerName.' - AltaraPix');

        $thumbnailPath = 'photos/'.$id.'_thumb.jpg';
        Storage::disk($disk)->put(
            $thumbnailPath,
            $image->encode(new JpegEncoder(quality: 80))->toString()
        );

        return [
            'image_path' => $originalPath,
            'thumbnail_path' => $thumbnailPath,
        ];
    }

    private function applyWatermark(ImageInterface $image, string $text): void
    {
        $fontSize = max(11, (int) round($image->width() / 45));

        $image->text(
            $text,
            (int) $image->width() - 10,
            (int) $image->height() - 10,
            function (FontFactory $font) use ($fontSize): void {
                $font->file(resource_path('fonts/NotoSansMono-Regular.ttf'));
                $font->size($fontSize);
                $font->color('#ffffff');
                $font->stroke('#000000', 2);
                $font->align('right', 'bottom');
            }
        );
    }
}
