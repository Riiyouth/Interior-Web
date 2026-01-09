<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $samples = [
            [
                'name' => 'Sofa Minimalis',
                'category' => 'sofa',
                'price' => '1250000.00',
                'img' => 'img/placeholder.png',
                'description' => 'Sofa nyaman untuk ruang tamu modern.',
            ],
            [
                'name' => 'Meja Kopi Kayu',
                'category' => 'meja',
                'price' => '450000.00',
                'img' => 'img/placeholder.png',
                'description' => 'Meja kopi solid dengan finishing natural.',
            ],
            [
                'name' => 'Rak Buku Minimalis',
                'category' => 'rak',
                'price' => '300000.00',
                'img' => 'img/placeholder.png',
                'description' => 'Rak buku multifungsi untuk perabot rumah.',
            ],
        ];

        foreach ($samples as $s) {
            Product::updateOrCreate(
                ['name' => $s['name']],
                [
                    'category' => $s['category'],
                    'price' => $s['price'],
                        // keep single `img` for backward-compatibility and add `images` JSON array
                        'img' => $s['img'],
                        'images' => [$s['img']],
                    'description' => $s['description'],
                ]
            );
        }
    }
}
