<?php

namespace Database\Seeders;

use App\Models\GalleryAlbum;
use App\Models\MediaItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MediaSeeder extends Seeder
{
    /**
     * Tanzanian photographs stored in database/seeders/assets/images and copied
     * into the public media library so administrators can replace them in the CMS.
     */
    protected array $photos = [
        'hero.jpg' => [
            'en' => ['Tanzania landscape', 'Tanzanian landscape representing the landscapes GREEN BREATH restores.'],
            'sw' => ['Mandhari ya Tanzania', 'Mandhari ya Tanzania inayowakilisha maeneo ambayo GREEN BREATH inarejesha.'],
        ],
        'restoration.jpg' => [
            'en' => ['Community tree planting', 'Community members planting trees together.'],
            'sw' => ['Upandaji miti wa jamii', 'Wanajamii wakipanda miti pamoja.'],
        ],
        'about.jpg' => [
            'en' => ['Environmental volunteers', 'Volunteers taking part in an environmental activity.'],
            'sw' => ['Wajitoleaji wa mazingira', 'Wajitoleaji wakishiriki shughuli ya mazingira.'],
        ],
        'mission.jpg' => [
            'en' => ['Tree planting in Arusha', 'Tree planting activity in Arusha, Tanzania.'],
            'sw' => ['Upandaji miti Arusha', 'Shughuli ya upandaji miti Arusha, Tanzania.'],
        ],
        'vision.jpg' => [
            'en' => ['Forest in Kilolo District', 'Parinari forest in Kilolo District, Tanzania.'],
            'sw' => ['Msitu wilayani Kilolo', 'Msitu wa Parinari wilayani Kilolo, Tanzania.'],
        ],
        'project-quarry.jpg' => [
            'en' => ['Quarrying in Dar es Salaam', 'Quarrying activity affecting land in Dar es Salaam.'],
            'sw' => ['Uchimbaji jijini Dar es Salaam', 'Shughuli ya uchimbaji inayoathiri ardhi jijini Dar es Salaam.'],
        ],
        'project-river.jpg' => [
            'en' => ['Rufiji River', 'The Rufiji River in Tanzania.'],
            'sw' => ['Mto Rufiji', 'Mto Rufiji nchini Tanzania.'],
        ],
        'project-dumpsite.jpg' => [
            'en' => ['Waste recycling site in Dar es Salaam', 'A waste recycling site outside Dar es Salaam.'],
            'sw' => ['Kituo cha urejelezaji taka Dar es Salaam', 'Kituo cha urejelezaji taka nje ya Dar es Salaam.'],
        ],
        'project-solar.jpg' => [
            'en' => ['Solar power in Tanzania', 'Solar panels installed in Tanzania.'],
            'sw' => ['Nishati ya jua Tanzania', 'Paneli za jua zilizofungwa nchini Tanzania.'],
        ],
        'project-briquette.jpg' => [
            'en' => ['Waste bottle recycling', 'Recycling of waste bottles in Dar es Salaam.'],
            'sw' => ['Urejelezaji wa chupa za taka', 'Urejelezaji wa chupa za taka jijini Dar es Salaam.'],
        ],
        'project-borrowpit.jpg' => [
            'en' => ['Quarry mine', 'A quarry mine landscape.'],
            'sw' => ['Chimbo cha uchimbaji', 'Mandhari ya chimbo cha uchimbaji.'],
        ],
        'gallery-1.jpg' => [
            'en' => ['Tree planting with DUSAFO', 'Community tree planting supported by DUSAFO.'],
            'sw' => ['Upandaji miti na DUSAFO', 'Upandaji miti wa jamii ukisaidiwa na DUSAFO.'],
        ],
        'gallery-2.jpg' => [
            'en' => ['Waste entering a river', 'Waste disposal affecting a river in Dar es Salaam.'],
            'sw' => ['Taka zikiingia mtoni', 'Utupaji taka unaoathiri mto jijini Dar es Salaam.'],
        ],
        'gallery-3.jpg' => [
            'en' => ['Volunteer collecting waste', 'A volunteer collecting waste as part of a clean-up.'],
            'sw' => ['Mjitoleaji akikusanya taka', 'Mjitoleaji akikusanya taka wakati wa usafi.'],
        ],
        'gallery-4.jpg' => [
            'en' => ['Children in Tanzania', 'School children in Tanzania.'],
            'sw' => ['Watoto Tanzania', 'Watoto wa shule nchini Tanzania.'],
        ],
        'gallery-5.jpg' => [
            'en' => ['Parinari forest, Kilolo', 'Parinari forest in Kilolo District, Tanzania.'],
            'sw' => ['Msitu wa Parinari, Kilolo', 'Msitu wa Parinari wilayani Kilolo, Tanzania.'],
        ],
        'gallery-6.jpg' => [
            'en' => ['Tree planting', 'A community tree planting activity in Tanzania.'],
            'sw' => ['Upandaji miti', 'Shughuli ya upandaji miti ya jamii nchini Tanzania.'],
        ],
        'gallery-7.jpg' => [
            'en' => ['Local market in Bunju', 'A local market in Bunju, Tanzania.'],
            'sw' => ['Soko la ndani Bunju', 'Soko la ndani huko Bunju, Tanzania.'],
        ],
        'gallery-8.jpg' => [
            'en' => ['Market in Tanzania', 'A market scene in Tanzania.'],
            'sw' => ['Soko Tanzania', 'Mandhari ya soko nchini Tanzania.'],
        ],
        'gallery-9.jpg' => [
            'en' => ['Ngorongoro landscape', 'Landscape in the Ngorongoro Conservation Area, Tanzania.'],
            'sw' => ['Mandhari ya Ngorongoro', 'Mandhari katika Hifadhi ya Ngorongoro, Tanzania.'],
        ],
        'gallery-10.jpg' => [
            'en' => ['Planting a tree', 'A community member planting a tree.'],
            'sw' => ['Kupanda mti', 'Mwanajamii akipanda mti.'],
        ],
    ];

    public function run(): void
    {
        Storage::disk('public')->makeDirectory('gallery');

        $sourceDirectory = database_path('seeders/assets/images');

        foreach ($this->photos as $file => $translations) {
            $english = $translations['en'];
            $swahili = $translations['sw'];
            $source = $sourceDirectory.'/'.$file;

            if (! is_file($source)) {
                continue;
            }

            $path = 'gallery/'.$file;
            Storage::disk('public')->put($path, (string) file_get_contents($source));

            $dimensions = @getimagesize($source);
            $name = pathinfo($file, PATHINFO_FILENAME);

            MediaItem::query()->updateOrCreate(
                ['path' => $path],
                [
                    'disk' => 'public',
                    'filename' => $file,
                    'original_name' => $file,
                    'mime_type' => 'image/jpeg',
                    'size' => Storage::disk('public')->size($path),
                    'width' => $dimensions[0] ?? null,
                    'height' => $dimensions[1] ?? null,
                    'alt' => ['en' => $english[0], 'sw' => $swahili[0]],
                    'caption' => ['en' => $english[1], 'sw' => $swahili[1]],
                    'folder' => 'gallery',
                    'uploaded_by' => 1,
                    'sort_order' => 0,
                ],
            );

            $this->command?->getOutput()->writeln("  <info>✓</info> {$name}.jpg");
        }

        Storage::disk('public')->delete(
            collect(array_keys($this->photos))
                ->map(fn (string $file) => 'gallery/'.str_replace('.jpg', '.svg', $file))
                ->all(),
        );

        $primary = GalleryAlbum::query()->updateOrCreate(
            ['slug' => 'restoration-in-action'],
            [
                'title' => ['en' => 'Restoration in Action', 'sw' => 'Urejeshaji kwa Vitendo'],
                'description' => [
                    'en' => 'Field photographs from GREEN BREATH restoration sites, community nurseries and monitoring visits.',
                    'sw' => 'Picha za uwandani kutoka maeneo ya urejeshaji ya GREEN BREATH, vitalu vya jamii na ziara za ufuatiliaji.',
                ],
                'status' => 'published',
                'published_at' => now(),
                'sort_order' => 1,
            ],
        );

        $community = GalleryAlbum::query()->updateOrCreate(
            ['slug' => 'community-voices'],
            [
                'title' => ['en' => 'Community Voices', 'sw' => 'Sauti za Jamii'],
                'description' => [
                    'en' => 'The people, partnerships and local knowledge behind our restoration work.',
                    'sw' => 'Watu, ushirikiano na maarifa ya jamii nyuma ya kazi zetu za urejeshaji.',
                ],
                'status' => 'published',
                'published_at' => now(),
                'sort_order' => 2,
            ],
        );

        $primaryFiles = ['gallery-1.jpg', 'gallery-2.jpg', 'gallery-3.jpg', 'gallery-4.jpg', 'gallery-5.jpg', 'gallery-6.jpg'];
        $communityFiles = ['gallery-7.jpg', 'gallery-8.jpg', 'gallery-9.jpg', 'gallery-10.jpg'];

        foreach ($primaryFiles as $index => $file) {
            MediaItem::query()->where('path', 'gallery/'.$file)->update([
                'album_id' => $primary->id,
                'sort_order' => $index + 1,
            ]);
        }

        foreach ($communityFiles as $index => $file) {
            MediaItem::query()->where('path', 'gallery/'.$file)->update([
                'album_id' => $community->id,
                'sort_order' => $index + 1,
            ]);
        }

        $primary->update(['cover_media_id' => MediaItem::query()->where('path', 'gallery/gallery-1.jpg')->value('id')]);
        $community->update(['cover_media_id' => MediaItem::query()->where('path', 'gallery/gallery-7.jpg')->value('id')]);
    }
}
