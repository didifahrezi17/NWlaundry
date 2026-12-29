<?php

namespace App\Http\Controllers;

use App\Models\BusinessProfile;
use App\Models\Outlet;
use App\Models\Promo;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $profile = BusinessProfile::first() ?? new BusinessProfile([
            'brand_name' => 'NW Express Laundry',
            'hero_title' => 'BERSIH, RAPI, WANGI & CEPAT, KAMI SOLUSINYA!',
            'hero_subtitle' => 'NW Express Laundry merupakan usaha jasa laundry yang menyediakan layanan pencucian pakaian dan berbagai kebutuhan laundry dengan mengutamakan kebersihan, kerapian, keharuman, serta pelayanan yang praktis. Kami Jemput, Kami Antar.',
            'promotion_text' => 'Gratis Antar Jemput (Radius 4 km) se-Pekanbaru',
            'main_whatsapp' => '085274132311',
            'pickup_radius' => '4 km',
            'business_address' => 'Pekanbaru, Riau',
            'operating_hours' => 'Setiap hari: 08.00–21.00 WIB',
        ]);

        $outlets = Outlet::active()->get();
        $promos = Promo::active()->get();
        $categories = ServiceCategory::with(['services' => function ($q) {
            $q->active()->with('prices')->orderBy('id');
        }])->orderBy('id')->get();

        $allActiveServices = Service::active()->with(['category', 'prices'])->orderBy('id')->get();

        $activeCategories = $categories
            ->filter(fn ($cat) => $cat->services->isNotEmpty())
            ->values();

        $pricingCategories = $activeCategories
            ->map(function ($cat) {
                $speeds = ['reguler', 'one_day', 'express', 'kilat'];
                $pricesBySpeed = [];

                foreach ($speeds as $speed) {
                    $pricesBySpeed[$speed] = $cat->services->map(function ($srv) use ($speed) {
                        $priceObj = $srv->prices->firstWhere('speed_type', $speed)
                            ?? ($speed === 'kilat' ? $srv->prices->firstWhere('speed_type', 'quick') : null);

                        return [
                            'id' => (int) $srv->id,
                            'name' => $srv->name,
                            'unit' => $srv->unit,
                            'price_raw' => $priceObj ? (float) $priceObj->price : null,
                            'price' => $priceObj
                                ? 'Rp' . number_format($priceObj->price, 0, ',', '.') . '/' . $srv->unit
                                : '-',
                            'duration' => $priceObj?->estimated_duration,
                        ];
                    })->values()->all();
                }

                return [
                    'id' => (int) $cat->id,
                    'slug' => $cat->slug,
                    'name' => $cat->name,
                    'description' => $cat->description,
                    'prices' => $pricesBySpeed,
                ];
            })
            ->values();

        $kiloanRegulerPrices = $allActiveServices
            ->filter(fn ($s) => strtolower($s->unit) === 'kg')
            ->map(fn ($s) => $s->prices->firstWhere('speed_type', 'reguler')?->price)
            ->filter(fn ($p) => $p !== null && $p > 0);

        if ($kiloanRegulerPrices->isNotEmpty()) {
            $startingPriceLabel = 'Mulai Rp' . number_format($kiloanRegulerPrices->min(), 0, ',', '.') . '/kg';
        } else {
            $cheapestService = $allActiveServices
                ->map(fn ($s) => [
                    'price' => $s->prices->firstWhere('speed_type', 'reguler')?->price ?? $s->prices->min('price'),
                    'unit' => $s->unit,
                ])
                ->filter(fn ($item) => $item['price'] !== null && $item['price'] > 0)
                ->sortBy('price')
                ->first();

            $startingPriceLabel = $cheapestService
                ? 'Mulai Rp' . number_format($cheapestService['price'], 0, ',', '.') . '/' . $cheapestService['unit']
                : 'Tarif Transparan';
        }

        return view('public.home', compact(
            'profile',
            'outlets',
            'promos',
            'categories',
            'activeCategories',
            'allActiveServices',
            'pricingCategories',
            'startingPriceLabel'
        ));
    }
}
