@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $order->order_code . ' - NWlaundry Admin')
@section('header_title', 'Detail Pesanan: ' . $order->order_code)

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 bg-white p-4 rounded-3xl border border-stone-200 shadow-xs">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.index') }}" class="p-2 rounded-xl border border-stone-300 text-slate-600 hover:bg-stone-50 transition-colors" title="Kembali ke Daftar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <span class="text-xs font-mono font-bold text-slate-500">Order ID #{{ $order->id }}</span>
                <h2 class="text-xl font-extrabold text-[#0B2545]">{{ $order->order_code }}</h2>
            </div>
            <span class="ml-2 px-3 py-1 rounded-full text-xs font-bold border {{ $order->status_badge_class }}">
                {{ $order->status }}
            </span>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($order->status === 'draft_wa')
                <form method="POST" action="{{ route('admin.orders.confirm', $order) }}" onsubmit="event.preventDefault(); submitFormAndOpenWa(this);" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#16A34A] hover:bg-[#15803D] text-white text-xs font-bold flex items-center gap-1.5 shadow-2xs transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Konfirmasi Pesanan</span>
                    </button>
                </form>
            @endif

            <a href="{{ $invoiceWaUrl }}" target="_blank" rel="noopener" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-2 shadow-2xs transition-colors">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                <span>Kirim Invoice WA</span>
            </a>

            <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="px-4 py-2.5 rounded-xl border border-stone-300 text-slate-700 hover:bg-stone-50 text-xs font-bold flex items-center gap-2 transition-colors">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak Invoice</span>
            </a>
            @if ($order->status !== 'Dibatalkan')
                <form method="POST" action="{{ route('admin.orders.status', $order) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')" class="inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="Dibatalkan">
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-bold transition-colors">
                        Batalkan Pesanan
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- 2-COLUMN DETAIL LAYOUT (7 + 5 = 12 Cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- KOLOM KIRI (7 Cols) – STATUS, TIMBANGAN & INFORMASI PELANGGAN -->
        <div class="lg:col-span-7 space-y-6">

            <!-- Card Status & Input Timbangan -->
            <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-xs space-y-6">
                <!-- Status Stepper -->
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-[#0B2545] mb-4 flex items-center justify-between">
                        <span>Status Pengerjaan Cucian</span>
                        <span class="text-[11px] font-normal text-slate-500">Kelola status pesanan</span>
                    </h3>

                    @php
                        $steps = array_values(array_diff($statuses, ['Dibatalkan']));
                        $normalizedStatus = match ($order->status) {
                            'Dijemput' => 'Dijemput Kurir',
                            'Diproses' => 'Sedang Dicuci',
                            default => $order->status,
                        };
                        $currentIndex = array_search($normalizedStatus, $steps);
                        $isCancelled = $order->status === 'Dibatalkan';
                    @endphp

                    @if ($isCancelled)
                        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold flex items-center gap-2">
                            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Pesanan Ini Dibatalkan.</span>
                        </div>
                    @else
                        <div class="flex items-start justify-between gap-2 text-center text-[10px] font-bold overflow-x-auto pb-1">
                            @foreach ($steps as $idx => $stepName)
                                @php
                                    $done = $currentIndex !== false && $idx <= $currentIndex;
                                    $active = $currentIndex !== false && $idx === $currentIndex;
                                @endphp
                                <div class="flex-1 min-w-[68px] flex flex-col items-center">
                                    <div class="w-7 h-7 rounded-full flex items-center justify-center mb-1.5 text-xs transition-colors {{ $active ? 'bg-[#EAB308] text-slate-900 ring-4 ring-yellow-200' : ($done ? 'bg-emerald-600 text-white' : 'bg-stone-200 text-stone-500') }}">
                                        {{ $idx + 1 }}
                                    </div>
                                    <span class="leading-tight {{ $active ? 'text-[#0B2545] font-extrabold' : ($done ? 'text-emerald-700' : 'text-slate-400') }}">
                                        {{ $stepName }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Form Ubah Status Cepat -->
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="mt-5 flex gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="flex-1 px-3 py-2 rounded-xl border border-stone-300 text-xs bg-stone-50 font-semibold focus:ring-2 focus:ring-[#EAB308]">
                            @if ($order->status === 'draft_wa')
                                <option value="draft_wa" selected>Draft / Menunggu WA</option>
                            @endif
                            @foreach ($statuses as $st)
                                <option value="{{ $st }}" {{ $normalizedStatus === $st ? 'selected' : '' }}>
                                    {{ $st }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-4 py-2 bg-[#0B2545] hover:bg-[#123663] text-white font-bold text-xs rounded-xl transition-colors">
                            Update Status
                        </button>
                    </form>
                </div>

                <!-- Rincian Item Cucian & Input Hasil Timbangan -->
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">
                            Input Timbangan &amp; Rincian Cucian
                        </h4>
                        <span class="text-[11px] text-slate-400">Ubah berat (kg) / pcs lalu simpan</span>
                    </div>

                    <form method="POST" action="{{ route('admin.orders.weigh', $order) }}" class="space-y-3">
                        @csrf
                        @method('PATCH')

                        <div class="overflow-x-auto rounded-2xl border border-stone-200">
                            <table class="w-full text-xs text-left">
                                <thead class="bg-stone-50 text-slate-600 font-bold border-b border-stone-200">
                                    <tr>
                                        <th class="p-3">Layanan</th>
                                        <th class="p-3 w-32">Berat / Jml</th>
                                        <th class="p-3 text-right">Harga/Unit</th>
                                        <th class="p-3 text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-stone-100 bg-white">
                                    @foreach ($order->items as $item)
                                        <tr class="weigh-item-row" data-unit-price="{{ (float) $item->unit_price }}">
                                            <td class="p-3 font-semibold text-slate-800">
                                                {{ $item->service_name_snapshot }}
                                            </td>
                                            <td class="p-2.5">
                                                <div class="flex items-center gap-1.5">
                                                    <input type="number"
                                                           name="items[{{ $item->id }}][quantity]"
                                                           value="{{ old("items.{$item->id}.quantity", (float) $item->quantity) }}"
                                                           step="0.01"
                                                           min="0.1"
                                                           required
                                                           oninput="recalcWeighPreview()"
                                                           class="weigh-qty-input w-20 px-2.5 py-1.5 rounded-lg border border-stone-300 text-xs font-mono font-bold text-[#0B2545] focus:ring-2 focus:ring-[#EAB308]">
                                                    <span class="text-[11px] text-slate-500">{{ $item->unit }}</span>
                                                </div>
                                            </td>
                                            <td class="p-3 text-right font-mono text-slate-600 whitespace-nowrap">
                                                {{ $item->formatted_unit_price }}
                                            </td>
                                            <td class="p-3 text-right font-mono font-bold text-slate-900 weigh-sub-preview whitespace-nowrap">
                                                {{ $item->formatted_subtotal }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-stone-50 border-t border-stone-200 font-bold">
                                    <tr>
                                        <td colspan="3" class="p-3 text-right text-slate-700">Total Pembayaran:</td>
                                        <td id="weigh-total-preview" class="p-3 text-right text-base text-[#0B2545] font-extrabold font-mono whitespace-nowrap">
                                            {{ $order->formatted_total }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        @if ($order->items->isNotEmpty())
                            @if (in_array($order->status, ['draft_wa', 'Menunggu Konfirmasi', 'Dijemput Kurir'], true))
                                <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                                    <input type="checkbox" name="mark_as_washing" value="1" checked class="w-4 h-4 rounded border-stone-300 text-[#0B2545] focus:ring-[#EAB308]">
                                    <span>Otomatis ubah status ke <strong>Sedang Dicuci</strong> setelah ditimbang</span>
                                </label>
                            @endif

                            <div class="flex flex-wrap items-center justify-end gap-2">
                                <button type="submit"
                                        name="send_wa"
                                        value="0"
                                        class="px-4 py-2 rounded-xl border border-stone-300 bg-white hover:bg-stone-50 text-[#0B2545] font-bold text-xs transition-colors">
                                    Simpan Timbangan
                                </button>
                                <button type="button"
                                        onclick="submitFormAndOpenWa(this.form, { send_wa: '1' })"
                                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition-colors shadow-2xs">
                                    Simpan &amp; Kirim Invoice WA
                                </button>
                            </div>
                        @endif
                    </form>
                </div>

                <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200 space-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Kecepatan Pengerjaan:</span>
                        <span class="font-bold text-amber-700 capitalize">{{ str_replace('_', ' ', $order->speed_type) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Pengiriman Hasil:</span>
                        <span class="font-bold text-slate-800">{{ $order->completion_action }}</span>
                    </div>
                </div>
            </div>

            <!-- Card Informasi Pelanggan & Penjemputan -->
            <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-xs space-y-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-[#0B2545] border-b border-stone-200 pb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#EAB308]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Informasi Pelanggan &amp; Penjemputan</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 block text-[11px]">Nama Pelanggan:</span>
                        <span class="font-bold text-slate-900 text-sm">{{ $order->customer_name }}</span>
                    </div>

                    <div>
                        <span class="text-slate-400 block text-[11px]">Nomor WhatsApp:</span>
                        <a href="https://wa.me/{{ $order->formatted_whatsapp }}" target="_blank" rel="noopener" class="font-bold text-emerald-700 font-mono text-sm hover:underline flex items-center gap-1.5 mt-0.5">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                            <span>{{ $order->customer_whatsapp }}</span>
                        </a>
                    </div>

                    <div class="sm:col-span-2">
                        <span class="text-slate-400 block text-[11px]">Alamat Penjemputan:</span>
                        <p class="font-medium text-slate-800 leading-relaxed bg-stone-50 p-3 rounded-xl border border-stone-200 mt-1">
                            {{ $order->pickup_address }}
                        </p>
                    </div>

                    <div>
                        <span class="text-slate-400 block text-[11px]">Tanggal &amp; Waktu Jemput:</span>
                        <span class="font-bold text-slate-800">{{ $order->pickup_date->format('d M Y') }} · {{ $order->pickup_time }}</span>
                    </div>

                    <div>
                        <span class="text-slate-400 block text-[11px]">Cabang Outlet:</span>
                        <span class="font-bold text-[#0B2545]">{{ $order->outlet_name_snapshot }}</span>
                        @if ($order->outlet)
                            <span class="text-[10px] text-slate-500 block">WA Outlet: {{ $order->outlet->whatsapp }}</span>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
                        <span class="text-slate-400 block text-[11px]">Catatan Khusus Pelanggan:</span>
                        <p class="text-slate-600 italic bg-amber-50/60 p-2.5 rounded-xl border border-amber-200 mt-1">
                            {{ $order->notes ?: 'Tidak ada catatan tambahan.' }}
                        </p>
                    </div>

                    <div class="sm:col-span-2 pt-1 text-[11px] text-slate-400">
                        <span>Waktu Pesan Dibuat: </span>
                        <span class="font-mono text-slate-600">{{ $order->ordered_at ? $order->ordered_at->format('d M Y, H:i:s WIB') : '-' }}</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- KOLOM KANAN (5 Cols) – HUBUNGI PELANGGAN VIA WHATSAPP -->
        <div class="lg:col-span-5 bg-white p-6 rounded-3xl border border-stone-200 shadow-xs space-y-5">
            <h3 class="text-sm font-bold uppercase tracking-wider text-emerald-800 border-b border-stone-200 pb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.99.54 1.777.818 2.796.819h.005c3.18 0 5.767-2.587 5.767-5.767.001-3.182-2.585-5.77-5.766-5.771zm3.393 8.163c-.144.405-.837.774-1.17.823-.312.045-.699.076-2.008-.466-1.503-.623-2.47-2.155-2.544-2.253-.075-.098-.616-.819-.616-1.562 0-.743.389-1.109.528-1.261.139-.153.303-.191.405-.191.102 0 .204.002.293.007.093.006.219-.036.342.261.128.307.436 1.066.474 1.144.038.077.064.168.013.268-.051.101-.077.164-.153.253-.076.089-.16.199-.229.267-.076.076-.156.158-.067.311.089.153.396.654.85 1.059.585.521 1.077.683 1.23.759.153.076.242.064.331-.039.09-.102.383-.446.485-.599.102-.153.204-.127.342-.077.139.051.884.417 1.036.493.153.076.255.114.293.178.038.064.038.371-.106.776z"/></svg>
                <span>Hubungi Pelanggan via WhatsApp</span>
            </h3>

            <!-- WhatsApp Chat Bubble Preview -->
            <div class="bg-[#EFEAE2] p-4 rounded-2xl border border-stone-300">
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block mb-2">
                    Preview Gelembung WhatsApp:
                </span>
                <div class="bg-white p-3.5 rounded-2xl rounded-tl-xs shadow-xs text-xs text-slate-800 leading-relaxed border border-stone-200">
                    <p id="waMessagePreview">{{ $defaultWaMessage }}</p>
                    <span class="block text-[10px] text-slate-400 text-right mt-2 font-mono">
                        {{ date('H:i') }} &bull; Belum Terkirim
                    </span>
                </div>
            </div>

            <!-- Editable Template Form -->
            <div>
                <label for="waMessageTemplate" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Edit Template Pesan WhatsApp:
                </label>
                <textarea id="waMessageTemplate" rows="5" class="w-full p-3 rounded-xl border border-stone-300 text-xs focus:ring-2 focus:ring-emerald-500 font-sans" oninput="updateWaLink()">{{ $defaultWaMessage }}</textarea>
            </div>

            <!-- Direct WA Action Button -->
            <a id="btnSendWa" href="https://wa.me/{{ $order->formatted_whatsapp }}?text={{ urlencode($defaultWaMessage) }}" target="_blank" rel="noopener" class="w-full py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 text-white font-extrabold text-xs shadow-md transition-all flex items-center justify-center gap-2">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                <span>Buka WhatsApp & Kirim Pesan</span>
            </a>

            <!-- Quick Template Shortcuts -->
            <div class="pt-2 border-t border-stone-200">
                <span class="text-[11px] font-bold text-slate-500 block mb-2">Preset Pesan Cepat:</span>
                <div class="space-y-1.5">
                    <button type="button" onclick="setPresetMessage(1)" class="w-full text-left p-2 rounded-lg bg-stone-50 hover:bg-stone-100 text-[11px] text-slate-700 font-medium transition-colors">
                        1. Konfirmasi Penerimaan & Jadwal Jemput
                    </button>
                    <button type="button" onclick="setPresetMessage(2)" class="w-full text-left p-2 rounded-lg bg-stone-50 hover:bg-stone-100 text-[11px] text-slate-700 font-medium transition-colors">
                        2. Cucian Sedang Diproses Cuci & Setrika
                    </button>
                    <button type="button" onclick="setPresetMessage(3)" class="w-full text-left p-2 rounded-lg bg-stone-50 hover:bg-stone-100 text-[11px] text-slate-700 font-medium transition-colors">
                        3. Cucian Selesai & Siap Diantar / Diambil
                    </button>
                    <button type="button" onclick="setPresetMessage(4)" class="w-full text-left p-2 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-[11px] text-emerald-800 font-bold transition-colors">
                        4. Kirim Invoice &amp; Rincian Hasil Timbangan
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    const customerName = @json($order->customer_name);
    const orderCode = @json($order->order_code);
    const customerPhone = @json($order->formatted_whatsapp);
    const outletName = @json($order->outlet_name_snapshot);
    const invoiceWaTemplate = @json($invoiceWaMessage);

    function recalcWeighPreview() {
        let total = 0;
        document.querySelectorAll('.weigh-item-row').forEach(function (row) {
            const qty = parseFloat(row.querySelector('.weigh-qty-input')?.value || '0');
            const price = parseFloat(row.dataset.unitPrice || '0');
            const sub = (isNaN(qty) ? 0 : qty) * (isNaN(price) ? 0 : price);
            total += sub;
            const subEl = row.querySelector('.weigh-sub-preview');
            if (subEl) {
                subEl.textContent = 'Rp ' + Math.round(sub).toLocaleString('id-ID');
            }
        });
        const totalEl = document.getElementById('weigh-total-preview');
        if (totalEl) {
            totalEl.textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
        }
    }

    function updateWaLink() {
        const text = document.getElementById('waMessageTemplate').value;
        document.getElementById('waMessagePreview').innerText = text;
        const btn = document.getElementById('btnSendWa');
        btn.href = `https://wa.me/${customerPhone}?text=${encodeURIComponent(text)}`;
    }

    function setPresetMessage(type) {
        let msg = '';
        if (type === 1) {
            msg = `Halo Kak ${customerName}, terima kasih telah memesan layanan NWlaundry. Pesanan dengan kode *${orderCode}* telah kami terima. Tim kami dari outlet ${outletName} akan segera menghubungi Kakak untuk konfirmasi penjemputan cucian. Terima kasih!`;
        } else if (type === 2) {
            msg = `Halo Kak ${customerName}, pakaian Anda untuk pesanan *${orderCode}* saat ini sedang dalam proses pencucian dan perawatan khusus di outlet ${outletName}. Kami pastikan cucian bersih, wangi, dan rapi sesuai standar terbaik.`;
        } else if (type === 3) {
            msg = `Kabar baik Kak ${customerName}! Cucian untuk pesanan *${orderCode}* telah SELESAI diproses, bersih, wangi, dan rapi. Tim kurir kami siap mengantarkan kembali ke alamat Kakak. Terima kasih telah mempercayakan laundry kepada NWlaundry!`;
        } else if (type === 4) {
            msg = invoiceWaTemplate;
        }
        document.getElementById('waMessageTemplate').value = msg;
        updateWaLink();
    }
</script>
@endpush
