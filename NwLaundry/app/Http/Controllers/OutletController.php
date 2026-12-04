<?php

namespace App\Http\Controllers;

use App\Models\BusinessProfile;
use App\Models\Outlet;
use Illuminate\Http\Request;

class OutletController extends Controller
{
    public function index()
    {
        $profile = BusinessProfile::first();
        $outlets = Outlet::active()->get();

        return view('public.outlets', compact('profile', 'outlets'));
    }
}
