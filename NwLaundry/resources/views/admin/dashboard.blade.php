@extends('layouts.admin')

@section('title', 'Dashboard - NW Express Laundry Admin')
@section('header_title', 'Ringkasan Dashboard')

@section('content')
<div class="space-y-8">

    <!-- Filter Cabang Outlet -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-sm font-black text-[#0B1F3A]">Filter Berdasarkan Cabang Outlet</h2>
            <p class="text-xs text-slate-500">Tampilkan data operasional untuk seluruh cabang atau cabang tertentu.</p>
        </div>

        <form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
            <select name="outlet_id" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-[#0B1F3A] bg-white focus:ring-2 focus:ring-[#EAB308]">
                <option value="">-- Semua Cabang (Pekanbaru) --</option>
                @foreach ($outlets as $out)
                    <option value="{{ $out->id }}" {{ $selectedOutletId == $out->id ? 'selected' : '' }}>
                        {{ $out->name }}
                    </option>
                @endforeach
            </select>
            @if ($selectedOutletId)
                <a href="{{ route('admin.dashboard') }}" class="p-2 rounded-xl border border-slate-300 text-slate-500 hover:bg-slate-100 text-xs" title="Reset Filter">
                    ✕
                </a>
            @endif
        </form>
    </div>

    <!-- 4 KARTU STATISTIK UTAMA -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- 1. Pesanan Hari Ini -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Pesanan Hari Ini</span>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#0284C7] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="text-3xl font-black text-[#0B1F3A]">
                {{ $ordersToday }}
            </div>
            <span class="text-[11px] text-slate-400 mt-1 block">Pesanan masuk hari ini</span>
        </div>

        <!-- 2. Sedang Diproses -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-amber-700 uppercase tracking-wider">Sedang Diproses</span>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </div>
            </div>
            <div class="text-3xl font-black text-amber-600">
                {{ $ordersProcessing }}
            </div>
            <span class="text-[11px] text-slate-400 mt-1 block">Konfirmasi, jemput, & cuci</span>
        </div>

        <!-- 3. Selesai Bulan Ini -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Selesai Bulan Ini</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#16A34A] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="text-3xl font-black text-[#16A34A]">
                {{ $ordersCompletedThisMonth }}
            </div>
            <span class="text-[11px] text-slate-400 mt-1 block">Bulan {{ Carbon\Carbon::now()->locale('id')->isoFormat('MMMM Y') }}</span>
        </div>

        <!-- 4. Total Outlet Aktif -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-[#0B1F3A] uppercase tracking-wider">Total Outlet Aktif</span>
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-[#0B1F3A] flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#EAB308]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
            </div>
            <div class="text-3xl font-black text-[#0B1F3A]">
                {{ $activeOutletsCount }}
            </div>
            <span class="text-[11px] text-slate-400 mt-1 block">Cabang resmi Pekanbaru</span>
        </div>
    </div>

    <!-- Chart & Activity Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- 7 Days Trend Chart -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200 shadow-2xs">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-sm font-black text-[#0B1F3A]">Tren Pesanan 7 Hari Terakhir</h3>
                    <p class="text-xs text-slate-500">Volume pesanan masuk harian</p>
                </div>
                <span class="text-xs font-bold px-2.5 py-1 rounded-md bg-blue-50 text-[#0284C7]">7 Hari</span>
            </div>
            <div class="h-64">
                <canvas id="orderTrendsChart"></canvas>
            </div>
        </div>

        <!-- Ringkasan Operasional -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-2xs flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-black text-[#0B1F3A] mb-1">Status Operasional NW Express</h3>
                <p class="text-xs text-slate-500 mb-4">Informasi operasional utama</p>

                <div class="space-y-3 text-xs">
                    <div class="p-3 bg-[#FDFBF7] rounded-xl border border-slate-200">
                        <span class="text-slate-500 block text-[11px]">Total Estimasi Omset:</span>
                        <span class="text-lg font-black text-[#0B1F3A]">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
                    </div>

                    <div class="p-3 bg-emerald-50/70 rounded-xl border border-emerald-200">
                        <span class="text-emerald-800 font-bold block">Radius Antar Jemput:</span>
                        <span class="text-xs text-emerald-900 font-semibold">Gratis hingga radius 4 km dari setiap outlet</span>
                    </div>

                    <div class="p-3 bg-blue-50/70 rounded-xl border border-blue-200">
                        <span class="text-blue-800 font-bold block">Jam Kerja Operasional:</span>
                        <span class="text-xs text-blue-900 font-semibold">Setiap hari: 08.00–21.00 WIB</span>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 mt-4">
                <a href="{{ route('admin.orders.index') }}" class="w-full py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#123663] text-white font-bold text-xs text-center block transition-colors">
                    Lihat Semua Pesanan
                </a>
            </div>
        </div>
    </div>

    <!-- TABEL 5 PESANAN TERBARU -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-[#0B1F3A]">5 Pesanan Terbaru</h3>
                <p class="text-xs text-slate-500">Daftar pesanan terakhir yang masuk ke sistem</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-[#0284C7] hover:underline">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-600 font-bold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Kode</th>
                        <th class="p-4">Pelanggan</th>
                        <th class="p-4">Cabang</th>
                        <th class="p-4">Total</th>
                        <th class="p-4 text-center">Status</th>
                        <th class="p-4 text-center">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentOrders as $order)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="p-4 font-mono font-black text-[#0B1F3A]">
                                <a href="{{ route('admin.orders.show', $order) }}" class="hover:underline">
                                    #{{ $order->order_code }}
                                </a>
                            </td>
                            <td class="p-4 font-bold text-[#0B1F3A]">
                                {{ $order->customer_name }}
                                <span class="block text-[11px] font-normal text-slate-500 font-mono">{{ $order->customer_whatsapp }}</span>
                            </td>
                            <td class="p-4 text-slate-700">
                                {{ $order->outlet_name_snapshot }}
                            </td>
                            <td class="p-4 font-black text-[#0B1F3A]">
                                {{ $order->formatted_total }}
                            </td>
                            <td class="p-4 text-center">
                                <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold border {{ $order->status_badge_class }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-[#0284C7] font-bold hover:bg-blue-100 transition-colors">
                                    <span>Detail</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">
                                Belum ada pesanan terbaru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('orderTrendsChart');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Jumlah Pesanan',
                    data: @json($chartValues),
                    borderColor: '#0284C7',
                    backgroundColor: 'rgba(2, 132, 199, 0.08)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#0B1F3A',
                    pointBorderColor: '#EAB308',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0 }
                    }
                }
            }
        });
    });
</script>
@endpush
