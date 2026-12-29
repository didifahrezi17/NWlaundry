<?php

namespace App\Http\Controllers;

use App\Models\BusinessProfile;
use App\Models\Outlet;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $profile = BusinessProfile::first();
        $categories = ServiceCategory::with(['services' => function ($q) {
            $q->active()->with('prices');
        }])->get();

        $selectedCategory = $request->query('kategori');
        $speedType = $request->query('kecepatan', 'reguler');

        $query = Service::active()->with(['category', 'prices']);
        if ($selectedCategory) {
            $query->whereHas('category', function ($q) use ($selectedCategory) {
                $q->where('slug', $selectedCategory);
            });
        }
        $services = $query->get();
        $outlets = Outlet::active()->get();

        return view('public.services', compact('profile', 'categories', 'services', 'outlets', 'selectedCategory', 'speedType'));
    }
}
