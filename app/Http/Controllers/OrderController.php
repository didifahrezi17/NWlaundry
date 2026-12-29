<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Outlet;
use App\Models\Service;
use App\Models\ServicePrice;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    private function normalizeSpeedType(?string $rawSpeed): string
    {
        $speed = strtolower($rawSpeed ?? 'reguler');

        return match (true) {
            str_contains($speed, 'quick') || str_contains($speed, 'kilat') => 'kilat',
            str_contains($speed, 'express') => 'express',
            str_contains($speed, 'one') => 'one_day',
            default => 'reguler',
        };
    }

    private function resolveService(array $item, string $serviceName, Collection $services): ?Service
    {
        // 1. Prioritas utama: service_id eksplisit
        if (!empty($item['service_id'])) {
            $byId = $services->firstWhere('id', (int) $item['service_id'])
                ?? Service::with(['category', 'prices'])->find($item['service_id']);
            if ($byId) {
                return $byId;
            }
        }

        $needle = strtolower(trim($serviceName));
        if ($needle === '') {
            return null;
        }

        // 2. Exact match pada services.name
        $exactName = $services->first(fn (Service $s) => strtolower(trim($s->name)) === $needle);
        if ($exactName) {
            return $exactName;
        }

        // 3. Partial/LIKE match pada services.name (dua arah)
        $likeName = $services->first(function (Service $s) use ($needle) {
            $name = strtolower(trim($s->name));
            return $name !== '' && (str_contains($name, $needle) || str_contains($needle, $name));
        });
        if ($likeName) {
            return $likeName;
        }

        // 4. Match pada service_categories.name atau slug
        $byCategory = $services->first(function (Service $s) use ($needle) {
            $catName = strtolower(trim($s->category?->name ?? ''));
            $catSlug = strtolower(trim($s->category?->slug ?? ''));
            return ($catName !== '' && (str_contains($catName, $needle) || str_contains($needle, $catName)))
                || ($catSlug !== '' && (str_contains($catSlug, $needle) || str_contains($needle, $catSlug)));
        });
        if ($byCategory) {
            return $byCategory;
        }

        // 5. Pemetaan kata kunci (Home & Bedding, Daily Kiloan, Premium Satuan)
        $findByGroup = function (array $targetTerms) use ($services): ?Service {
            return $services->first(function (Service $s) use ($targetTerms) {
                $haystack = strtolower($s->name . ' ' . ($s->category?->name ?? '') . ' ' . ($s->category?->slug ?? ''));
                foreach ($targetTerms as $term) {
                    if (str_contains($haystack, $term)) {
                        return true;
                    }
                }
                return false;
            });
        };

        $beddingKeywords = ['bed cover', 'bedcover', 'bedding', 'sprei', 'selimut', 'linen', 'gorden', 'karpet', 'handuk', 'bantal', 'guling', 'boneka', 'home'];
        foreach ($beddingKeywords as $kw) {
            if (str_contains($needle, $kw)) {
                return $findByGroup(['bedding', 'home', 'bed']);
            }
        }

        $kiloanKeywords = ['kiloan', 'cuci kering', 'cuci lipat', 'cuci gosok', 'cuci komplit', 'setrika', 'daily'];
        foreach ($kiloanKeywords as $kw) {
            if (str_contains($needle, $kw)) {
                return $findByGroup(['kiloan', 'daily']);
            }
        }

        $satuanKeywords = ['satuan', 'premium', 'jas', 'dress', 'gaun', 'blazer', 'kemeja', 'gamis', 'jaket', 'sepatu', 'tas', 'koper', 'stroller', 'car seat'];
        foreach ($satuanKeywords as $kw) {
            if (str_contains($needle, $kw)) {
                return $findByGroup(['satuan', 'premium']);
            }
        }

        // Fallback berdasarkan unit item jika tidak ada kecocokan nama
        $unit = strtolower(trim($item['unit'] ?? ''));
        if (in_array($unit, ['kg', 'kantong'], true)) {
            return $findByGroup(['kiloan', 'daily']);
        }
        if ($unit === 'pcs') {
            return $findByGroup(['satuan', 'premium']);
        }

        return null;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'outlet_id' => [
                'required',
                Rule::exists('outlets', 'id')->where('is_active', true),
            ],
            'customer_name' => 'required|string|max:150',
            'customer_whatsapp' => ['required', 'string', 'regex:/^[0-9+\s\-]{9,20}$/'],
            'pickup_address' => 'required|string|max:1000',
            'pickup_date' => 'nullable|date',
            'pickup_time' => 'required|string|max:30',
            'speed_type' => 'nullable|string|max:50',
            'completion_action' => 'required|string|max:50',
            'notes' => 'nullable|string|max:1000',
            'other_items' => 'nullable|string|max:500',
            'items' => 'nullable|required_without:other_items|array',
            'items.*.service_id' => 'required|integer|exists:services,id',
            'items.*.name' => 'nullable|string|max:255',
            'items.*.service_name' => 'nullable|string|max:255',
            'items.*.qty' => 'required_without:items.*.quantity|nullable|numeric|min:0.1',
            'items.*.quantity' => 'required_without:items.*.qty|nullable|numeric|min:0.1',
            'items.*.unit' => 'nullable|string|max:50',
            'items.*.speed' => 'nullable|string|max:100',
            'items.*.process' => 'nullable|string|max:100',
        ], [
            'outlet_id.required' => 'Pilih outlet terdekat untuk penjemputan cucian Anda.',
            'outlet_id.exists' => 'Outlet yang dipilih sedang tidak aktif atau tidak tersedia.',
            'customer_name.required' => 'Nama lengkap wajib diisi.',
            'customer_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'customer_whatsapp.regex' => 'Format nomor WhatsApp tidak valid.',
            'pickup_address.required' => 'Alamat penjemputan wajib diisi lengkap.',
            'pickup_time.required' => 'Waktu penjemputan wajib diisi.',
            'completion_action.required' => 'Pilihan penyelesaian cucian wajib dipilih.',
            'items.required_without' => 'Tambahkan minimal 1 layanan atau isi kolom item lain.',
            'items.array' => 'Format daftar layanan tidak valid.',
            'items.*.service_id.required' => 'Setiap item layanan harus memilih layanan yang valid.',
            'items.*.service_id.exists' => 'Layanan yang dipilih tidak ditemukan di database.',
            'items.*.qty.required_without' => 'Jumlah layanan wajib diisi.',
            'items.*.qty.numeric' => 'Jumlah layanan harus berupa angka.',
            'items.*.qty.min' => 'Jumlah layanan minimal 0,1.',
            'items.*.quantity.required_without' => 'Jumlah layanan wajib diisi.',
            'items.*.quantity.numeric' => 'Jumlah layanan harus berupa angka.',
            'items.*.quantity.min' => 'Jumlah layanan minimal 0,1.',
        ]);

        try {
            $order = DB::transaction(function () use ($validated, $request) {
                $outlet = Outlet::active()->findOrFail($validated['outlet_id']);

                // Normalize main order speed type
                $speedType = $this->normalizeSpeedType($validated['speed_type'] ?? 'reguler');

                $orderCode = Order::generateOrderCode();
                $totalPrice = 0;
                $orderItemsData = [];

                // Handle items
                $rawItems = $validated['items'] ?? [];
                if (empty($rawItems)) {
                    // Fallback item if user only filled item lain
                    $fallbackName = !empty($validated['other_items']) ? $validated['other_items'] : 'Layanan Laundry Kiloan';
                    $orderItemsData[] = [
                        'service_id' => null,
                        'service_name_snapshot' => $fallbackName,
                        'quantity' => 1,
                        'unit' => 'kantong',
                        'unit_price' => 0,
                        'subtotal' => 0,
                    ];
                } else {
                    $availableServices = Service::with(['category', 'prices'])->active()->orderBy('id')->get();
                    if ($availableServices->isEmpty()) {
                        $availableServices = Service::with(['category', 'prices'])->orderBy('id')->get();
                    }

                    foreach ($rawItems as $item) {
                        $serviceName = $item['name'] ?? $item['service_name'] ?? 'Layanan Laundry';
                        $quantity = isset($item['qty']) ? (float)$item['qty'] : (isset($item['quantity']) ? (float)$item['quantity'] : 1);
                        $unit = $item['unit'] ?? 'kantong';
                        $speedLabel = $item['speed'] ?? 'Reguler (3 Hari)';
                        $process = $item['process'] ?? 'Gabung';

                        // Try finding matching service (prioritize service_id, then accurate fallbacks)
                        $service = $this->resolveService($item, $serviceName, $availableServices);

                        if (empty($item['unit']) && $service?->unit) {
                            $unit = $service->unit;
                        }

                        $qtyDisplay = rtrim(rtrim(number_format($quantity, 2, '.', ''), '0'), '.');
                        $qtyLabel = strtolower($unit) === 'kg'
                            ? "Belum ditimbang (est. {$qtyDisplay} {$unit})"
                            : "{$qtyDisplay} {$unit}";
                        $fullItemTitle = "{$serviceName} · {$speedLabel} · {$qtyLabel} · {$process}";

                        $itemSpeedType = $this->normalizeSpeedType($item['speed'] ?? $validated['speed_type'] ?? 'reguler');

                        $unitPrice = 0;
                        if ($service) {
                            $priceObj = $service->prices->firstWhere('speed_type', $itemSpeedType)
                                ?? $service->prices->firstWhere('speed_type', 'reguler')
                                ?? $service->prices->first();
                            $unitPrice = $priceObj ? (float)$priceObj->price : 0;
                        }

                        $subtotal = $unitPrice * $quantity;
                        $totalPrice += $subtotal;

                        $orderItemsData[] = [
                            'service_id' => $service?->id,
                            'service_name_snapshot' => $fullItemTitle,
                            'quantity' => $quantity,
                            'unit' => $unit,
                            'unit_price' => $unitPrice,
                            'subtotal' => $subtotal,
                        ];
                    }
                }

                // Combine notes if item lain was provided
                $finalNotes = $validated['notes'] ?? '';
                if (!empty($validated['other_items'])) {
                    $finalNotes = "Item Lain: " . $validated['other_items'] . ($finalNotes ? " | " . $finalNotes : "");
                }

                $pickupDate = !empty($validated['pickup_date'])
                    ? $validated['pickup_date']
                    : Carbon::today()->toDateString();

                $newOrder = Order::create([
                    'order_code' => $orderCode,
                    'outlet_id' => $outlet->id,
                    'outlet_name_snapshot' => $outlet->name,
                    'customer_name' => $validated['customer_name'],
                    'customer_whatsapp' => $validated['customer_whatsapp'],
                    'pickup_address' => $validated['pickup_address'],
                    'pickup_date' => $pickupDate,
                    'pickup_time' => $validated['pickup_time'],
                    'completion_action' => $validated['completion_action'],
                    'speed_type' => $speedType,
                    'notes' => $finalNotes ?: null,
                    'total_price' => $totalPrice,
                    'status' => 'draft_wa',
                    'ordered_at' => Carbon::now(),
                ]);

                foreach ($orderItemsData as $itemData) {
                    $itemData['order_id'] = $newOrder->id;
                    OrderItem::create($itemData);
                }

                return $newOrder;
            });

            // Format WhatsApp URL for outlet
            $outlet = $order->outlet;
            $outletWa = $outlet ? $outlet->formatted_whatsapp : '6285274132311';

            $waMessage = "Halo NW Express Laundry ({$order->outlet_name_snapshot}), saya ingin konfirmasi pesanan antar jemput:\n\n"
                . "📋 *DETAIL PESANAN:*\n"
                . "Kode Order: #{$order->order_code}\n"
                . "Nama: {$order->customer_name}\n"
                . "Alamat Jemput: {$order->pickup_address}\n"
                . "WhatsApp: {$order->customer_whatsapp}\n"
                . "Waktu Jemput: {$order->pickup_time}\n"
                . "Penyelesaian: {$order->completion_action}\n\n"
                . "🧺 *RINCIAN CUCIAN:*\n";

            $order->load('items');
            foreach ($order->items as $idx => $it) {
                $no = $idx + 1;
                $waMessage .= "{$no}. {$it->service_name_snapshot}\n";
            }

            if ($order->notes) {
                $waMessage .= "\nCatatan: {$order->notes}\n";
            }
            $waMessage .= "\nMohon segera dikonfirmasi jadwal penjemputannya ya. Terima kasih!";

            $waUrl = "https://wa.me/{$outletWa}?text=" . rawurlencode($waMessage);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'order_code' => $order->order_code,
                    'outlet_whatsapp' => $outletWa,
                    'wa_url' => $waUrl,
                    'message' => 'Pesanan berhasil disimpan.',
                ]);
            }

            return redirect()->away($waUrl);

        } catch (\Throwable $e) {
            Log::error('Order creation error', [
                'message' => $e->getMessage(),
                'exception' => $e,
            ]);

            $genericMessage = 'Terjadi kesalahan saat memproses pesanan Anda. Silakan coba lagi beberapa saat lagi atau hubungi admin cabang via WhatsApp.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $genericMessage,
                ], 500);
            }

            return back()->withInput()->with('error', $genericMessage);
        }
    }
}
