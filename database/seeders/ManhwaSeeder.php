<?php

namespace Database\Seeders;

use App\Models\Chapter_pages;
use App\Models\Chapters;
use App\Models\Manhwa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ManhwaSeeder extends Seeder
{
    public function run(): void
    {
        $manhwas = [
            [
                'title' => 'Solo Leveling',
                'alternative_title' => 'Na Honjaman Level Up',
                'synopsis' => 'Sepuluh tahun lalu, setelah "Gate" yang menghubungkan dunia nyata dengan dunia monster terbuka, beberapa orang biasa menerima kekuatan untuk berburu monster di dalam Gate.',
                'cover_image' => 'https://placehold.co/400x600/1e293b/ffffff?text=Solo+Leveling',
                'author' => 'Chugong',
                'status' => 'completed',
                'release_year' => 2018,
                'views' => 15420,
            ],
            [
                'title' => 'Omniscient Reader\'s Viewpoint',
                'alternative_title' => 'Jeonjijeok Dokja Sijeom',
                'synopsis' => 'Kim Dokja hanyalah seorang pekerja kantoran biasa yang satu-satunya hobinya adalah membaca novel web favoritnya berjudul Tiga Cara Bertahan Hidup di Dunia yang Hancur.',
                'cover_image' => 'https://placehold.co/400x600/0f172a/38bdf8?text=ORV',
                'author' => 'Sing Shong',
                'status' => 'ongoing',
                'release_year' => 2020,
                'views' => 9850,
            ],
        ];

        foreach ($manhwas as $data) {
            $manhwa = Manhwa::create([
                'title' => $data['title'],
                'slug' => Str::slug($data['title']),
                'alternative_title' => $data['alternative_title'],
                'synopsis' => $data['synopsis'],
                'cover_image' => $data['cover_image'],
                'author' => $data['author'],
                'status' => $data['status'],
                'release_year' => $data['release_year'],
                'views' => $data['views'],
            ]);

            // Buat 3 chapter contoh untuk setiap manhwa
            for ($ch = 1; $ch <= 3; $ch++) {
                $chapter = Chapters::create([
                    'manhwa_id' => $manhwa->id,
                    'chapter_number' => $ch,
                    'title' => "Episode {$ch}",
                    'slug' => "chapter-{$ch}",
                    'views' => rand(100, 1000),
                    'released_at' => now()->subDays(4 - $ch),
                ]);

                // Buat 5 halaman panel vertikal per chapter
                for ($page = 1; $page <= 5; $page++) {
                    Chapter_pages::create([
                        'chapter_id' => $chapter->id,
                        'page_number' => $page,
                        'image_path' => "https://placehold.co/800x1200/18181b/e4e4e7?text={$manhwa->slug}+Ch+{$ch}+Page+{$page}",
                    ]);
                }
            }
        }
    }
}