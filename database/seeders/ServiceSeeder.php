<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Service::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $daily = ServiceCategory::where('slug', 'daily-kiloan')->first();
        $premium = ServiceCategory::where('slug', 'premium-satuan')->first();
        $household = ServiceCategory::where('slug', 'home-bedding')->first();

        $services = [
            [
                'id' => 1,
                'service_category_id' => $daily->id,
                'name' => 'Daily Kiloan',
                'description' => 'Cuci kering lipat dan cuci kering setrika untuk pakaian harian keluarga. Menggunakan mesin terpisah satu pelanggan satu mesin, deterjen higienis, dan pelembut wangi tahan lama.',
                'unit' => 'kg',
                'image' => null,
                'is_active' => true,
            ],
            [
                'id' => 2,
                'service_category_id' => $premium->id,
                'name' => 'Premium Satuan',
                'description' => 'Perawatan wet clean individual per potong untuk kemeja, jas, blazer, gamis, gaun pesta, jaket, dan bahan khusus dengan teknologi steam uap presisi.',
                'unit' => 'pcs',
                'image' => null,
                'is_active' => true,
            ],
            [
                'id' => 3,
                'service_category_id' => $household->id,
                'name' => 'Home & Bedding',
                'description' => 'Pencucian perlengkapan rumah tangga seperti bed cover (semua ukuran), sprei set, selimut tebal, gorden, dan karpet dengan mesin kapasitas besar serta pengeringan higienis bebas tungau.',
                'unit' => 'pcs',
                'image' => null,
                'is_active' => true,
            ],
        ];

        foreach ($services as $srv) {
            Service::create($srv);
        }
    }
}
