<?php

namespace Database\Seeders;

use App\Models\BusinessProfile;
use Illuminate\Database\Seeder;

class BusinessProfileSeeder extends Seeder
{
    public function run(): void
    {
        BusinessProfile::updateOrCreate(
            ['id' => 1],
            [
                'brand_name' => 'NW Express Laundry',
                'logo' => null,
                'hero_title' => 'BERSIH, RAPI, WANGI & CEPAT, KAMI SOLUSINYA!',
                'hero_subtitle' => 'NW Express Laundry merupakan usaha jasa laundry yang menyediakan layanan pencucian pakaian dan berbagai kebutuhan laundry dengan mengutamakan kebersihan, kerapian, keharuman, serta pelayanan yang praktis. Kami Jemput, Kami Antar.',
                'promotion_text' => 'Gratis Antar Jemput (Radius 4 km)',
                'main_whatsapp' => '085274132311',
                'pickup_radius' => '4 km',
                'business_address' => 'Kota Pekanbaru, Riau',
                'operating_hours' => 'Setiap hari: 08.00–21.00 WIB',
            ]
        );
    }
}
