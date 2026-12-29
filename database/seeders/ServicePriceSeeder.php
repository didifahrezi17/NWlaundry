<?php

namespace Database\Seeders;

use App\Models\ServicePrice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServicePriceSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        ServicePrice::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $prices = [
            // 1. Cuci Kering Lipat (/kg)
            ['service_id' => 1, 'speed_type' => 'reguler', 'price' => 5000, 'estimated_duration' => '3 Hari'],
            ['service_id' => 1, 'speed_type' => 'one_day', 'price' => 8000, 'estimated_duration' => '24 Jam'],
            ['service_id' => 1, 'speed_type' => 'express', 'price' => 12000, 'estimated_duration' => '6 Jam'],
            ['service_id' => 1, 'speed_type' => 'kilat', 'price' => 16000, 'estimated_duration' => '3 Jam'],

            // 2. Cuci Kering Gosok (/kg)
            ['service_id' => 2, 'speed_type' => 'reguler', 'price' => 8000, 'estimated_duration' => '3 Hari'],
            ['service_id' => 2, 'speed_type' => 'one_day', 'price' => 11000, 'estimated_duration' => '24 Jam'],
            ['service_id' => 2, 'speed_type' => 'express', 'price' => 15000, 'estimated_duration' => '6 Jam'],
            ['service_id' => 2, 'speed_type' => 'kilat', 'price' => 20000, 'estimated_duration' => '3 Jam'],

            // 3. Setrika Kiloan (/kg)
            ['service_id' => 3, 'speed_type' => 'reguler', 'price' => 5000, 'estimated_duration' => '3 Hari'],
            ['service_id' => 3, 'speed_type' => 'one_day', 'price' => 8000, 'estimated_duration' => '24 Jam'],
            ['service_id' => 3, 'speed_type' => 'express', 'price' => 11000, 'estimated_duration' => '6 Jam'],
            ['service_id' => 3, 'speed_type' => 'kilat', 'price' => 15000, 'estimated_duration' => '3 Jam'],

            // 4. Kemeja / Kaos (/pcs)
            ['service_id' => 4, 'speed_type' => 'reguler', 'price' => 15000, 'estimated_duration' => '3 Hari'],
            ['service_id' => 4, 'speed_type' => 'one_day', 'price' => 22000, 'estimated_duration' => '24 Jam'],
            ['service_id' => 4, 'speed_type' => 'express', 'price' => 30000, 'estimated_duration' => '6 Jam'],
            ['service_id' => 4, 'speed_type' => 'kilat', 'price' => 40000, 'estimated_duration' => '3 Jam'],

            // 5. Jas / Blazer (/pcs)
            ['service_id' => 5, 'speed_type' => 'reguler', 'price' => 35000, 'estimated_duration' => '3 Hari'],
            ['service_id' => 5, 'speed_type' => 'one_day', 'price' => 50000, 'estimated_duration' => '24 Jam'],
            ['service_id' => 5, 'speed_type' => 'express', 'price' => 70000, 'estimated_duration' => '6 Jam'],
            ['service_id' => 5, 'speed_type' => 'kilat', 'price' => 90000, 'estimated_duration' => '3 Jam'],

            // 6. Gaun / Dress (/pcs)
            ['service_id' => 6, 'speed_type' => 'reguler', 'price' => 40000, 'estimated_duration' => '3 Hari'],
            ['service_id' => 6, 'speed_type' => 'one_day', 'price' => 60000, 'estimated_duration' => '24 Jam'],
            ['service_id' => 6, 'speed_type' => 'express', 'price' => 80000, 'estimated_duration' => '6 Jam'],
            ['service_id' => 6, 'speed_type' => 'kilat', 'price' => 100000, 'estimated_duration' => '3 Jam'],

            // 7. Jaket / Hoodie (/pcs)
            ['service_id' => 7, 'speed_type' => 'reguler', 'price' => 25000, 'estimated_duration' => '3 Hari'],
            ['service_id' => 7, 'speed_type' => 'one_day', 'price' => 35000, 'estimated_duration' => '24 Jam'],
            ['service_id' => 7, 'speed_type' => 'express', 'price' => 50000, 'estimated_duration' => '6 Jam'],
            ['service_id' => 7, 'speed_type' => 'kilat', 'price' => 65000, 'estimated_duration' => '3 Jam'],

            // 8. Bed Cover Sedang (/pcs)
            ['service_id' => 8, 'speed_type' => 'reguler', 'price' => 25000, 'estimated_duration' => '3 Hari'],
            ['service_id' => 8, 'speed_type' => 'one_day', 'price' => 35000, 'estimated_duration' => '24 Jam'],
            ['service_id' => 8, 'speed_type' => 'express', 'price' => 45000, 'estimated_duration' => '6 Jam'],
            ['service_id' => 8, 'speed_type' => 'kilat', 'price' => 60000, 'estimated_duration' => '3 Jam'],

            // 9. Bed Cover Besar (King) (/pcs)
            ['service_id' => 9, 'speed_type' => 'reguler', 'price' => 35000, 'estimated_duration' => '3 Hari'],
            ['service_id' => 9, 'speed_type' => 'one_day', 'price' => 45000, 'estimated_duration' => '24 Jam'],
            ['service_id' => 9, 'speed_type' => 'express', 'price' => 60000, 'estimated_duration' => '6 Jam'],
            ['service_id' => 9, 'speed_type' => 'kilat', 'price' => 80000, 'estimated_duration' => '3 Jam'],

            // 10. Sprei Set & Selimut Tebal (/pcs)
            ['service_id' => 10, 'speed_type' => 'reguler', 'price' => 20000, 'estimated_duration' => '3 Hari'],
            ['service_id' => 10, 'speed_type' => 'one_day', 'price' => 30000, 'estimated_duration' => '24 Jam'],
            ['service_id' => 10, 'speed_type' => 'express', 'price' => 40000, 'estimated_duration' => '6 Jam'],
            ['service_id' => 10, 'speed_type' => 'kilat', 'price' => 50000, 'estimated_duration' => '3 Jam'],

            // 11. Gorden & Karpet (/m2)
            ['service_id' => 11, 'speed_type' => 'reguler', 'price' => 15000, 'estimated_duration' => '3 Hari'],
            ['service_id' => 11, 'speed_type' => 'one_day', 'price' => 25000, 'estimated_duration' => '24 Jam'],
            ['service_id' => 11, 'speed_type' => 'express', 'price' => 35000, 'estimated_duration' => '6 Jam'],
            ['service_id' => 11, 'speed_type' => 'kilat', 'price' => 45000, 'estimated_duration' => '3 Jam'],
        ];

        foreach ($prices as $p) {
            ServicePrice::create($p);
        }
    }
}
