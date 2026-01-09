<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NavLinksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $links = [
                // Store route names instead of URLs - NavComposer will convert to URLs
                ['label' => 'Home', 'href' => 'home', 'pattern' => '/', 'position' => 0, 'is_visible' => true],
                ['label' => 'Produk', 'href' => 'produk.index', 'pattern' => 'produk*', 'position' => 10, 'is_visible' => true],
                ['label' => 'Layanan', 'href' => 'layanan', 'pattern' => 'layanan*', 'position' => 20, 'is_visible' => true],
                ['label' => 'Kalkulator Biaya', 'href' => 'calculator', 'pattern' => 'calculator*', 'position' => 30, 'is_visible' => true],
                ['label' => 'Galeri Testimoni', 'href' => 'galeri', 'pattern' => 'galeri*', 'position' => 40, 'is_visible' => true],
        ];

        foreach ($links as $link) {
            // Insert only if a link with same href doesn't already exist (idempotent)
            $exists = DB::table('navlinks')->where('href', $link['href'])->exists();
            if (! $exists) {
                DB::table('navlinks')->insert(array_merge($link, ['created_at' => $now, 'updated_at' => $now]));
            }
        }
    }
}
