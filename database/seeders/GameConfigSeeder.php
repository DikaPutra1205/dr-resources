<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GameConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function up(): void
    {
        // Handled in run() below
    }

    public function run(): void
    {
        // 1. Trading Post Config (Exact Values from RoK Wiki)
        $trading_post_data = [
            1  => ['tax' => 0.35, 'capacity' => 10000],
            2  => ['tax' => 0.34, 'capacity' => 30000],
            3  => ['tax' => 0.33, 'capacity' => 60000],
            4  => ['tax' => 0.32, 'capacity' => 100000],
            5  => ['tax' => 0.31, 'capacity' => 160000],
            6  => ['tax' => 0.30, 'capacity' => 240000],
            7  => ['tax' => 0.29, 'capacity' => 320000],
            8  => ['tax' => 0.28, 'capacity' => 400000],
            9  => ['tax' => 0.27, 'capacity' => 500000],
            10 => ['tax' => 0.26, 'capacity' => 600000],
            11 => ['tax' => 0.25, 'capacity' => 800000],
            12 => ['tax' => 0.24, 'capacity' => 1000000],
            13 => ['tax' => 0.23, 'capacity' => 1200000],
            14 => ['tax' => 0.22, 'capacity' => 1400000],
            15 => ['tax' => 0.21, 'capacity' => 1600000],
            16 => ['tax' => 0.20, 'capacity' => 1800000],
            17 => ['tax' => 0.19, 'capacity' => 2000000],
            18 => ['tax' => 0.18, 'capacity' => 2200000],
            19 => ['tax' => 0.17, 'capacity' => 2400000],
            20 => ['tax' => 0.16, 'capacity' => 2600000],
            21 => ['tax' => 0.15, 'capacity' => 2800000],
            22 => ['tax' => 0.14, 'capacity' => 3000000],
            23 => ['tax' => 0.12, 'capacity' => 3500000],
            24 => ['tax' => 0.10, 'capacity' => 4000000],
            25 => ['tax' => 0.08, 'capacity' => 10000000],
        ];

        foreach ($trading_post_data as $level => $config) {
            DB::table('trading_post_configs')->updateOrInsert(
                ['level' => $level],
                [
                    'tax_rate' => $config['tax'],
                    'capacity_per_trip' => $config['capacity']
                ]
            );
        }

        // 2. Storehouse Config (Exact Values from RoK Wiki)
        $storehouse_data = [
            1  => ['food' => 300000,   'wood' => 300000,   'stone' => 225000,   'gold' => 150000],
            2  => ['food' => 320000,   'wood' => 320000,   'stone' => 225000,   'gold' => 160000],
            3  => ['food' => 350000,   'wood' => 350000,   'stone' => 262500,   'gold' => 175000],
            4  => ['food' => 380000,   'wood' => 380000,   'stone' => 285000,   'gold' => 190000],
            5  => ['food' => 410000,   'wood' => 410000,   'stone' => 307500,   'gold' => 205000],
            6  => ['food' => 450000,   'wood' => 450000,   'stone' => 337500,   'gold' => 225000],
            7  => ['food' => 500000,   'wood' => 500000,   'stone' => 375000,   'gold' => 250000],
            8  => ['food' => 550000,   'wood' => 550000,   'stone' => 412500,   'gold' => 275000],
            9  => ['food' => 600000,   'wood' => 600000,   'stone' => 450000,   'gold' => 300000],
            10 => ['food' => 650000,   'wood' => 650000,   'stone' => 487500,   'gold' => 325000],
            11 => ['food' => 700000,   'wood' => 700000,   'stone' => 525000,   'gold' => 350000],
            12 => ['food' => 750000,   'wood' => 750000,   'stone' => 562500,   'gold' => 375000],
            13 => ['food' => 800000,   'wood' => 800000,   'stone' => 600000,   'gold' => 400000],
            14 => ['food' => 850000,   'wood' => 850000,   'stone' => 637500,   'gold' => 425000],
            15 => ['food' => 900000,   'wood' => 900000,   'stone' => 675000,   'gold' => 450000],
            16 => ['food' => 1000000,  'wood' => 1000000,  'stone' => 750000,   'gold' => 500000],
            17 => ['food' => 1100000,  'wood' => 1100000,  'stone' => 825000,   'gold' => 550000],
            18 => ['food' => 1200000,  'wood' => 1200000,  'stone' => 900000,   'gold' => 600000],
            19 => ['food' => 1300000,  'wood' => 1300000,  'stone' => 975000,   'gold' => 650000],
            20 => ['food' => 1400000,  'wood' => 1400000,  'stone' => 1050000,  'gold' => 700000],
            21 => ['food' => 1500000,  'wood' => 1500000,  'stone' => 1125000,  'gold' => 750000],
            22 => ['food' => 1600000,  'wood' => 1600000,  'stone' => 1200000,  'gold' => 800000],
            23 => ['food' => 1800000,  'wood' => 1800000,  'stone' => 1350000,  'gold' => 900000],
            24 => ['food' => 2000000,  'wood' => 2000000,  'stone' => 1500000,  'gold' => 1000000],
            25 => ['food' => 2500000,  'wood' => 2500000,  'stone' => 2500000,  'gold' => 2500000],
        ];

        foreach ($storehouse_data as $level => $data) {
            DB::table('storehouse_configs')->updateOrInsert(
                ['level' => $level],
                [
                    'food_protection'  => $data['food'],
                    'wood_protection'  => $data['wood'],
                    'stone_protection' => $data['stone'],
                    'gold_protection'  => $data['gold']
                ]
            );
        }
    }
}
