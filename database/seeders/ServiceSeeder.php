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
            // 1. Daily Kiloan (3 layanan)
            [
                'id' => 1,
                'service_category_id' => $daily->id,
                'name' => 'Cuci Kering Lipat',
                'description' => 'Cuci kering lipat pakaian harian keluarga dengan mesin terpisah satu pelanggan satu mesin, deterjen higienis, dan pelembut tahan lama.',
                'unit' => 'kg',
                'image' => null,
                'is_active' => true,
            ],
            [
                'id' => 2,
                'service_category_id' => $daily->id,
                'name' => 'Cuci Kering Gosok',
                'description' => 'Cuci kering dan setrika uap rapi untuk pakaian harian keluarga, siap pakai, higienis, dan wangi tahan lama.',
                'unit' => 'kg',
                'image' => null,
                'is_active' => true,
            ],
            [
                'id' => 3,
                'service_category_id' => $daily->id,
                'name' => 'Setrika Kiloan',
                'description' => 'Jasa setrika uap kiloan rapi dan wangi untuk pakaian harian yang sudah bersih dan kering.',
                'unit' => 'kg',
                'image' => null,
                'is_active' => true,
            ],

            // 2. Premium Satuan (4 layanan)
            [
                'id' => 4,
                'service_category_id' => $premium->id,
                'name' => 'Kemeja / Kaos',
                'description' => 'Perawatan wet clean individual untuk kemeja kerja dan kaos bahan khusus dengan finishing steam uap presisi.',
                'unit' => 'pcs',
                'image' => null,
                'is_active' => true,
            ],
            [
                'id' => 5,
                'service_category_id' => $premium->id,
                'name' => 'Jas / Blazer',
                'description' => 'Perawatan khusus jas dan blazer menjaga bentuk bahu, kerah, dan tekstur kain tetap prima.',
                'unit' => 'pcs',
                'image' => null,
                'is_active' => true,
            ],
            [
                'id' => 6,
                'service_category_id' => $premium->id,
                'name' => 'Gaun / Dress',
                'description' => 'Pencucian lembut untuk gaun pesta, gamis, dan dress berbahan sensitif atau berpayet.',
                'unit' => 'pcs',
                'image' => null,
                'is_active' => true,
            ],
            [
                'id' => 7,
                'service_category_id' => $premium->id,
                'name' => 'Jaket / Hoodie',
                'description' => 'Pencucian mendalam untuk jaket, hoodie, dan outerwear agar bersih higienis tanpa merusak serat.',
                'unit' => 'pcs',
                'image' => null,
                'is_active' => true,
            ],

            // 3. Home & Bedding (4 layanan)
            [
                'id' => 8,
                'service_category_id' => $household->id,
                'name' => 'Bed Cover Sedang',
                'description' => 'Pencucian higienis bed cover ukuran single hingga queen dengan mesin kapasitas besar dan pengeringan menyeluruh.',
                'unit' => 'pcs',
                'image' => null,
                'is_active' => true,
            ],
            [
                'id' => 9,
                'service_category_id' => $household->id,
                'name' => 'Bed Cover Besar (King)',
                'description' => 'Pencucian higienis bed cover ukuran king/jumbo bebas tungau, lembut, dan wangi tahan lama.',
                'unit' => 'pcs',
                'image' => null,
                'is_active' => true,
            ],
            [
                'id' => 10,
                'service_category_id' => $household->id,
                'name' => 'Sprei Set & Selimut Tebal',
                'description' => 'Pencucian sprei set dan selimut tebal dengan deterjen ramah kulit serta pengeringan higienis.',
                'unit' => 'pcs',
                'image' => null,
                'is_active' => true,
            ],
            [
                'id' => 11,
                'service_category_id' => $household->id,
                'name' => 'Gorden & Karpet',
                'description' => 'Pencucian gorden dan karpet rumah tangga dihitung per meter persegi untuk mengangkat debu dan tungau secara menyeluruh.',
                'unit' => 'm2',
                'image' => null,
                'is_active' => true,
            ],
        ];

        foreach ($services as $srv) {
            Service::create($srv);
        }
    }
}
