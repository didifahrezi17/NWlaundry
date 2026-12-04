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
            // 1. Daily Kiloan (per kg)
            ['service_id' => 1, 'speed_type' => 'reguler', 'price' => 5000, 'estimated_duration' => '3 Hari'],
            ['service_id' => 1, 'speed_type' => 'one_day', 'price' => 8000, 'estimated_duration' => '24 Jam'],
            ['service_id' => 1, 'speed_type' => 'express', 'price' => 12000, 'estimated_duration' => '6 Jam'],
            ['service_id' => 1, 'speed_type' => 'kilat', 'price' => 16000, 'estimated_duration' => '3 Jam'],

            // 2. Premium Satuan (per pcs)
            ['service_id' => 2, 'speed_type' => 'reguler', 'price' => 15000, 'estimated_duration' => '3 Hari'],
            ['service_id' => 2, 'speed_type' => 'one_day', 'price' => 22000, 'estimated_duration' => '24 Jam'],
            ['service_id' => 2, 'speed_type' => 'express', 'price' => 30000, 'estimated_duration' => '6 Jam'],
            ['service_id' => 2, 'speed_type' => 'kilat', 'price' => 40000, 'estimated_duration' => '3 Jam'],

            // 3. Home & Bedding (per pcs)
            ['service_id' => 3, 'speed_type' => 'reguler', 'price' => 25000, 'estimated_duration' => '3 Hari'],
            ['service_id' => 3, 'speed_type' => 'one_day', 'price' => 35000, 'estimated_duration' => '24 Jam'],
            ['service_id' => 3, 'speed_type' => 'express', 'price' => 45000, 'estimated_duration' => '6 Jam'],
            ['service_id' => 3, 'speed_type' => 'kilat', 'price' => 60000, 'estimated_duration' => '3 Jam'],
        ];

        foreach ($prices as $p) {
            ServicePrice::create($p);
        }
    }
}
