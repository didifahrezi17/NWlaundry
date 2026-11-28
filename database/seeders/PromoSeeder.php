<?php

namespace Database\Seeders;

use App\Models\Promo;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    public function run(): void
    {
        $promos = [
            [
                'title' => 'Promo Bed Cover Hemat',
                'badge' => 'Promo Bed Cover',
                'highlight_text' => 'Cuci 2 Bed Cover GRATIS 1 Bed Cover',
                'description' => 'Pencucian perlengkapan tidur higienis bebas tungau debu dengan mesin kapasitas industri dan deterjen ramah serat.',
                'terms' => 'Berlaku di seluruh cabang outlet NW Express Laundry Pekanbaru. Syarat dan ketentuan berlaku.',
                'image' => 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80',
                'is_active' => true,
                'order_num' => 1,
            ],
            [
                'title' => 'Promo Cuci Komplit Kiloan',
                'badge' => 'Promo Cuci Komplit',
                'highlight_text' => 'Cuci Komplit 10 KG GRATIS 1 KG',
                'description' => 'Cuci, kering, dan setrika rapi wangi tahan lama untuk kebutuhan harian keluarga dengan sistem 1 customer 1 mesin.',
                'terms' => 'Keterangan: Promo cuci komplit berlaku khusus untuk pelanggan non-member. Syarat dan ketentuan berlaku.',
                'image' => 'https://images.unsplash.com/photo-1545173168-9f1947eebb7f?auto=format&fit=crop&w=800&q=80',
                'is_active' => true,
                'order_num' => 2,
            ],
        ];

        Promo::truncate();
        foreach ($promos as $promo) {
            Promo::create($promo);
        }
    }
}
