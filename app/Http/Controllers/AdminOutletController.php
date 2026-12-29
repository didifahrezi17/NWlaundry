<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminOutletController extends Controller
{
    public function index()
    {
        $outlets = Outlet::withCount('orders')->get();
        return view('admin.outlets.index', compact('outlets'));
    }

    public function create()
    {
        return view('admin.outlets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'address' => 'required|string',
            'opening_hours' => 'required|string|max:100',
            'whatsapp' => 'required|string|max:30',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'maps_url' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(4);
        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('outlets', 'public');
            $validated['image'] = $path;
        }

        Outlet::create($validated);

        return redirect()->route('admin.outlets.index')->with('success', 'Outlet baru berhasil ditambahkan.');
    }

    public function edit(Outlet $outlet)
    {
        return view('admin.outlets.edit', compact('outlet'));
    }

    public function update(Request $request, Outlet $outlet)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'address' => 'required|string',
            'opening_hours' => 'required|string|max:100',
            'whatsapp' => 'required|string|max:30',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'maps_url' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            if ($outlet->image && !str_starts_with($outlet->image, 'http') && Storage::disk('public')->exists($outlet->image)) {
                Storage::disk('public')->delete($outlet->image);
            }
            $path = $request->file('image')->store('outlets', 'public');
            $validated['image'] = $path;
        }

        $outlet->update($validated);

        return redirect()->route('admin.outlets.index')->with('success', 'Data outlet berhasil diperbarui.');
    }

    public function destroy(Outlet $outlet)
    {
        $activeOrdersCount = $outlet->orders()->whereIn('status', [
            'draft_wa',
            'Menunggu Konfirmasi',
            'Dijemput Kurir',
            'Sedang Dicuci',
            'Siap Diantar / Diambil',
        ])->count();

        if ($activeOrdersCount > 0) {
            return redirect()->route('admin.outlets.index')->with('error', "Outlet {$outlet->name} memiliki {$activeOrdersCount} pesanan aktif yang sedang berjalan dan tidak dapat dihapus.");
        }

        if ($outlet->image && !str_starts_with($outlet->image, 'http') && Storage::disk('public')->exists($outlet->image)) {
            Storage::disk('public')->delete($outlet->image);
        }

        $outlet->delete();

        return redirect()->route('admin.outlets.index')->with('success', 'Outlet berhasil dihapus.');
    }
}
