<?php

namespace App\Http\Controllers;

use App\Models\BusinessProfile;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Outlet;
use App\Models\Service;
use App\Models\ServicePrice;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'outlet_id' => 'required|exists:outlets,id',
            'customer_name' => 'required|string|max:150',
            'customer_whatsapp' => ['required', 'string', 'regex:/^[0-9+\s\-]{9,20}$/'],
            'pickup_address' => 'required|string|max:1000',
            'pickup_date' => 'nullable|date',
            'pickup_time' => 'required|string|max:100',
            'speed_type' => 'nullable|string|max:50',
            'completion_action' => 'required|string|max:100',
            'notes' => 'nullable|string|max:1000',
            'other_items' => 'nullable|string|max:500',
            'items' => 'nullable|array',
        ], [
            'outlet_id.required' => 'Pilih outlet terdekat untuk penjemputan cucian Anda.',
            'customer_name.required' => 'Nama lengkap wajib diisi.',
            'customer_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'customer_whatsapp.regex' => 'Format nomor WhatsApp tidak valid.',
            'pickup_address.required' => 'Alamat penjemputan wajib diisi lengkap.',
            'pickup_time.required' => 'Waktu penjemputan wajib diisi.',
            'completion_action.required' => 'Pilihan penyelesaian cucian wajib dipilih.',
        ]);

        try {
            $order = DB::transaction(function () use ($validated, $request) {
                $outlet = Outlet::findOrFail($validated['outlet_id']);

                // Normalize speed type
                $rawSpeed = strtolower($validated['speed_type'] ?? 'reguler');
                $speedType = match (true) {
                    str_contains($rawSpeed, 'quick') => 'kilat',
                    str_contains($rawSpeed, 'express') => 'express',
                    str_contains($rawSpeed, 'one') => 'one_day',
                    default => 'reguler',
                };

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
                    foreach ($rawItems as $item) {
                        $serviceName = $item['name'] ?? $item['service_name'] ?? 'Layanan Laundry';
                        $quantity = isset($item['qty']) ? (float)$item['qty'] : (isset($item['quantity']) ? (float)$item['quantity'] : 1);
                        $unit = $item['unit'] ?? 'kantong';
                        $speedLabel = $item['speed'] ?? 'Reguler (3 Hari)';
                        $process = $item['process'] ?? 'Gabung';

                        $fullItemTitle = "{$serviceName} · {$speedLabel} · {$quantity} {$unit} · {$process}";

                        // Try finding matching service
                        $service = null;
                        if (!empty($item['service_id'])) {
                            $service = Service::with('prices')->find($item['service_id']);
                        } else {
                            $service = Service::with('prices')->where('name', 'like', "%{$serviceName}%")->first();
                        }

                        $unitPrice = 0;
                        if ($service) {
                            $priceObj = $service->prices->firstWhere('speed_type', $speedType);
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

        } catch (\Exception $e) {
            Log::error('Order creation error: ' . $e->getMessage());

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage(),
                ], 422);
            }

            return back()->withInput()->with('error', 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage());
        }
    }

    public function success(string $orderCode)
    {
        $order = Order::with(['items', 'outlet'])->where('order_code', $orderCode)->firstOrFail();
        $profile = BusinessProfile::first();

        return view('public.order-success', compact('order', 'profile'));
    }
}
