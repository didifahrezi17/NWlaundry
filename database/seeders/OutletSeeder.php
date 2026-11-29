<?php

namespace Database\Seeders;

use App\Models\Outlet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OutletSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Outlet::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 6 Cabang Resmi NW Express Laundry di Pekanbaru
        // Foto outlet sementara dikosongkan (null) agar menggunakan placeholder elegan
        $outlets = [
            [
                'id' => 1,
                'name' => 'NW Express Laundry — Srikandi',
                'slug' => 'nw-express-laundry-srikandi',
                'address' => 'Jl. Srikandi No. 85, Delima, Kec. Tampan, Kota Pekanbaru, Riau',
                'opening_hours' => 'Setiap hari: 08.00–21.00 WIB',
                'whatsapp' => '0821-7489-4607',
                'latitude' => 0.4785000,
                'longitude' => 101.4012000,
                'maps_url' => null,
                'image' => null,
                'is_active' => true,
            ],
            [
                'id' => 2,
                'name' => 'NW Express Laundry — Rambutan',
                'slug' => 'nw-express-laundry-rambutan',
                'address' => 'Jl. Rambutan No. 111, Sidomulyo Timur, Kec. Marpoyan Damai, Kota Pekanbaru, Riau',
                'opening_hours' => 'Setiap hari: 08.00–21.00 WIB',
                'whatsapp' => '0813-6459-3810',
                'latitude' => 0.4792000,
                'longitude' => 101.4285000,
                'maps_url' => null,
                'image' => null,
                'is_active' => true,
            ],
            [
                'id' => 3,
                'name' => 'NW Express Laundry — Kapau Sari',
                'slug' => 'nw-express-laundry-kapau-sari',
                'address' => 'Jl. Kapau Sari No. 24A, Pematang Kapau, Kec. Tenayan Raya, Kota Pekanbaru, Riau',
                'opening_hours' => 'Setiap hari: 08.00–21.00 WIB',
                'whatsapp' => '0821-6990-9497',
                'latitude' => 0.4905000,
                'longitude' => 101.4721000,
                'maps_url' => null,
                'image' => null,
                'is_active' => true,
            ],
            [
                'id' => 4,
                'name' => 'NW Express Laundry — Tengku Bey',
                'slug' => 'nw-express-laundry-tengku-bey',
                'address' => 'Jl. Tengku Bey No. 3 (Jl. Utama), Simpang Tiga, Kec. Bukit Raya, Kota Pekanbaru, Riau',
                'opening_hours' => 'Setiap hari: 08.00–21.00 WIB',
                'whatsapp' => '0813-7853-3077',
                'latitude' => 0.4578000,
                'longitude' => 101.4468000,
                'maps_url' => null,
                'image' => null,
                'is_active' => true,
            ],
            [
                'id' => 5,
                'name' => 'NW Express Laundry — Melati Sukajadi',
                'slug' => 'nw-express-laundry-melati-sukajadi',
                'address' => 'Jl. Melati No. 64A, Sukajadi, Kota Pekanbaru, Riau',
                'opening_hours' => 'Setiap hari: 08.00–21.00 WIB',
                'whatsapp' => '0813-7247-7783',
                'latitude' => 0.5218000,
                'longitude' => 101.4395000,
                'maps_url' => null,
                'image' => null,
                'is_active' => true,
            ],
            [
                'id' => 6,
                'name' => 'NW Express Laundry — Melati Indah',
                'slug' => 'nw-express-laundry-melati-indah',
                'address' => 'Jl. Melati Indah No. 5B, Delima, Kec. Tampan, Kota Pekanbaru, Riau',
                'opening_hours' => 'Setiap hari: 08.00–21.00 WIB',
                'whatsapp' => '0813-7494-3983',
                'latitude' => 0.4862000,
                'longitude' => 101.3968000,
                'maps_url' => null,
                'image' => null,
                'is_active' => true,
            ],
        ];

        foreach ($outlets as $data) {
            Outlet::create($data);
        }
    }
}
