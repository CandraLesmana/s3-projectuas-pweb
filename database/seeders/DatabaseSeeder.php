<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);

        collect([
            ['name' => 'Kopi Susu Gula Aren', 'description' => 'Es kopi susu dengan gula aren asli.', 'price' => 18000],
            ['name' => 'Roti Bakar Coklat', 'description' => 'Roti bakar tebal dengan selai coklat.', 'price' => 15000],
            ['name' => 'Nasi Goreng Spesial', 'description' => 'Nasi goreng telur, ayam, dan kerupuk.', 'price' => 25000],
            ['name' => 'Mie Ayam Bakso', 'description' => 'Mie ayam lengkap dengan bakso sapi.', 'price' => 22000],
            ['name' => 'Teh Tarik', 'description' => 'Teh susu khas Malaysia, panas atau dingin.', 'price' => 12000],
            ['name' => 'Pisang Goreng Keju', 'description' => 'Pisang goreng renyah dengan parutan keju.', 'price' => 14000],
        ])->each(fn (array $product) => Product::query()->create($product));
    }
}
