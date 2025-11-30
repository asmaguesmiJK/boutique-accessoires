<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Sacs', 'description' => 'Collection de sacs élégants'],
            ['name' => 'Sacs couffins', 'description' => 'Sacs couffins traditionnels'],
            ['name' => 'Bijoux', 'description' => 'Bijoux raffinés'],
            ['name' => 'Boîte à bijoux', 'description' => 'Boîtes à bijoux de luxe'],
            ['name' => 'Chaussures', 'description' => 'Chaussures tendance'],
            ['name' => 'Montres', 'description' => 'Montres élégantes'],
            ['name' => 'Makeup tools', 'description' => 'Outils de maquillage'],
            ['name' => 'Portefeuille', 'description' => 'Portefeuilles chic'],
            ['name' => 'Promos', 'description' => 'Produits en promotion'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                ]
            );
        }
    }
}