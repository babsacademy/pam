<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Poissons',
                'description' => 'Poissons entiers et filets frais, arrivés le jour même du quai de pêche.',
                'icon' => '🐟',
            ],
            [
                'name' => 'Crustacés',
                'description' => 'Crevettes, gambas, langoustes et crabes sélectionnés avec soin.',
                'icon' => '🦞',
            ],
            [
                'name' => 'Fruits de mer',
                'description' => 'Gambas, crevettes décortiquées, moules et spécialités marines.',
                'icon' => '🦐',
            ],
            [
                'name' => 'Mollusques',
                'description' => 'Poulpes, seiches, calamars et coquillages prêts à cuisiner.',
                'icon' => '🦑',
            ],
            [
                'name' => 'Fumés & Sublimés',
                'description' => 'Produits transformés: poissons fumés, marinades et préparations maison.',
                'icon' => '🔥',
            ],
            [
                'name' => 'Plateaux Gourmands',
                'description' => 'Plateaux prêts à déguster pour vos réceptions et événements.',
                'icon' => '🍽️',
            ],
        ];

        foreach ($categories as $index => $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'icon' => $category['icon'],
                    'display_order' => $index + 1,
                ]
            );
        }
    }
}
