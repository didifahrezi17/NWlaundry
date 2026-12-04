<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Outlet;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        if ($admin && $admin->isOutletAdmin()) {
            return redirect()->route('admin.orders.index');
        }

        $selectedOutletId = $request->input('outlet_id');

        // Dasar query: abaikan pesanan yang masih draft_wa
        $orderQuery = Order::query()->where('status', '!=', 'draft_wa');
        if ($selectedOutletId) {
            $orderQuery->where('outlet_id', $selectedOutletId);
        }

        // 1. Pesanan Hari Ini (aktif)
        $ordersToday = (clone $orderQuery)->whereDate('ordered_at', Carbon::today())->count();

        // 2. Sedang Diproses (Menunggu Konfirmasi, Dijemput Kurir, Sedang Dicuci, Siap Diantar)
        $ordersProcessing = (clone $orderQuery)->whereIn('status', [
            'Menunggu Konfirmasi',
            'Dijemput Kurir',
            'Dijemput',
            'Sedang Dicuci',
            'Diproses',
            'Siap Diantar / Diambil'
        ])->count();

        // 3. Selesai Bulan Ini
        $ordersCompletedThisMonth = (clone $orderQuery)->where('status', 'Selesai')
            ->whereMonth('ordered_at', Carbon::now()->month)
            ->whereYear('ordered_at', Carbon::now()->year)
            ->count();

        // 4. Total Outlet Aktif
        $activeOutletsCount = Outlet::active()->count();

        // Total Revenue & Statistics (kecuali Dibatalkan & draft_wa)
        $totalRevenue = (clone $orderQuery)->where('status', '!=', 'Dibatalkan')->sum('total_price');

        // Recent 7 days chart
        $chartLabels = [];
        $chartValues = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $dayLabel = Carbon::now()->subDays($i)->locale('id')->isoFormat('D MMM');
            $count = (clone $orderQuery)->whereDate('ordered_at', $date)->count();

            $chartLabels[] = $dayLabel;
            $chartValues[] = $count;
        }

        // Tabel 5 Pesanan Aktif Terbaru
        $recentOrders = (clone $orderQuery)->with(['outlet', 'items'])
            ->orderBy('ordered_at', 'desc')
            ->take(5)
            ->get();

        $outlets = Outlet::all();
        $totalServices = Service::count();

        return view('admin.dashboard', compact(
            'ordersToday',
            'ordersProcessing',
            'ordersCompletedThisMonth',
            'activeOutletsCount',
            'totalRevenue',
            'chartLabels',
            'chartValues',
            'recentOrders',
            'outlets',
            'selectedOutletId',
            'totalServices'
        ));
    }
}
