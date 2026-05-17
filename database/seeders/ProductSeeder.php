<?php

namespace Database\Seeders;

use App\Data\StoreData;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = StoreData::products();

        foreach ($products as $p) {
            Product::updateOrCreate(['id' => $p['id']], [
                'cat' => $p['cat'],
                'name' => $p['name'],
                'price' => $p['price'],
                'was' => $p['was'] ?? null,
                'rating' => $p['rating'],
                'reviews' => $p['reviews'],
                'tag' => $p['tag'] ?? null,
                'desc' => $p['desc'] ?? null,
                'stock' => $p['stock'],
                'colors' => $p['colors'] ?? [],
                'images' => $p['images'] ?? [],
                'active' => true,
            ]);
        }
    }
}
