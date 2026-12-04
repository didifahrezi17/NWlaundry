@extends('layouts.app')

@section('title', 'Pesanan Berhasil - ' . $order->order_code . ' | NWlaundry')

@section('content')
<div class="py-16 lg:py-24 bg-[#FDFBF7]">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">
        
        <div class="bg-white rounded-3xl border border-[#E7E5E4] shadow-xl overflow-hidden p-6 sm:p-10 text-center">
            <!-- Success Icon Animation -->
            <div class="w-20 h-20 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-6 shadow-inner">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <span class="inline-block px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 mb-3">
                Pesanan Berhasil Dibuat
            </span>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] mb-2">
                Terima Kasih, {{ $order->customer_name }}!
            </h1>
            
            <p class="text-sm text-[#64748B] mb-6">
                Pesanan laundry antar-jemput Anda telah berhasil dicatat dalam sistem kami.
            </p>

            <!-- Order Code Banner -->
            <div class="bg-[#0B2545] text-white p-5 rounded-2xl mb-8 shadow-sm">
                <span class="text-xs text-slate-300 uppercase tracking-widest block font-semibold mb-1">Kode Pesanan Anda:</span>
                <span class="text-3xl font-black text-[#EAB308] tracking-widest font-mono">{{ $order->order_code }}</span>
                <span class="block text-[11px] text-slate-300 mt-2">Status Saat Ini: <strong class="text-emerald-400 font-semibold">{{ $order->status }}</strong></span>
            </div>

            <!-- WhatsApp Notice Box -->
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 text-left mb-8 flex items-start gap-3">
                <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.99.54 1.777.818 2.796.819h.005c3.18 0 5.767-2.587 5.767-5.767.001-3.182-2.585-5.77-5.766-5.771zm3.393 8.163c-.144.405-.837.774-1.17.823-.312.045-.699.076-2.008-.466-1.503-.623-2.47-2.155-2.544-2.253-.075-.098-.616-.819-.616-1.562 0-.743.389-1.109.528-1.261.139-.153.303-.191.405-.191.102 0 .204.002.293.007.093.006.219-.036.342.261.128.307.436 1.066.474 1.144.038.077.064.168.013.268-.051.101-.077.164-.153.253-.076.089-.16.199-.229.267-.076.076-.156.158-.067.311.089.153.396.654.85 1.059.585.521 1.077.683 1.23.759.153.076.242.064.331-.039.09-.102.383-.446.485-.599.102-.153.204-.127.342-.077.139.051.884.417 1.036.493.153.076.255.114.293.178.038.064.038.371-.106.776z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="font-bold text-emerald-950 mb-0.5">Konfirmasi via WhatsApp</h4>
                    <p class="leading-relaxed">
                        Tim admin NWlaundry cabang <strong>{{ $order->outlet_name_snapshot }}</strong> akan segera menghubungi Anda melalui nomor WhatsApp <strong>{{ $order->customer_whatsapp }}</strong> untuk konfirmasi dan koordinasi kedatangan kurir.
                    </p>
                </div>
            </div>

            <!-- Order Details Overview -->
            <div class="text-left border border-stone-200 rounded-2xl p-5 mb-8 space-y-3 text-xs bg-stone-50/50">
                <h4 class="font-bold text-slate-800 uppercase tracking-wider text-[11px] border-b border-stone-200 pb-2">
                    Rincian Penjemputan
                </h4>
                <div class="flex justify-between py-1 border-b border-stone-100">
                    <span class="text-slate-500">Cabang Outlet:</span>
                    <span class="font-semibold text-slate-900">{{ $order->outlet_name_snapshot }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-stone-100">
                    <span class="text-slate-500">Jadwal Jemput:</span>
                    <span class="font-semibold text-slate-900">{{ $order->pickup_date->format('d M Y') }} ({{ $order->pickup_time }})</span>
                </div>
                <div class="flex justify-between py-1 border-b border-stone-100">
                    <span class="text-slate-500">Alamat Jemput:</span>
                    <span class="font-semibold text-slate-900 max-w-xs text-right">{{ $order->pickup_address }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-stone-100">
                    <span class="text-slate-500">Kecepatan Pengerjaan:</span>
                    <span class="font-bold text-amber-600 capitalize">{{ str_replace('_', ' ', $order->speed_type) }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-stone-100">
                    <span class="text-slate-500">Pengiriman Hasil:</span>
                    <span class="font-semibold text-slate-900">{{ $order->completion_action }}</span>
                </div>

                <div class="pt-2">
                    <span class="text-slate-500 block mb-2 font-medium">Layanan Dipesan:</span>
                    <ul class="space-y-1.5 pl-2">
                        @foreach ($order->items as $item)
                            <li class="flex justify-between text-slate-700">
                                <span>&bull; {{ $item->service_name_snapshot }} ({{ $item->quantity }} {{ $item->unit }})</span>
                                <span class="font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="pt-3 border-t border-stone-300 flex justify-between text-sm font-bold text-[#0B2545]">
                    <span>Estimasi Total:</span>
                    <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('home') }}" class="px-6 py-3 rounded-xl border border-stone-300 hover:bg-stone-50 text-slate-700 font-bold text-xs transition-colors">
                    Kembali ke Beranda
                </a>
                @php
                    $outletWa = $order->outlet?->formatted_whatsapp ?? $profile?->formatted_whatsapp ?? '6281234567890';
                    $waDirectMsg = "Halo NWlaundry, saya telah membuat pesanan baru dengan kode {$order->order_code} atas nama {$order->customer_name}. Mohon konfirmasinya ya kak.";
                @endphp
                <a href="https://wa.me/{{ $outletWa }}?text={{ urlencode($waDirectMsg) }}" target="_blank" rel="noopener" class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs transition-colors shadow-xs flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.99.54 1.777.818 2.796.819h.005c3.18 0 5.767-2.587 5.767-5.767.001-3.182-2.585-5.77-5.766-5.771zm3.393 8.163c-.144.405-.837.774-1.17.823-.312.045-.699.076-2.008-.466-1.503-.623-2.47-2.155-2.544-2.253-.075-.098-.616-.819-.616-1.562 0-.743.389-1.109.528-1.261.139-.153.303-.191.405-.191.102 0 .204.002.293.007.093.006.219-.036.342.261.128.307.436 1.066.474 1.144.038.077.064.168.013.268-.051.101-.077.164-.153.253-.076.089-.16.199-.229.267-.076.076-.156.158-.067.311.089.153.396.654.85 1.059.585.521 1.077.683 1.23.759.153.076.242.064.331-.039.09-.102.383-.446.485-.599.102-.153.204-.127.342-.077.139.051.884.417 1.036.493.153.076.255.114.293.178.038.064.038.371-.106.776z"/>
                    </svg>
                    <span>Konfirmasi Cepat via WhatsApp</span>
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
