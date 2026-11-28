<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServicePrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminServiceController extends Controller
{
    public function index()
    {
        $services = Service::with(['category', 'prices'])->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        $categories = ServiceCategory::all();
        return view('admin.services.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_category_id' => 'required|exists:service_categories,id',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:20',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'nullable|boolean',
            'prices.reguler.price' => 'required|numeric|min:0',
            'prices.reguler.duration' => 'required|string',
            'prices.one_day.price' => 'required|numeric|min:0',
            'prices.one_day.duration' => 'required|string',
            'prices.express.price' => 'required|numeric|min:0',
            'prices.express.duration' => 'required|string',
            'prices.kilat.price' => 'required|numeric|min:0',
            'prices.kilat.duration' => 'required|string',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $serviceData = [
                'service_category_id' => $validated['service_category_id'],
                'name' => $validated['name'],
                'description' => $validated['description'],
                'unit' => $validated['unit'],
                'is_active' => $request->has('is_active'),
            ];

            if ($request->hasFile('image')) {
                $serviceData['image'] = $request->file('image')->store('services', 'public');
            }

            $service = Service::create($serviceData);

            foreach (['reguler', 'one_day', 'express', 'kilat'] as $speed) {
                ServicePrice::create([
                    'service_id' => $service->id,
                    'speed_type' => $speed,
                    'price' => $validated['prices'][$speed]['price'],
                    'estimated_duration' => $validated['prices'][$speed]['duration'],
                ]);
            }
        });

        return redirect()->route('admin.services.index')->with('success', 'Layanan dan tarif harga baru berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        $service->load(['category', 'prices']);
        $categories = ServiceCategory::all();
        return view('admin.services.edit', compact('service', 'categories'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'service_category_id' => 'required|exists:service_categories,id',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:20',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'nullable|boolean',
            'prices.reguler.price' => 'required|numeric|min:0',
            'prices.reguler.duration' => 'required|string',
            'prices.one_day.price' => 'required|numeric|min:0',
            'prices.one_day.duration' => 'required|string',
            'prices.express.price' => 'required|numeric|min:0',
            'prices.express.duration' => 'required|string',
            'prices.kilat.price' => 'required|numeric|min:0',
            'prices.kilat.duration' => 'required|string',
        ]);

        DB::transaction(function () use ($validated, $request, $service) {
            $serviceData = [
                'service_category_id' => $validated['service_category_id'],
                'name' => $validated['name'],
                'description' => $validated['description'],
                'unit' => $validated['unit'],
                'is_active' => $request->has('is_active'),
            ];

            if ($request->hasFile('image')) {
                if ($service->image && !str_starts_with($service->image, 'http')) {
                    $oldPath = ltrim(preg_replace('#^/?storage/#', '', $service->image), '/');
                    if (Storage::disk('public')->exists($oldPath)) {
                        Storage::disk('public')->delete($oldPath);
                    }
                }
                $serviceData['image'] = $request->file('image')->store('services', 'public');
            }

            $service->update($serviceData);

            foreach (['reguler', 'one_day', 'express', 'kilat'] as $speed) {
                ServicePrice::updateOrCreate(
                    [
                        'service_id' => $service->id,
                        'speed_type' => $speed,
                    ],
                    [
                        'price' => $validated['prices'][$speed]['price'],
                        'estimated_duration' => $validated['prices'][$speed]['duration'],
                    ]
                );
            }
        });

        return redirect()->route('admin.services.index')->with('success', 'Layanan dan tarif harga berhasil diperbarui.');
    }

    public function deletePhoto(Service $service)
    {
        if ($service->image && !str_starts_with($service->image, 'http')) {
            $cleanPath = ltrim(preg_replace('#^/?storage/#', '', $service->image), '/');
            if (Storage::disk('public')->exists($cleanPath)) {
                Storage::disk('public')->delete($cleanPath);
            }
        }

        $service->update(['image' => null]);

        return redirect()->route('admin.services.edit', $service)->with('success', 'Foto layanan berhasil dihapus.');
    }

    public function destroy(Service $service)
    {
        if ($service->image && !str_starts_with($service->image, 'http')) {
            $cleanPath = ltrim(preg_replace('#^/?storage/#', '', $service->image), '/');
            if (Storage::disk('public')->exists($cleanPath)) {
                Storage::disk('public')->delete($cleanPath);
            }
        }

        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
