<?php

namespace Database\Seeders;

use App\Models\Aircraft;
use App\Models\Airline;
use App\Models\Airport;
use App\Models\Photo;
use App\Models\User;
use App\Services\PhotoImageService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin AltaraPix',
            'email' => 'admin@altarapix.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $spotterA = User::create([
            'name' => 'Spotter Alpha',
            'email' => 'spotter.alpha@altarapix.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $spotterB = User::create([
            'name' => 'Spotter Bravo',
            'email' => 'spotter.bravo@altarapix.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // 3 real + 3 virtual airlines
        $garuda = Airline::create(['name' => 'Garuda Indonesia', 'icao' => 'GIA', 'is_virtual' => false]);
        $lion = Airline::create(['name' => 'Lion Air', 'icao' => 'LNI', 'is_virtual' => false]);
        $citilink = Airline::create(['name' => 'Citilink', 'icao' => 'CTV', 'is_virtual' => false]);
        $nva = Airline::create(['name' => 'Nusantara Virtual', 'icao' => 'NVA', 'is_virtual' => true]);
        $gva = Airline::create(['name' => 'Garuda Virtual', 'icao' => 'GVL', 'is_virtual' => true]);
        $sky = Airline::create(['name' => 'Sky Archipelago', 'icao' => 'SKY', 'is_virtual' => true]);

        // 5 aircraft types
        $b738 = Aircraft::create(['name' => 'Boeing 737-800']);
        $a320 = Aircraft::create(['name' => 'Airbus A320']);
        $a330 = Aircraft::create(['name' => 'Airbus A330']);
        $b777 = Aircraft::create(['name' => 'Boeing 777']);
        $atr72 = Aircraft::create(['name' => 'ATR 72-600']);

        // 5 airports
        $cgk = Airport::create(['name' => 'Soekarno-Hatta International', 'iata' => 'CGK', 'icao' => 'WIII', 'latitude' => -6.1256, 'longitude' => 106.6559]);
        $dps = Airport::create(['name' => 'Ngurah Rai International', 'iata' => 'DPS', 'icao' => 'WADD', 'latitude' => -8.7482, 'longitude' => 115.1672]);
        $sub = Airport::create(['name' => 'Juanda International', 'iata' => 'SUB', 'icao' => 'WARR', 'latitude' => -7.3798, 'longitude' => 112.7868]);
        $kno = Airport::create(['name' => 'Kualanamu International', 'iata' => 'KNO', 'icao' => 'WIMM', 'latitude' => 3.6422, 'longitude' => 98.8852]);
        $upg = Airport::create(['name' => 'Sultan Hasanuddin International', 'iata' => 'UPG', 'icao' => 'WAAA', 'latitude' => -5.0616, 'longitude' => 119.5540]);

        $specs = [
            ['airline' => $garuda, 'aircraft' => $b738, 'airport' => $cgk, 'reg' => 'PK-GFM', 'virtual' => false, 'desc' => 'Garuda Indonesia 737-800 berputar menuju runway 25L Soekarno-Hatta.'],
            ['airline' => $lion, 'aircraft' => $b738, 'airport' => $sub, 'reg' => 'PK-LKH', 'virtual' => false, 'desc' => 'Lion Air lepas landas dari Juanda, senja hari.'],
            ['airline' => $citilink, 'aircraft' => $a320, 'airport' => $dps, 'reg' => 'PK-GQA', 'virtual' => false, 'desc' => 'Citilink A320 final approach Ngurah Rai.'],
            ['airline' => $garuda, 'aircraft' => $a330, 'airport' => $upg, 'reg' => 'PK-GPZ', 'virtual' => false, 'desc' => 'Garuda A330-300 parkir di apron Sultan Hasanuddin.'],
            ['airline' => $lion, 'aircraft' => $b777, 'airport' => $kno, 'reg' => 'PK-LHG', 'virtual' => false, 'desc' => 'Boeing 777 heavy departure Kualanamu.'],
            ['airline' => $citilink, 'aircraft' => $atr72, 'airport' => $sub, 'reg' => 'PK-GJQ', 'virtual' => false, 'desc' => 'Citilink ATR 72-600 regional hop.'],
            ['airline' => $nva, 'aircraft' => $a320, 'airport' => $cgk, 'reg' => 'NVA-204', 'virtual' => true, 'desc' => 'Nusantara Virtual A320 route CGK-DPS (sim).'],
            ['airline' => $gva, 'aircraft' => $b738, 'airport' => $dps, 'reg' => 'PK-GVA', 'virtual' => true, 'desc' => 'Garuda Virtual 737-800 fly-in Bali.'],
            ['airline' => $sky, 'aircraft' => $a330, 'airport' => $upg, 'reg' => 'SKY-330', 'virtual' => true, 'desc' => 'Sky Archipelago A330 long haul virtual.'],
            ['airline' => $nva, 'aircraft' => $atr72, 'airport' => $kno, 'reg' => 'NVA-072', 'virtual' => true, 'desc' => 'Nusantara Virtual ATR short hop Sumatra.'],
            ['airline' => $sky, 'aircraft' => $b777, 'airport' => $cgk, 'reg' => 'SKY-777', 'virtual' => true, 'desc' => 'Sky Archipelago 777 virtual long haul.'],
            ['airline' => $gva, 'aircraft' => $a320, 'airport' => $sub, 'reg' => 'PK-GV2', 'virtual' => true, 'desc' => 'Garuda Virtual A320 domestic leg.'],
        ];

        $images = app(PhotoImageService::class);

        foreach ($specs as $i => $s) {
            $file = $this->placeholderFile($i);

            $paths = $images->store($file, $admin->name);

            $photo = Photo::create([
                'user_id' => $admin->id,
                'airline_id' => $s['airline']->id,
                'aircraft_id' => $s['aircraft']->id,
                'airport_id' => $s['airport']->id,
                'registration' => $s['reg'],
                'is_virtual' => $s['virtual'],
                'image_path' => $paths['image_path'],
                'thumbnail_path' => $paths['thumbnail_path'],
                'status' => 'visible',
                'taken_at' => now()->subDays(rand(1, 60))->toDateString(),
                'description' => $s['desc'],
                'views_count' => rand(10, 500),
            ]);

            foreach ([$spotterA, $spotterB] as $u) {
                if (rand(0, 1)) {
                    $photo->likes()->create(['user_id' => $u->id]);
                }
            }

            $photo->comments()->create([
                'user_id' => $spotterA->id,
                'body' => 'Nice shot! Lighting-nya mantap.',
            ]);

            if (rand(0, 1)) {
                $parent = $photo->comments()->create([
                    'user_id' => $spotterB->id,
                    'body' => 'Great composition. Kamera apa ini?',
                ]);
                $photo->comments()->create([
                    'user_id' => $admin->id,
                    'parent_id' => $parent->id,
                    'body' => 'Terima kasih! Mirrorless full-frame.',
                ]);
            }
        }
    }

    private function placeholderFile(int $seed): UploadedFile
    {
        $tmp = tempnam(sys_get_temp_dir(), 'altarapix-seed');

        $ctx = stream_context_create(['http' => ['timeout' => 8, 'follow_location' => true]]);
        $content = @file_get_contents('https://picsum.photos/seed/altarapix'.$seed.'/1200/800', false, $ctx);

        if ($content === false || strlen($content) < 200) {
            $this->generatePlaceholder($tmp, $seed);
        } else {
            file_put_contents($tmp, $content);
        }

        return new UploadedFile($tmp, 'seed'.$seed.'.jpg', 'image/jpeg', UPLOAD_ERR_OK, true);
    }

    private function generatePlaceholder(string $path, int $seed): void
    {
        $im = imagecreatetruecolor(1200, 800);
        $shades = [18, 22, 26, 30, 34, 38];
        $bg = imagecolorallocate($im, $shades[$seed % 6] + 6, 20, 28);
        imagefill($im, 0, 0, $bg);

        $accent = imagecolorallocate($im, 0, 200, 220);
        $white = imagecolorallocate($im, 230, 230, 230);

        imagestring($im, 5, 60, 60, 'ALTARAPIX SEED '.($seed + 1), $accent);
        imagestring($im, 4, 60, 110, 'Placeholder aircraft photo', $white);
        imagestring($im, 3, 60, 140, 'Spotting Real & Virtual Aviation', $white);

        imagejpeg($im, $path, 90);
        imagedestroy($im);
    }
}
