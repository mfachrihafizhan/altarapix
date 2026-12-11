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
    public function store(UploadedFile $file, string $photographerName): array
    {
        $disk = photo_disk();
        $id = Str::uuid()->toString();
        
        // Paksa semua jadi jpg biar seragam
        $ext = 'jpg'; 

        $manager = new ImageManager(new Driver());
        $image = $manager->decodePath($file->getRealPath());

        // 1. Pasang watermark LANGSUNG DI GAMBAR ASLI (resolusi penuh)
        $this->applyWatermark($image, '© '.$photographerName.' - AltaraPix');

        // 2. Simpan Gambar Asli (yang udah ada watermark-nya)
        $originalPath = 'photos/'.$id.'.'.$ext;
        Storage::disk($disk)->put(
            $originalPath,
            $image->encode(new JpegEncoder(quality: 90))->toString()
        );

        // 3. Bikin Thumbnail dari gambar yang UDAH di-watermark
        // (Watermark otomatis ikut mengecil, gak perlu digambar ulang)
        $image->scaleDown(width: 600);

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
        // Ukuran font dinamis: 1.8% dari lebar gambar asli (biar gak kebesaran)
        $fontSize = max(16, (int) round($image->width() * 0.018));

        // Jarak dari pinggir layar
        $padding = (int) round($image->width() * 0.02);

        $image->text(
            $text,
            (int) $image->width() - $padding,
            (int) $image->height() - $padding,
            function (FontFactory $font) use ($fontSize): void {
                $font->file(resource_path('fonts/NotoSansMono-Regular.ttf'));
                $font->size($fontSize);
                $font->color('#ffffff');
                $font->stroke('#000000', 2); // Outline hitam biar kebaca
                $font->align('right', 'bottom');
            }
        );
    }
}