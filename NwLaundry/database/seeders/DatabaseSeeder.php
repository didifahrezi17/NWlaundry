<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            OutletSeeder::class,
            AdminSeeder::class,
            ServiceCategorySeeder::class,
            ServiceSeeder::class,
            ServicePriceSeeder::class,
            BusinessProfileSeeder::class,
            PromoSeeder::class,
            OrderSeeder::class, // Menjaga tabel pesanan bersih (0 transaksi dummy untuk produksi)
        ]);
    }
}
