@extends('layouts.admin')

@section('title', 'Edit Jumlah Cucian ' . $order->order_code . ' - NWlaundry Admin')
@section('header_title', 'Edit Jumlah Cucian: ' . $order->order_code)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="bg-white p-8 rounded-3xl border border-stone-200 shadow-xs space-y-6">
        <div class="border-b border-stone-200 pb-4 flex items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-[#0B2545]">Edit Jumlah Cucian &amp; Hasil Timbangan</h2>
                <p class="text-xs text-slate-500">Data pelanggan dan tarif layanan dikunci. Admin hanya dapat mengubah jumlah cucian (kg / pcs) sesuai hasil timbangan.</p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-semibold text-[#0284C7] hover:underline">
                    Lihat Detail
                </a>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                    &larr; Kembali ke Daftar
                </a>
            </div>
        </div>

        <!-- Ringkasan Data Pesanan (Read-Only) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 bg-stone-50 p-5 rounded-2xl border border-stone-200 text-xs">
            <div>
                <span class="block text-[11px] font-semibold text-slate-400">Nama Pelanggan</span>
                <span class="font-bold text-[#0B2545] text-sm">{{ $order->customer_name }}</span>
            </div>
            <div>
                <span class="block text-[11px] font-semibold text-slate-400">Nomor WhatsApp</span>
                <span class="font-mono font-bold text-[#16A34A]">{{ $order->customer_whatsapp }}</span>
            </div>
            <div>
                <span class="block text-[11px] font-semibold text-slate-400">Cabang Outlet</span>
                <span class="font-bold text-[#0B2545]">{{ $order->outlet_name_snapshot }}</span>
            </div>
            <div class="sm:col-span-2">
                <span class="block text-[11px] font-semibold text-slate-400">Alamat Penjemputan</span>
                <span class="font-medium text-slate-700">{{ $order->pickup_address }}</span>
            </div>
            <div>
                <span class="block text-[11px] font-semibold text-slate-400">Jadwal Jemput</span>
                <span class="font-semibold text-slate-700">{{ $order->pickup_date->format('d M Y') }} · {{ $order->pickup_time }}</span>
            </div>
            <div>
                <span class="block text-[11px] font-semibold text-slate-400">Status Pesanan</span>
                <span class="inline-block mt-0.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
            </div>
            <div>
                <span class="block text-[11px] font-semibold text-slate-400">Penyelesaian</span>
                <span class="font-semibold text-slate-700">{{ $order->completion_action }}</span>
            </div>
            <div>
                <span class="block text-[11px] font-semibold text-slate-400">Catatan</span>
                <span class="text-slate-600">{{ $order->notes ?: '-' }}</span>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Rincian Item Cucian (Hanya Jumlah yang Dapat Diubah) -->
            <div class="space-y-3">
                <div>
                    <h3 class="text-sm font-bold text-[#0B2545]">Jumlah Cucian per Layanan</h3>
                    <p class="text-xs text-slate-500">Masukkan berat aktual (kg) atau jumlah potongan (pcs). Subtotal dan total pembayaran otomatis dihitung ulang di server.</p>
                </div>

                @if ($order->items->isEmpty())
                    <p class="text-xs text-slate-500 italic bg-stone-50 p-4 rounded-xl border border-stone-200">
                        Belum ada item cucian pada pesanan ini.
                    </p>
                @else
                    <div class="overflow-x-auto rounded-2xl border border-stone-200">
                        <table class="w-full text-xs text-left">
                            <thead class="bg-stone-50 text-slate-600 font-bold border-b border-stone-200">
                                <tr>
                                    <th class="p-3.5">Layanan / Item</th>
                                    <th class="p-3.5 w-44">Jumlah Cucian <span class="text-rose-500">*</span></th>
                                    <th class="p-3.5 text-right w-36">Harga Satuan</th>
                                    <th class="p-3.5 text-right w-36">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 bg-white">
                                @foreach ($order->items as $item)
                                    @php
                                        $qtyVal = old("items.{$item->id}.quantity", (float) $item->quantity);
                                        $priceVal = (float) $item->unit_price;
                                        $subVal = (float) $qtyVal * $priceVal;
                                    @endphp
                                    <tr class="order-item-row" data-unit-price="{{ $priceVal }}">
                                        <td class="p-3.5 font-semibold text-slate-800">
                                            {{ $item->service_name_snapshot }}
                                            <span class="block text-[11px] font-normal text-slate-500">Satuan: {{ $item->unit }}</span>
                                        </td>
                                        <td class="p-3.5">
                                            <div class="flex items-center gap-2">
                                                <input type="number"
                                                       name="items[{{ $item->id }}][quantity]"
                                                       value="{{ $qtyVal }}"
                                                       step="0.01"
                                                       min="0.1"
                                                       required
                                                       oninput="recalcOrderPreview()"
                                                       class="item-qty-input w-full px-3 py-2 rounded-xl border border-stone-300 text-sm font-mono font-bold text-[#0B2545] focus:ring-2 focus:ring-[#EAB308]">
                                                <span class="text-xs font-semibold text-slate-500 shrink-0">{{ $item->unit }}</span>
                                            </div>
                                        </td>
                                        <td class="p-3.5 text-right font-mono text-slate-600 whitespace-nowrap">
                                            {{ $item->formatted_unit_price }} / {{ $item->unit }}
                                        </td>
                                        <td class="p-3.5 text-right font-mono font-bold text-slate-900 item-subtotal-preview whitespace-nowrap">
                                            Rp {{ number_format($subVal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-stone-50 border-t border-stone-200 font-bold">
                                <tr>
                                    <td colspan="3" class="p-3.5 text-right text-slate-700">Total Pembayaran:</td>
                                    <td id="order-total-preview" class="p-3.5 text-right text-base text-[#0B2545] font-extrabold font-mono whitespace-nowrap">
                                        {{ $order->formatted_total }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </div>

            <div class="pt-4 border-t border-stone-200 flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('admin.orders.index') }}" class="px-5 py-2.5 rounded-xl border border-stone-300 text-slate-700 text-xs font-bold hover:bg-stone-50 transition-colors">
                    Batal
                </a>
                @if ($order->items->isNotEmpty())
                    <button type="submit" name="send_wa" value="0" class="px-6 py-2.5 rounded-xl bg-[#0B2545] hover:bg-[#123663] text-white text-xs font-bold transition-colors shadow-xs">
                        Simpan Jumlah Cucian
                    </button>
                    <button type="submit" name="send_wa" value="1" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-colors shadow-xs">
                        Simpan &amp; Kirim Invoice WA
                    </button>
                @endif
            </div>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function recalcOrderPreview() {
        let total = 0;
        document.querySelectorAll('.order-item-row').forEach(function (row) {
            const qty = parseFloat(row.querySelector('.item-qty-input')?.value || '0');
            const price = parseFloat(row.dataset.unitPrice || '0');
            const sub = (isNaN(qty) ? 0 : qty) * (isNaN(price) ? 0 : price);
            total += sub;
            const subEl = row.querySelector('.item-subtotal-preview');
            if (subEl) {
                subEl.textContent = 'Rp ' + Math.round(sub).toLocaleString('id-ID');
            }
        });
        const totalEl = document.getElementById('order-total-preview');
        if (totalEl) {
            totalEl.textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
        }
    }
</script>
@endpush
