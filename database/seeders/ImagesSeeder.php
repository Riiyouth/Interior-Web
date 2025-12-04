<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Image;

class ImagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $slides = [
            [
                'path' => 'img/slidepage.webp',
                'title' => 'Welcome to Our Store',
                'subtitle' => 'Quality interior products for your home',
                'position' => 0,
                'is_visible' => true,
            ],
            [
                'path' => 'img/slidepage2.webp',
                'title' => 'Produk Unggulan',
                'subtitle' => 'Lihat koleksi produk terbaik kami',
                'position' => 1,
                'is_visible' => true,
            ],
        ];

        foreach ($slides as $s) {
            // Use updateOrCreate keyed by `path` so running the seeder multiple
            // times won't create duplicates. Adjust the unique key if you
            // prefer another dedupe strategy.
            Image::updateOrCreate(
                ['path' => $s['path']],
                [
                    'title' => $s['title'] ?? null,
                    'subtitle' => $s['subtitle'] ?? null,
                    'position' => $s['position'] ?? 0,
                    'is_visible' => $s['is_visible'] ?? true,
                ]
            );
        }
    }
}
