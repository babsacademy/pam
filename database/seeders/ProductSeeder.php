<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productsByCategory = [
            'Poissons' => [
                ['name' => 'Sedeu', 'price' => 4500],
                ['name' => 'Yakh', 'price' => 5500],
                ['name' => 'Kasaw', 'price' => 4500],
                ['name' => 'Kothie', 'price' => 8000],
                ['name' => 'Thiof', 'price' => 5500],
                ['name' => 'Ngaté', 'price' => 3500],
                ['name' => 'Diané', 'price' => 5000],
                ['name' => 'Saliou Gueye', 'price' => 2500],
                ['name' => 'Rouget', 'price' => 2500],
                ['name' => 'Doy', 'price' => 4500],
                ['name' => 'Was', 'price' => 3500],
                ['name' => 'Todjé', 'price' => 4500],
                ['name' => 'Dorade', 'price' => 3700],
                ['name' => 'Sompote', 'price' => 3700],
                ['name' => 'Sompate', 'price' => 3500],
                ['name' => 'Thiof braisé', 'price' => 5500],
                ['name' => 'Capitaine', 'price' => 3000],
                ['name' => 'Badeche', 'price' => 4000],
            ],
            'Fruits de mer' => [
                ['name' => 'Gambas n1', 'price' => 10000],
                ['name' => 'Gambas n2', 'price' => 8000],
                ['name' => 'Gambas n3', 'price' => 6000],
                ['name' => 'Crevette', 'price' => 5000],
                ['name' => 'Crevette décortiquée', 'price' => 8000],
                ['name' => 'Gambas décortiquée', 'price' => 10000],
                ['name' => 'Moule', 'price' => 5000],
                ['name' => 'Crabe', 'price' => 5000],
                ['name' => 'Langouste', 'price' => 13000],
                ['name' => 'Seiche', 'price' => 6000],
                ['name' => 'Queue de langouste', 'price' => 18000],
                ['name' => 'Pince de crabe', 'price' => 5000],
                ['name' => 'Cameron', 'price' => 15000],
            ],
        ];

        $defaultShortDescriptions = [
            'Poissons' => 'Poisson frais issu de la pêche du jour, tarif indicatif susceptible de varier selon la saison.',
            'Fruits de mer' => 'Sélection premium de fruits de mer, arrivages quotidiens. Tarif indicatif selon la période.',
        ];

        $defaultDescriptions = [
            'Poissons' => 'Produit préparé par Poissonnerie Al Maktoum. Nettoyage et découpe disponibles sur demande. Tarif indicatif susceptible de varier selon l’approvisionnement.',
            'Fruits de mer' => 'Produit sélectionné et préparé par Poissonnerie Al Maktoum. Nettoyage et préparation possibles à la commande. Tarif indicatif selon la période.',
        ];

        $freshToday = [
            'Sedeu', 'Yakh', 'Kasaw', 'Kothie', 'Thiof', 'Dorade',
            'Gambas n1', 'Gambas n2', 'Crevette', 'Langouste',
        ];

        $categoryOrder = 1;

        foreach ($productsByCategory as $categoryName => $products) {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                [
                    'name' => $categoryName,
                    'description' => null,
                    'icon' => null,
                    'display_order' => $categoryOrder,
                ]
            );

            $categoryOrder++;
            $productOrder = 1;

            foreach ($products as $product) {
                $baseSlug = Str::slug($product['name']);
                $slug = $baseSlug;
                $counter = 1;

                while (Product::where('slug', $slug)->whereKeyNot($product['slug'] ?? null)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }

                Product::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'category_id' => $category->id,
                        'name' => $product['name'],
                        'sku' => strtoupper(Str::random(8)),
                        'image_path' => null,
                        'short_description' => $product['short_description'] ?? $defaultShortDescriptions[$categoryName],
                        'description' => $product['description'] ?? $defaultDescriptions[$categoryName],
                        'price_per_kg' => $product['price'],
                        'promo_price_per_kg' => $product['promo_price_per_kg'] ?? null,
                        'stock_kg' => $product['stock_kg'] ?? ($categoryName === 'Poissons' ? 18 : 12),
                        'is_fresh_today' => $product['is_fresh_today'] ?? in_array($product['name'], $freshToday, true),
                        'is_active' => true,
                        'display_order' => $productOrder++,
                    ]
                );
            }
        }
    }
}
