<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        ServiceCategory::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $categories = [
            [
                'id' => 1,
                'name' => 'Daily Kiloan',
                'slug' => 'daily-kiloan',
                'description' => 'Layanan cuci lipat dan setrika pakaian harian dengan hitungan per kilogram, praktis, higienis, dan wangi.',
            ],
            [
                'id' => 2,
                'name' => 'Premium Satuan',
                'slug' => 'premium-satuan',
                'description' => 'Perawatan khusus per potong untuk pakaian kerja, kemeja, jas, gaun, dan bahan sensitif dengan standar wet clean premium.',
            ],
            [
                'id' => 3,
                'name' => 'Home & Bedding',
                'slug' => 'home-bedding',
                'description' => 'Pencucian perlengkapan rumah tangga seperti bed cover, sprei, selimut, gorden, dan karpet dengan mesin kapasitas besar.',
            ],
        ];

        foreach ($categories as $cat) {
            ServiceCategory::create($cat);
        }
    }
}
