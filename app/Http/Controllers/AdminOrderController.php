<?php

namespace App\Http\Controllers;

use App\Models\BusinessProfile;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Outlet;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        $statuses = self::STATUSES;

        return view('admin.orders.show', compact('order', 'profile', 'defaultWaMessage', 'statuses'));
    }

    public function edit(Order $order)
    {
        $this->authorizeOutletAccess($order);

        $order->load(['outlet', 'items']);
        $admin = Auth::guard('admin')->user();
        $isOutletAdmin = $admin && $admin->isOutletAdmin();

        $outlets = Outlet::all();
        $statuses = self::STATUSES;

        return view('admin.orders.edit', compact('order', 'outlets', 'statuses', 'isOutletAdmin'));
    }

    public function update(Request $request, Order $order)
    {
        $this->authorizeOutletAccess($order);

        $admin = Auth::guard('admin')->user();
        $isOutletAdmin = $admin && $admin->isOutletAdmin();

        $rules = [
            'customer_name' => 'required|string|max:150',
            'customer_whatsapp' => 'required|string|max:30',
            'pickup_address' => 'required|string',
            'pickup_date' => 'required|date',
            'pickup_time' => 'required|string',
            'completion_action' => 'required|string|max:100',
            'status' => 'required|string',
            'notes' => 'nullable|string',
        ];

        if (!$isOutletAdmin) {
            $rules['outlet_id'] = 'required|exists:outlets,id';
        }

        $validated = $request->validate($rules);

        if (!$isOutletAdmin) {
            $outlet = Outlet::findOrFail($validated['outlet_id']);
            $validated['outlet_name_snapshot'] = $outlet->name;
        } else {
            $validated['outlet_id'] = $order->outlet_id;
            $validated['outlet_name_snapshot'] = $order->outlet_name_snapshot;
        }

        $order->update($validated);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Data pesanan berhasil diperbarui.');
    }

    public function confirm(Order $order)
    {
        $this->authorizeOutletAccess($order);

        $order->update([
            'status' => 'Menunggu Konfirmasi',
        ]);

        return redirect()->back()->with('success', "Pesanan #{$order->order_code} berhasil dikonfirmasi dan dipindahkan ke antrean Pesanan Aktif!");
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->authorizeOutletAccess($order);

        $validated = $request->validate([
            'status' => 'required|string',
        ]);

        $order->update(['status' => $validated['status']]);

        return redirect()->back()->with('success', "Status pesanan {$order->order_code} berhasil diubah menjadi '{$order->status}'.");
    }

    public function invoice(Order $order)
    {
        $this->authorizeOutletAccess($order);

        $order->load(['outlet', 'items']);
        $profile = BusinessProfile::first();

        return view('admin.orders.invoice', compact('order', 'profile'));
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
