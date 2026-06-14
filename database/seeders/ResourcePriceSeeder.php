<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResourcePriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $prices = [
            'food'  => 2500.00,
            'wood'  => 2500.00,
            'stone' => 4000.00,
            'gold'  => 8000.00,
        ];

        foreach ($prices as $resource => $price) {
            DB::table('resource_prices')->updateOrInsert(
                [
                    'resource' => $resource,
                    'kingdom_id' => null, // Global fallback
                ],
                ['price_per_million' => $price]
            );
        }
    }
}
