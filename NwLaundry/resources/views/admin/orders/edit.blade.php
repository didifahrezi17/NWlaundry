@extends('layouts.admin')

@section('title', 'Edit Pesanan ' . $order->order_code . ' - NWlaundry Admin')
@section('header_title', 'Edit Data Pesanan: ' . $order->order_code)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="bg-white p-8 rounded-3xl border border-stone-200 shadow-xs">
        <div class="border-b border-stone-200 pb-4 mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#0B2545]">Formulir Perubahan Data Pesanan</h2>
                <p class="text-xs text-slate-500">Perbarui informasi jadwal, pelanggan, cabang outlet, atau status pesanan.</p>
            </div>
            <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                &larr; Kembali ke Detail
            </a>
        </div>

        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="customer_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Pelanggan <span class="text-rose-500">*</span></label>
                    <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', $order->customer_name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>

                <div>
                    <label for="customer_whatsapp" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nomor WhatsApp <span class="text-rose-500">*</span></label>
                    <input type="text" id="customer_whatsapp" name="customer_whatsapp" value="{{ old('customer_whatsapp', $order->customer_whatsapp) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>
            </div>

            <div>
                <label for="pickup_address" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Alamat Penjemputan <span class="text-rose-500">*</span></label>
                <textarea id="pickup_address" name="pickup_address" rows="3" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">{{ old('pickup_address', $order->pickup_address) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="pickup_date" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tanggal Penjemputan <span class="text-rose-500">*</span></label>
                    <input type="date" id="pickup_date" name="pickup_date" value="{{ old('pickup_date', $order->pickup_date->format('Y-m-d')) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>

                <div>
                    <label for="pickup_time" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Waktu Penjemputan <span class="text-rose-500">*</span></label>
                    <select id="pickup_time" name="pickup_time" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white focus:ring-2 focus:ring-[#EAB308]">
                        @foreach (['08:00 - 10:00 WIB', '10:00 - 12:00 WIB', '13:00 - 15:00 WIB', '15:00 - 17:00 WIB', '18:00 - 20:00 WIB'] as $t)
                            <option value="{{ $t }}" {{ old('pickup_time', $order->pickup_time) === $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label for="outlet_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Cabang Outlet</label>
                    @if($isOutletAdmin)
                        <div class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-stone-100 text-sm font-bold text-[#0B2545]">
                            {{ $order->outlet_name_snapshot }}
                        </div>
                    @else
                        <select id="outlet_id" name="outlet_id" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white focus:ring-2 focus:ring-[#EAB308]">
                            @foreach ($outlets as $out)
                                <option value="{{ $out->id }}" {{ old('outlet_id', $order->outlet_id) == $out->id ? 'selected' : '' }}>{{ $out->name }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Status Pesanan <span class="text-rose-500">*</span></label>
                    <select id="status" name="status" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white focus:ring-2 focus:ring-[#EAB308]">
                        @foreach ($statuses as $st)
                            <option value="{{ $st }}" {{ old('status', $order->status) === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="completion_action" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tindakan Selesai <span class="text-rose-500">*</span></label>
                    <select id="completion_action" name="completion_action" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white focus:ring-2 focus:ring-[#EAB308]">
                        <option value="Langsung Kirim" {{ old('completion_action', $order->completion_action) === 'Langsung Kirim' ? 'selected' : '' }}>Langsung Kirim</option>
                        <option value="Ambil Sendiri" {{ old('completion_action', $order->completion_action) === 'Ambil Sendiri' ? 'selected' : '' }}>Ambil Sendiri</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="notes" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Catatan Pesanan</label>
                <textarea id="notes" name="notes" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">{{ old('notes', $order->notes) }}</textarea>
            </div>

            <div class="pt-4 border-t border-stone-200 flex items-center justify-end gap-3">
                <a href="{{ route('admin.orders.show', $order) }}" class="px-5 py-2.5 rounded-xl border border-stone-300 text-slate-700 text-xs font-bold hover:bg-stone-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0B2545] hover:bg-[#123663] text-white text-xs font-bold transition-colors shadow-xs">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
