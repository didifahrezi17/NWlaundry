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
            $q->active()->with('prices');
        }])->get();

        $allActiveServices = Service::active()->with(['category', 'prices'])->get();

        return view('public.home', compact('profile', 'outlets', 'promos', 'categories', 'allActiveServices'));
    }
}
