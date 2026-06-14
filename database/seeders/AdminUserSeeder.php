<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'     => 'Dika',
            'email'    => 'dika@dr-resources.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);
    }
}
