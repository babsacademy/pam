<?php

namespace Database\Seeders;

use App\Models\DeliveryZone;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DeliveryZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $zones = [
            [
                'name' => 'Centre-ville',
                'city' => 'Nouakchott',
                'area' => 'Centre',
                'delivery_fee' => 1000,
                'estimated_time' => '30-45 min',
                'notes' => 'Livraison express pour le centre-ville.',
            ],
            [
                'name' => 'Tevragh Zeina',
                'city' => 'Nouakchott',
                'area' => 'Tevragh Zeina',
                'delivery_fee' => 1500,
                'estimated_time' => '45-60 min',
                'notes' => null,
            ],
            [
                'name' => 'Dar Naim',
                'city' => 'Nouakchott',
                'area' => 'Dar Naim',
                'delivery_fee' => 2000,
                'estimated_time' => '60-75 min',
                'notes' => 'Zone éloignée, prévoir un délai supplémentaire selon le trafic.',
            ],
            [
                'name' => 'Sebkha',
                'city' => 'Nouakchott',
                'area' => 'Sebkha',
                'delivery_fee' => 1800,
                'estimated_time' => '60-90 min',
                'notes' => null,
            ],
            [
                'name' => 'Livraison nationale',
                'city' => 'Mauritanie',
                'area' => 'Autres villes',
                'delivery_fee' => 3500,
                'estimated_time' => '24-48h',
                'notes' => 'Livraison sur devis pour les grandes quantités.',
            ],
        ];

        foreach ($zones as $index => $zone) {
            DeliveryZone::updateOrCreate(
                ['slug' => Str::slug($zone['name'])],
                [
                    'name' => $zone['name'],
                    'city' => $zone['city'],
                    'area' => $zone['area'],
                    'delivery_fee' => $zone['delivery_fee'],
                    'estimated_time' => $zone['estimated_time'],
                    'notes' => $zone['notes'],
                    'is_active' => true,
                    'display_order' => $index + 1,
                ]
            );
        }
    }
}
