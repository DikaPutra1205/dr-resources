<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\GameAccount;
use App\Models\ResourceStock;
use App\Models\Kingdom;
use Illuminate\Support\Facades\Hash;

class TestUserSeeder extends Seeder
{
    public function run(): void
    {
        // Buat 2 kingdom dulu untuk testing
        $k1 = Kingdom::updateOrCreate(
            ['name' => 'Kingdom 1234'],
            ['color_hex' => '#2BB673', 'description' => 'Server utama untuk testing']
        );

        $k2 = Kingdom::updateOrCreate(
            ['name' => 'Kingdom 5678'],
            ['color_hex' => '#D9745A', 'description' => 'Server kedua untuk testing']
        );

        // Data 5 test users
        $users = [
            [
                'name'     => 'Budi Santoso',
                'email'    => 'budi@test.com',
                'kingdom'  => $k1->id,
                'accounts' => [
                    [
                        'name'                => 'Budi-Main',
                        'type'                => 'main',
                        'trading_post_level'  => 25,
                        'storehouse_level'    => 25,
                        'stock'               => ['food' => 50_000_000, 'wood' => 45_000_000, 'stone' => 30_000_000, 'gold' => 20_000_000],
                    ],
                    [
                        'name'                => 'Budi-Farm1',
                        'type'                => 'farm',
                        'trading_post_level'  => 20,
                        'storehouse_level'    => 20,
                        'stock'               => ['food' => 80_000_000, 'wood' => 60_000_000, 'stone' => 40_000_000, 'gold' => 10_000_000],
                    ],
                ],
            ],
            [
                'name'     => 'Siti Rahayu',
                'email'    => 'siti@test.com',
                'kingdom'  => $k1->id,
                'accounts' => [
                    [
                        'name'                => 'Siti-Main',
                        'type'                => 'main',
                        'trading_post_level'  => 25,
                        'storehouse_level'    => 25,
                        'stock'               => ['food' => 35_000_000, 'wood' => 25_000_000, 'stone' => 20_000_000, 'gold' => 15_000_000],
                    ],
                    [
                        'name'                => 'Siti-Farm1',
                        'type'                => 'farm',
                        'trading_post_level'  => 15,
                        'storehouse_level'    => 15,
                        'stock'               => ['food' => 50_000_000, 'wood' => 40_000_000, 'stone' => 25_000_000, 'gold' => 5_000_000],
                    ],
                ],
            ],
            [
                'name'     => 'Ahmad Fauzi',
                'email'    => 'ahmad@test.com',
                'kingdom'  => $k1->id,
                'accounts' => [
                    [
                        'name'                => 'Ahmad-Main',
                        'type'                => 'main',
                        'trading_post_level'  => 25,
                        'storehouse_level'    => 25,
                        'stock'               => ['food' => 100_000_000, 'wood' => 80_000_000, 'stone' => 60_000_000, 'gold' => 40_000_000],
                    ],
                    [
                        'name'                => 'Ahmad-Alt',
                        'type'                => 'farm',
                        'trading_post_level'  => 20,
                        'storehouse_level'    => 20,
                        'stock'               => ['food' => 20_000_000, 'wood' => 15_000_000, 'stone' => 10_000_000, 'gold' => 8_000_000],
                    ],
                ],
            ],
            [
                'name'     => 'Dewi Lestari',
                'email'    => 'dewi@test.com',
                'kingdom'  => $k2->id,
                'accounts' => [
                    [
                        'name'                => 'Dewi-Main',
                        'type'                => 'main',
                        'trading_post_level'  => 25,
                        'storehouse_level'    => 25,
                        'stock'               => ['food' => 60_000_000, 'wood' => 55_000_000, 'stone' => 45_000_000, 'gold' => 25_000_000],
                    ],
                    [
                        'name'                => 'Dewi-Farm1',
                        'type'                => 'farm',
                        'trading_post_level'  => 20,
                        'storehouse_level'    => 20,
                        'stock'               => ['food' => 90_000_000, 'wood' => 70_000_000, 'stone' => 50_000_000, 'gold' => 15_000_000],
                    ],
                ],
            ],
            [
                'name'     => 'Roni Prasetyo',
                'email'    => 'roni@test.com',
                'kingdom'  => $k2->id,
                'accounts' => [
                    [
                        'name'                => 'Roni-Main',
                        'type'                => 'main',
                        'trading_post_level'  => 25,
                        'storehouse_level'    => 25,
                        'stock'               => ['food' => 25_000_000, 'wood' => 20_000_000, 'stone' => 18_000_000, 'gold' => 12_000_000],
                    ],
                    [
                        'name'                => 'Roni-Farm2',
                        'type'                => 'farm',
                        'trading_post_level'  => 15,
                        'storehouse_level'    => 15,
                        'stock'               => ['food' => 40_000_000, 'wood' => 30_000_000, 'stone' => 20_000_000, 'gold' => 5_000_000],
                    ],
                ],
            ],
        ];

        foreach ($users as $userData) {
            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name'     => $userData['name'],
                    'password' => Hash::make('password'),
                    'role'     => 'user',
                ]
            );

            foreach ($userData['accounts'] as $accData) {
                $kingdomCode = $userData['kingdom'] == $k1->id ? '1234' : '5678';
                $account = GameAccount::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'name'    => $accData['name'],
                    ],
                    [
                        'kingdom_id'         => $userData['kingdom'],
                        'kingdom'            => $kingdomCode,
                        'type'               => $accData['type'],
                        'trading_post_level' => $accData['trading_post_level'],
                        'storehouse_level'   => $accData['storehouse_level'],
                        'notes'              => 'Dibuat oleh TestUserSeeder',
                    ]
                );

                ResourceStock::updateOrCreate(
                    ['game_account_id' => $account->id],
                    [
                        'food'  => $accData['stock']['food'],
                        'wood'  => $accData['stock']['wood'],
                        'stone' => $accData['stock']['stone'],
                        'gold'  => $accData['stock']['gold'],
                    ]
                );
            }
        }

        $this->command->info('✅ TestUserSeeder selesai:');
        $this->command->info('   • 2 kingdoms: Kingdom 1234 & Kingdom 5678');
        $this->command->info('   • 5 users (email: budi/siti/ahmad/dewi/roni @test.com, password: password)');
        $this->command->info('   • 10 game accounts dengan resource stocks');
    }
}
