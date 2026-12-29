<?php

namespace App\Http\Controllers;

use App\Models\BusinessProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProfileController extends Controller
{
    public function edit()
    {
        $profile = BusinessProfile::firstOrCreate(
            ['id' => 1],
            [
                'brand_name' => 'NWlaundry',
                'hero_title' => 'Cucian Bersih, Wangi, dan Rapi dari 5 Outlet Kami',
                'hero_subtitle' => 'Percayakan perawatan pakaian dan kebutuhan laundry Anda kepada NWlaundry. Layanan profesional, proses praktis, dan tersedia di lima lokasi outlet.',
                'promotion_text' => 'Gratis Antar Jemput (Radius 3 km)',
                'main_whatsapp' => '081234567890',
                'pickup_radius' => '3 km',
                'business_address' => 'Jl. Ir. H. Juanda No. 102, Dago, Bandung',
                'operating_hours' => 'Setiap Hari: 07:00 - 21:00 WIB',
            ]
        );

        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'brand_name' => 'required|string|max:100',
            'hero_title' => 'required|string|max:255',
            'hero_subtitle' => 'required|string',
            'promotion_text' => 'nullable|string|max:255',
            'main_whatsapp' => 'required|string|max:30',
            'pickup_radius' => 'required|string|max:50',
            'business_address' => 'required|string',
            'operating_hours' => 'required|string|max:100',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
        ]);

        $profile = BusinessProfile::find(1);

        if ($request->hasFile('logo')) {
            if ($profile && $profile->logo && !str_starts_with($profile->logo, 'http') && Storage::disk('public')->exists($profile->logo)) {
                Storage::disk('public')->delete($profile->logo);
            }
            $validated['logo'] = $request->file('logo')->store('branding', 'public');
        }

        $validated['admin_id'] = auth('admin')->id();

        BusinessProfile::updateOrCreate(['id' => 1], $validated);

        return redirect()->route('admin.profile.edit')->with('success', 'Profil usaha NWlaundry berhasil diperbarui.');
    }
}
