<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductsTableSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Collier en or',
                'slug' => 'collier-en-or',
                'description' => 'Un magnifique collier en or 18 carats.',
                'price' => 99.99,
                'stock' => 10,
                'category_id' => 1, // Bijoux
                'image' => null,
            ],
            [
                'name' => 'Boucles d\'oreilles argent',
                'slug' => 'boucles-oreilles-argent',
                'description' => 'Boucles d\'oreilles en argent avec pierres précieuses.',
                'price' => 49.99,
                'stock' => 15,
                'category_id' => 1,
                'image' => null,
            ],
            [
                'name' => 'Sac à main cuir',
                'slug' => 'sac-a-main-cuir',
                'description' => 'Sac à main en cuir véritable, design élégant.',
                'price' => 129.99,
                'stock' => 5,
                'category_id' => 2, // Sacs
                'image' => null,
            ],
            [
                'name' => 'Barrette en nacre',
                'slug' => 'barrette-en-nacre',
                'description' => 'Barrette en nacre pour cheveux longs.',
                'price' => 19.99,
                'stock' => 20,
                'category_id' => 3, // Accessoires Cheveux
                'image' => null,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}