@extends('layouts.admin')

@section('title', 'Manajemen Pesanan - NW Express Laundry')
@section('header_title', 'Manajemen Pesanan')

@section('content')
<div class="space-y-6">

    <!-- Tab Navigasi: Pesanan Aktif vs Draft / Menunggu WA -->
    <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-3">
        <a href="{{ route('admin.orders.index', ['tab' => 'active']) }}"
           class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl font-bold text-xs transition-all {{ $currentTab !== 'draft_wa' ? 'bg-[#0B1F3A] text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            <svg class="w-4 h-4 {{ $currentTab !== 'draft_wa' ? 'text-[#EAB308]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
            </svg>
            <span>Semua Pesanan Aktif</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $currentTab !== 'draft_wa' ? 'bg-[#EAB308] text-[#0B1F3A]' : 'bg-slate-200 text-slate-700' }}">
                {{ $activeCount }}
            </span>
        </a>

        <a href="{{ route('admin.orders.index', ['tab' => 'draft_wa']) }}"
           class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl font-bold text-xs transition-all {{ $currentTab === 'draft_wa' ? 'bg-[#EAB308] text-[#0B1F3A] shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            <svg class="w-4 h-4 {{ $currentTab === 'draft_wa' ? 'text-[#0B1F3A]' : 'text-amber-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>Draft / Menunggu WA</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $currentTab === 'draft_wa' ? 'bg-[#0B1F3A] text-white' : 'bg-amber-100 text-amber-800' }}">
                {{ $draftCount }}
            </span>
        </a>
    </div>

    @if ($currentTab === 'draft_wa')
        <!-- Banner Informasi Tab Draft WA -->
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200/80 text-xs text-amber-900 flex items-start gap-3">
            <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <span class="font-bold block text-sm text-[#0B1F3A]">Antrean Draft Pesanan (Menunggu Konfirmasi Chat WhatsApp)</span>
                <p class="mt-0.5 text-slate-600 leading-relaxed">
                    Pesanan di bawah ini dikirim oleh pelanggan melalui form website dan sedang diarahkan ke WhatsApp cabang. Klik <strong>"Konfirmasi Pesanan"</strong> setelah chat WhatsApp dari pelanggan masuk untuk memindahkannya ke antrean pesanan aktif, atau klik tombol hapus jika pemesanan batal.
                </p>
            </div>
        </div>
    @endif

    <!-- Filter Bar Card -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <input type="hidden" name="tab" value="{{ $currentTab }}">

            <!-- Search Keyword -->
            <div class="{{ $currentTab === 'draft_wa' ? 'lg:col-span-2' : '' }}">
                <label for="search" class="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Pencarian</label>
                <div class="relative">
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Kode order / nama / WA..." class="w-full pl-9 pr-3 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#EAB308] bg-white">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            <!-- Status Filter (Hanya tampil di tab pesanan aktif) -->
            @if ($currentTab !== 'draft_wa')
            <div>
                <label for="status" class="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Status</label>
                <select id="status" name="status" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#EAB308] bg-white">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $st)
                        <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            <!-- Outlet Filter (Khusus Super Admin) -->
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Cabang Outlet</label>
                @if ($isOutletAdmin)
                    <div class="px-3 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-xs font-bold text-[#0B1F3A] truncate" title="{{ Auth::guard('admin')->user()->outlet?->name }}">
                        {{ Auth::guard('admin')->user()->outlet?->name ?? 'Cabang Anda' }}
                    </div>
                @else
                    <select id="outlet_id" name="outlet_id" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#EAB308] bg-white">
                        <option value="">Semua Cabang</option>
                        @foreach ($outlets as $out)
                            <option value="{{ $out->id }}" {{ request('outlet_id') == $out->id ? 'selected' : '' }}>{{ $out->name }}</option>
                        @endforeach
                    </select>
                @endif
            </div>

            <!-- Date From -->
            <div>
                <label for="date_from" class="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Tanggal Jemput</label>
                <input type="date" id="date_from" name="date_from" value="{{ request('date_from') }}" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#EAB308] bg-white">
            </div>

            <!-- Filter Buttons -->
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2.5 px-4 bg-[#0B1F3A] hover:bg-[#123663] text-white font-bold text-xs rounded-xl transition-colors shadow-2xs">
                    Filter
                </button>
                @if (request()->hasAny(['search', 'status', 'outlet_id', 'date_from']))
                    <a href="{{ route('admin.orders.index', ['tab' => $currentTab]) }}" class="p-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-100 text-xs transition-colors" title="Reset Filter">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Orders Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <span class="text-xs font-bold text-slate-700">
                Menampilkan {{ $orders->firstItem() ?? 0 }} - {{ $orders->lastItem() ?? 0 }} dari {{ $orders->total() }} {{ $currentTab === 'draft_wa' ? 'draft pesanan' : 'pesanan aktif' }}
            </span>
            @if ($isOutletAdmin)
                <span class="text-xs font-bold text-[#0284C7] bg-sky-50 px-2.5 py-1 rounded-lg border border-sky-200">
                    Kunci Akses: {{ Auth::guard('admin')->user()->outlet?->name }}
                </span>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-600 font-bold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Kode Order</th>
                        <th class="p-4">Pelanggan</th>
                        <th class="p-4">Rincian Cucian</th>
                        <th class="p-4">Outlet</th>
                        <th class="p-4">Total</th>
                        @if ($currentTab !== 'draft_wa')
                            <th class="p-4 text-center">Ubah Status Cepat</th>
                        @else
                            <th class="p-4 text-center">Status</th>
                        @endif
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <!-- Kode Order -->
                            <td class="p-4 font-mono font-black text-[#0B1F3A] whitespace-nowrap">
                                <a href="{{ route('admin.orders.show', $order) }}" class="hover:underline flex items-center gap-1.5">
                                    <span>#{{ $order->order_code }}</span>
                                </a>
                                <span class="block text-[10px] text-slate-400 font-normal mt-0.5">
                                    {{ $order->ordered_at ? $order->ordered_at->format('d/m/Y H:i') : '-' }}
                                </span>
                            </td>

                            <!-- Pelanggan & WA -->
                            <td class="p-4">
                                <div class="font-bold text-[#0B1F3A]">{{ $order->customer_name }}</div>
                                <div class="text-[11px] text-slate-500 font-mono mt-0.5">{{ $order->customer_whatsapp }}</div>
                                <div class="text-[10px] text-slate-400 truncate max-w-[200px] mt-0.5" title="{{ $order->pickup_address }}">
                                    {{ $order->pickup_address }}
                                </div>
                            </td>

                            <!-- Rincian Cucian -->
                            <td class="p-4">
                                <div class="space-y-1 max-w-[220px]">
                                    @forelse($order->items as $it)
                                        <div class="text-[11px] text-slate-700 bg-slate-50 p-1 rounded border border-slate-200/60 truncate" title="{{ $it->service_name_snapshot }}">
                                            {{ $it->service_name_snapshot }}
                                        </div>
                                    @empty
                                        <span class="text-slate-400 italic">Tidak ada rincian item</span>
                                    @endforelse
                                </div>
                            </td>

                            <!-- Outlet -->
                            <td class="p-4 text-slate-700 whitespace-nowrap">
                                <span class="font-semibold text-xs text-[#0B1F3A] block">{{ $order->outlet_name_snapshot }}</span>
                                <span class="text-[10px] text-slate-500">{{ $order->completion_action }}</span>
                            </td>

                            <!-- Total -->
                            <td class="p-4 font-black text-[#0B1F3A] whitespace-nowrap">
                                {{ $order->formatted_total }}
                            </td>

                            @if ($currentTab !== 'draft_wa')
                                <!-- Ubah Status Cepat -->
                                <td class="p-4 text-center">
                                    <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status"
                                                onchange="this.form.submit()"
                                                class="text-xs font-bold py-1 px-2.5 rounded-full border {{ $order->status_badge_class }} focus:outline-hidden cursor-pointer shadow-2xs">
                                            @foreach ($statuses as $st)
                                                <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>
                                                    {{ $st }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                            @else
                                <!-- Badge Draft WA -->
                                <td class="p-4 text-center whitespace-nowrap">
                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold border {{ $order->status_badge_class }}">
                                        Draft / Menunggu WA
                                    </span>
                                </td>
                            @endif

                            <!-- Aksi -->
                            <td class="p-4 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    @if ($currentTab === 'draft_wa')
                                        <!-- Tombol Konfirmasi Pesanan -->
                                        <form method="POST" action="{{ route('admin.orders.confirm', $order) }}" onsubmit="event.preventDefault(); submitFormAndOpenWa(this);" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-[#16A34A] hover:bg-[#15803D] text-white font-bold text-xs flex items-center gap-1 shadow-2xs transition-colors" title="Konfirmasi & Pindahkan ke Pesanan Aktif">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                <span>Konfirmasi Pesanan</span>
                                            </button>
                                        </form>
                                    @endif

                                    @if ($currentTab !== 'draft_wa')
                                        <!-- Kelola Pesanan (Timbangan, Status & WhatsApp) -->
                                        <a href="{{ route('admin.orders.show', $order) }}" class="p-1.5 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 transition-colors" title="Kelola Pesanan, Timbangan & WhatsApp">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        <!-- Invoice -->
                                        <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="p-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors" title="Cetak Invoice">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                        </a>
                                    @else
                                        <!-- Detail Draft -->
                                        <a href="{{ route('admin.orders.show', $order) }}" class="p-1.5 rounded-lg bg-blue-50 text-[#0284C7] hover:bg-blue-100 transition-colors" title="Lihat Detail Pesanan & Follow-up WA">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                    @endif

                                    <!-- Delete -->
                                    <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesanan #{{ $order->order_code }}?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg bg-slate-100 text-slate-500 hover:text-red-600 hover:bg-red-50 transition-colors" title="Hapus Pesanan">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $currentTab === 'draft_wa' ? '7' : '7' }}" class="p-8 text-center text-slate-400">
                                @if ($currentTab === 'draft_wa')
                                    Tidak ada draft pesanan yang sedang menunggu konfirmasi WhatsApp saat ini.
                                @else
                                    Tidak ada data pesanan aktif yang sesuai dengan filter yang dipilih.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-4 border-t border-slate-200">
            {{ $orders->links() }}
        </div>
    </div>

</div>
@endsection
