<?php

namespace App\Http\Controllers;

use App\Models\BusinessProfile;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Outlet;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminOrderController extends Controller
{
    public const STATUSES = [
        'Menunggu Konfirmasi',
        'Dijemput Kurir',
        'Sedang Dicuci',
        'Siap Diantar / Diambil',
        'Selesai',
        'Dibatalkan'
    ];

    /**
     * Pastikan admin outlet hanya dapat mengakses pesanan cabang miliknya.
     */
    protected function authorizeOutletAccess(Order $order): void
    {
        $admin = Auth::guard('admin')->user();
        if ($admin && $admin->isOutletAdmin() && (int)$order->outlet_id !== (int)$admin->outlet_id) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk mengelola pesanan dari cabang outlet lain.');
        }
    }

    protected function formatQuantityNumber(float $quantity): string
    {
        return rtrim(rtrim(number_format($quantity, 2, '.', ''), '0'), '.');
    }

    protected function formatUpdatedSnapshot(string $snapshot, float $quantity, string $unit): string
    {
        $qtyText = $this->formatQuantityNumber($quantity);
        $escapedUnit = preg_quote($unit, '/');

        // Ganti teks "Belum ditimbang (est. X unit)" atau "X unit" di antara pemisah "·"
        $updated = preg_replace(
            '/·\s*(?:Belum ditimbang\s*\(est\.\s*[\d.,]+\s*' . $escapedUnit . '\)|[\d.,]+\s*' . $escapedUnit . ')\s*·/iu',
            "· {$qtyText} {$unit} ·",
            $snapshot,
            1
        );

        return $updated ?: $snapshot;
    }

    protected function buildConfirmationWaMessage(Order $order): string
    {
        $pickupDate = $order->pickup_date ? $order->pickup_date->format('d M Y') : '-';

        return "Halo Kak {$order->customer_name}, terima kasih telah memesan layanan NW Express Laundry ({$order->outlet_name_snapshot})!\n\n"
            . "✅ Pesanan Anda dengan kode *#{$order->order_code}* sudah kami *KONFIRMASI*.\n"
            . "📍 Alamat Jemput: {$order->pickup_address}\n"
            . "📅 Tanggal Jemput: {$pickupDate}\n"
            . "🕒 Waktu Jemput: {$order->pickup_time}\n\n"
            . "Kurir kami akan segera menuju lokasi Anda untuk menjemput cucian. Setelah cucian sampai di outlet dan ditimbang, kami akan mengirimkan rincian berat & invoice resmi melalui WhatsApp ini. Terima kasih!";
    }

    protected function buildInvoiceWaMessage(Order $order): string
    {
        $order->loadMissing('items');

        $message = "Halo Kak {$order->customer_name}, cucian Anda untuk pesanan *#{$order->order_code}* telah diterima & ditimbang di *{$order->outlet_name_snapshot}*.\n\n"
            . "🧾 *INVOICE & RINCIAN PESANAN:*\n";

        foreach ($order->items as $idx => $item) {
            $no = $idx + 1;
            $qtyText = $this->formatQuantityNumber((float) $item->quantity);
            $unitPriceText = 'Rp ' . number_format((float) $item->unit_price, 0, ',', '.');
            $subtotalText = 'Rp ' . number_format((float) $item->subtotal, 0, ',', '.');
            $message .= "{$no}. {$item->service_name_snapshot}\n"
                . "   {$qtyText} {$item->unit} x {$unitPriceText} = *{$subtotalText}*\n";
        }

        $message .= "\n💰 *TOTAL TAGIHAN: {$order->formatted_total}*\n"
            . "🚚 Penyelesaian: {$order->completion_action}\n"
            . "📌 Status Saat Ini: {$order->status}\n";

        if ($order->notes) {
            $message .= "📝 Catatan: {$order->notes}\n";
        }

        $message .= "\nPembayaran dapat dilakukan secara tunai atau QRIS saat cucian selesai/diantar. Terima kasih telah mempercayakan laundry Anda kepada NW Express Laundry!";

        return $message;
    }

    protected function buildWaUrl(Order $order, string $message): string
    {
        return "https://wa.me/{$order->formatted_whatsapp}?text=" . rawurlencode($message);
    }

    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $isOutletAdmin = $admin && $admin->isOutletAdmin();
        $userOutletId = $isOutletAdmin ? $admin->outlet_id : null;

        $currentTab = $request->input('tab', 'active'); // 'active' atau 'draft_wa'

        // Base query untuk menghitung jumlah badge tab
        $baseCountQuery = Order::query();
        if ($isOutletAdmin) {
            $baseCountQuery->where('outlet_id', $userOutletId);
        }
        $activeCount = (clone $baseCountQuery)->where('status', '!=', 'draft_wa')->count();
        $draftCount = (clone $baseCountQuery)->where('status', 'draft_wa')->count();

        // Query data tabel utama
        $query = Order::with(['outlet', 'items'])->orderBy('ordered_at', 'desc');

        if ($isOutletAdmin) {
            $query->where('outlet_id', $userOutletId);
        }

        // Filter tab: Aktif vs Draft WA
        if ($currentTab === 'draft_wa') {
            $query->where('status', 'draft_wa');
        } else {
            $query->where('status', '!=', 'draft_wa');
        }

        // Search code, customer name, WA
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_whatsapp', 'like', "%{$search}%");
            });
        }

        // Filter status (hanya berlaku jika di tab pesanan aktif)
        if ($currentTab !== 'draft_wa' && ($status = $request->input('status'))) {
            $query->where('status', $status);
        }

        // Filter outlet (hanya untuk super_admin)
        if (!$isOutletAdmin && ($outletId = $request->input('outlet_id'))) {
            $query->where('outlet_id', $outletId);
        }

        // Filter date
        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('pickup_date', '>=', $dateFrom);
        }
        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('pickup_date', '<=', $dateTo);
        }

        $orders = $query->paginate(10)->withQueryString();
        $outlets = Outlet::all();
        $statuses = self::STATUSES;

        return view('admin.orders.index', compact(
            'orders',
            'outlets',
            'statuses',
            'currentTab',
            'activeCount',
            'draftCount',
            'isOutletAdmin',
            'userOutletId'
        ));
    }

    public function show(Order $order)
    {
        $this->authorizeOutletAccess($order);

        $order->load(['outlet', 'items.service']);
        $profile = BusinessProfile::first();

        // Default template message for WhatsApp
        $defaultWaMessage = "Halo Kak {$order->customer_name}, terima kasih telah memesan layanan NW Express Laundry. Pesanan dengan kode *#{$order->order_code}* saat ini berstatus: *{$order->status}*. Tim kami dari cabang {$order->outlet_name_snapshot} siap melayani cucian Anda dengan bersih, rapi, dan wangi. Terima kasih!";
        $invoiceWaMessage = $this->buildInvoiceWaMessage($order);
        $invoiceWaUrl = $this->buildWaUrl($order, $invoiceWaMessage);

        $statuses = self::STATUSES;

        return view('admin.orders.show', compact('order', 'profile', 'defaultWaMessage', 'invoiceWaMessage', 'invoiceWaUrl', 'statuses'));
    }

    public function edit(Order $order)
    {
        $this->authorizeOutletAccess($order);

        return redirect()->route('admin.orders.show', $order);
    }

    public function update(Request $request, Order $order)
    {
        $this->authorizeOutletAccess($order);

        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.quantity' => 'required|numeric|min:0.1',
        ], [
            'items.required' => 'Rincian item cucian wajib ada.',
            'items.*.quantity.required' => 'Jumlah cucian tiap item wajib diisi.',
            'items.*.quantity.numeric' => 'Jumlah cucian tiap item harus berupa angka.',
            'items.*.quantity.min' => 'Jumlah cucian tiap item minimal 0,1.',
        ]);

        DB::transaction(function () use ($order, $validated) {
            $orderItems = $order->items()->get();
            $recalculatedTotal = 0;

            foreach ($orderItems as $item) {
                if (isset($validated['items'][$item->id])) {
                    $quantity = (float) $validated['items'][$item->id]['quantity'];
                    $unitPrice = (float) $item->unit_price;
                    $subtotal = round($quantity * $unitPrice, 2);

                    $item->update([
                        'service_name_snapshot' => $this->formatUpdatedSnapshot($item->service_name_snapshot, $quantity, $item->unit),
                        'quantity' => $quantity,
                        'subtotal' => $subtotal,
                    ]);

                    $recalculatedTotal += $subtotal;
                } else {
                    $recalculatedTotal += (float) $item->subtotal;
                }
            }

            $order->update([
                'total_price' => round($recalculatedTotal, 2),
            ]);
        });

        $order->refresh()->load('items');

        $redirect = redirect()
            ->route('admin.orders.show', $order)
            ->with('success', "Jumlah cucian pesanan #{$order->order_code} berhasil diperbarui (Total: {$order->formatted_total}).");

        if ($request->boolean('send_wa')) {
            $invoiceUrl = $this->buildWaUrl($order, $this->buildInvoiceWaMessage($order));
            $redirect->with('wa_action', [
                'title' => "Invoice WhatsApp #{$order->order_code} Siap Dikirim ({$order->formatted_total})",
                'description' => "Rincian berat hasil timbangan & total tagihan ke {$order->customer_name} dibuka otomatis di WhatsApp. Klik tombol di kanan jika tidak terbuka otomatis.",
                'button' => 'Kirim Invoice ke WA Pelanggan',
                'url' => $invoiceUrl,
            ]);
        }

        return $redirect;
    }

    public function confirm(Request $request, Order $order)
    {
        $this->authorizeOutletAccess($order);

        $order->update([
            'status' => 'Menunggu Konfirmasi',
        ]);

        $waMessage = $this->buildConfirmationWaMessage($order);
        $waUrl = $this->buildWaUrl($order, $waMessage);
        $successMessage = "Pesanan #{$order->order_code} berhasil dikonfirmasi dan dipindahkan ke antrean Pesanan Aktif!";

        if ($request->expectsJson() || $request->ajax()) {
            $request->session()->flash('success', $successMessage);

            return response()->json([
                'success' => true,
                'wa_url' => $waUrl,
                'message' => $successMessage,
            ]);
        }

        return redirect()->back()
            ->with('success', $successMessage)
            ->with('wa_action', [
                'title' => "Balasan Konfirmasi WhatsApp Siap untuk #{$order->order_code}",
                'description' => "WhatsApp ke {$order->customer_name} ({$order->customer_whatsapp}) dibuka otomatis. Klik tombol di kanan jika tidak terbuka otomatis.",
                'button' => 'Kirim Balasan Konfirmasi WA',
                'url' => $waUrl,
            ]);
    }

    public function updateWeight(Request $request, Order $order)
    {
        $this->authorizeOutletAccess($order);

        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.quantity' => 'required|numeric|min:0.1',
            'mark_as_washing' => 'nullable|boolean',
        ], [
            'items.*.quantity.required' => 'Berat / jumlah item wajib diisi.',
            'items.*.quantity.numeric' => 'Berat / jumlah item harus berupa angka.',
            'items.*.quantity.min' => 'Berat / jumlah item minimal 0,1.',
        ]);

        DB::transaction(function () use ($order, $validated, $request) {
            $orderItems = $order->items()->get();
            $recalculatedTotal = 0;

            foreach ($orderItems as $item) {
                if (isset($validated['items'][$item->id])) {
                    $quantity = (float) $validated['items'][$item->id]['quantity'];
                    $unitPrice = (float) $item->unit_price;
                    $subtotal = round($quantity * $unitPrice, 2);

                    $item->update([
                        'service_name_snapshot' => $this->formatUpdatedSnapshot($item->service_name_snapshot, $quantity, $item->unit),
                        'quantity' => $quantity,
                        'subtotal' => $subtotal,
                    ]);

                    $recalculatedTotal += $subtotal;
                } else {
                    $recalculatedTotal += (float) $item->subtotal;
                }
            }

            $updatePayload = [
                'total_price' => round($recalculatedTotal, 2),
            ];

            if ($request->boolean('mark_as_washing') && in_array($order->status, ['draft_wa', 'Menunggu Konfirmasi', 'Dijemput Kurir'], true)) {
                $updatePayload['status'] = 'Sedang Dicuci';
            }

            $order->update($updatePayload);
        });

        $order->refresh()->load('items');
        $successMessage = "Hasil timbangan & rincian pesanan #{$order->order_code} berhasil disimpan (Total: {$order->formatted_total}).";

        if ($request->expectsJson() || $request->ajax()) {
            $request->session()->flash('success', $successMessage);
            $invoiceUrl = $request->boolean('send_wa')
                ? $this->buildWaUrl($order, $this->buildInvoiceWaMessage($order))
                : null;

            return response()->json([
                'success' => true,
                'wa_url' => $invoiceUrl,
                'total_price' => $order->total_price,
                'formatted_total' => $order->formatted_total,
                'message' => $successMessage,
            ]);
        }

        $redirect = redirect()
            ->route('admin.orders.show', $order)
            ->with('success', $successMessage);

        if ($request->boolean('send_wa')) {
            $invoiceUrl = $this->buildWaUrl($order, $this->buildInvoiceWaMessage($order));
            $redirect->with('wa_action', [
                'title' => "Invoice WhatsApp #{$order->order_code} Siap Dikirim ({$order->formatted_total})",
                'description' => "Rincian berat hasil timbangan & total tagihan ke {$order->customer_name} dibuka otomatis di WhatsApp. Klik tombol di kanan jika tidak terbuka otomatis.",
                'button' => 'Kirim Invoice ke WA Pelanggan',
                'url' => $invoiceUrl,
            ]);
        }

        return $redirect;
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->authorizeOutletAccess($order);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(array_merge(['draft_wa'], self::STATUSES))],
        ]);

        $order->update(['status' => $validated['status']]);

        return redirect()->back()->with('success', "Status pesanan {$order->order_code} berhasil diubah menjadi '{$order->status}'.");
    }

    public function invoice(Order $order)
    {
        $this->authorizeOutletAccess($order);

        $order->load(['outlet', 'items']);
        $profile = BusinessProfile::first();
        $invoiceWaUrl = $this->buildWaUrl($order, $this->buildInvoiceWaMessage($order));

        return view('admin.orders.invoice', compact('order', 'profile', 'invoiceWaUrl'));
    }

    public function destroy(Order $order)
    {
        $this->authorizeOutletAccess($order);

        $orderCode = $order->order_code;
        $order->delete();

        $redirectTab = $order->status === 'draft_wa' ? ['tab' => 'draft_wa'] : [];

        return redirect()->route('admin.orders.index', $redirectTab)->with('success', "Pesanan #{$orderCode} berhasil dihapus.");
    }
}
