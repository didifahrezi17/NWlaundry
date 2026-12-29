<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPromoController extends Controller
{
    public function index()
    {
        $promos = Promo::orderBy('order_num', 'asc')->get();
        return view('admin.promos.index', compact('promos'));
    }

    public function create()
    {
        return view('admin.promos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'badge' => 'nullable|string|max:50',
            'highlight_text' => 'required|string|max:200',
            'description' => 'nullable|string',
            'terms' => 'nullable|string',
            'order_num' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order_num'] = $validated['order_num'] ?? 0;
        $validated['admin_id'] = auth('admin')->id();

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('promos', 'public');
        }

        Promo::create($validated);

        return redirect()->route('admin.promos.index')->with('success', 'Promo baru berhasil ditambahkan.');
    }

    public function edit(Promo $promo)
    {
        return view('admin.promos.edit', compact('promo'));
    }

    public function update(Request $request, Promo $promo)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'badge' => 'nullable|string|max:50',
            'highlight_text' => 'required|string|max:200',
            'description' => 'nullable|string',
            'terms' => 'nullable|string',
            'order_num' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order_num'] = $validated['order_num'] ?? 0;
        $validated['admin_id'] = auth('admin')->id();

        if ($request->hasFile('image')) {
            if ($promo->image && !str_starts_with($promo->image, 'http') && Storage::disk('public')->exists($promo->image)) {
                Storage::disk('public')->delete($promo->image);
            }
            $validated['image'] = $request->file('image')->store('promos', 'public');
        }

        $promo->update($validated);

        return redirect()->route('admin.promos.index')->with('success', 'Data promo berhasil diperbarui.');
    }

    public function destroy(Promo $promo)
    {
        if ($promo->image && !str_starts_with($promo->image, 'http') && Storage::disk('public')->exists($promo->image)) {
            Storage::disk('public')->delete($promo->image);
        }

        $promo->delete();

        return redirect()->route('admin.promos.index')->with('success', 'Promo berhasil dihapus.');
    }
}
