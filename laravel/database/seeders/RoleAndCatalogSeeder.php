<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleAndCatalogSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed akun untuk setiap role beserta contoh kategori & paket.
     */
    public function run(): void
    {
        $accounts = [
            ['name' => 'Owner Myhink', 'email' => 'owner@myhink.test', 'role' => 'owner'],
            ['name' => 'Admin Myhink', 'email' => 'admin@myhink.test', 'role' => 'admin'],
            ['name' => 'Support Myhink', 'email' => 'support@myhink.test', 'role' => 'support'],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('password'),
                    'role' => $account['role'],
                ]
            );
        }

        $categories = [
            ['name' => 'Destination Tour', 'is_active' => true],
            ['name' => 'Vehicle Rental', 'is_active' => true],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['name' => $category['name']], $category);
        }

        $packages = [
            [
                'category_id' => Category::where('name', 'Destination Tour')->value('id'),
                'name' => 'Paket Bromo Sunrise 2D1N',
                'destination' => 'Malang',
                'price' => 750000,
                'duration_days' => 2,
                'quota' => 20,
                'description' => 'Wisata sunrise Gunung Bromo selama 2 hari 1 malam, termasuk transportasi dan pemandu.',
                'is_active' => true,
            ],
            [
                'category_id' => Category::where('name', 'Destination Tour')->value('id'),
                'name' => 'Paket Bali Beach Escape 3D2N',
                'destination' => 'Bali',
                'price' => 1500000,
                'duration_days' => 3,
                'quota' => 15,
                'description' => 'Liburan pantai di Bali selama 3 hari 2 malam, termasuk hotel dan tur pulau.',
                'is_active' => true,
            ],
            [
                'category_id' => Category::where('name', 'Vehicle Rental')->value('id'),
                'name' => 'Sewa Hiace Premium',
                'destination' => 'Malang',
                'price' => 900000,
                'duration_days' => 1,
                'quota' => 5,
                'description' => 'Sewa Toyota Hiace Premium harian dengan driver berpengalaman.',
                'is_active' => true,
            ],
        ];

        foreach ($packages as $package) {
            Package::updateOrCreate(['name' => $package['name']], $package);
        }
    }
}
