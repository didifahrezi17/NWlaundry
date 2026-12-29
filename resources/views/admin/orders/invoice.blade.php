<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Invoice - {{ $order->order_code }} | NWlaundry</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])

    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; font-size: 12px; }
            .print-border { border: 1px solid #ddd !important; }
        }
    </style>
</head>
<body class="bg-stone-100 font-sans p-4 sm:p-8 text-slate-800 min-h-screen">

    <div class="max-w-3xl mx-auto bg-white rounded-3xl shadow-lg border border-stone-200 p-8 sm:p-12" id="invoice-print-area">
        
        <!-- Action Bar (Hidden on print) -->
        <div class="no-print flex items-center justify-between pb-6 mb-6 border-b border-stone-200">
            <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-bold text-slate-600 hover:text-slate-900 flex items-center gap-1">
                &larr; Kembali ke Detail Pesanan
            </a>
            <div class="flex items-center gap-2">
                @if (!empty($invoiceWaUrl))
                    <a href="{{ $invoiceWaUrl }}" target="_blank" rel="noopener" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center gap-2 shadow-xs transition-colors">
                        <span>Kirim Invoice ke WA</span>
                    </a>
                @endif
                <button type="button" onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-[#0B2545] hover:bg-[#123663] text-white font-bold text-xs flex items-center gap-2 shadow-xs transition-colors">
                    <svg class="w-4 h-4 text-[#EAB308]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Cetak Invoice Sekarang</span>
                </button>
            </div>
        </div>

        <!-- Invoice Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start gap-6 pb-8 border-b-2 border-stone-200">
            <div class="space-y-1">
                <div class="mb-2">
                    <x-logo theme="light" height="h-14" />
                </div>
                <p class="text-xs text-slate-500">{{ $order->outlet_name_snapshot }}</p>
                <p class="text-xs text-slate-500">{{ $order->outlet?->address ?? $profile?->business_address }}</p>
                <p class="text-xs text-slate-500 font-mono">WhatsApp: {{ $order->outlet?->whatsapp ?? $profile?->main_whatsapp }}</p>
            </div>

            <div class="sm:text-right space-y-1">
                <span class="text-xs font-bold uppercase tracking-widest text-[#EAB308] bg-[#0B2545] px-3 py-1 rounded-md inline-block">
                    INVOICE PESANAN
                </span>
                <h3 class="text-2xl font-extrabold text-[#0B2545] font-mono mt-2">{{ $order->order_code }}</h3>
                <p class="text-xs text-slate-500">Tanggal: {{ $order->ordered_at ? $order->ordered_at->format('d/m/Y H:i') : date('d/m/Y') }}</p>
                <p class="text-xs font-semibold text-slate-700">Status: <span class="uppercase">{{ $order->status }}</span></p>
            </div>
        </div>

        <!-- Customer & Delivery Info Grid -->
        <div class="grid grid-cols-2 gap-6 py-6 border-b border-stone-200 text-xs">
            <div>
                <span class="font-bold text-slate-400 uppercase tracking-wider block mb-1">Ditagihkan Kepada:</span>
                <p class="font-bold text-slate-900 text-sm">{{ $order->customer_name }}</p>
                <p class="text-slate-600 font-mono">{{ $order->customer_whatsapp }}</p>
                <p class="text-slate-600 mt-1 leading-relaxed">{{ $order->pickup_address }}</p>
            </div>

            <div>
                <span class="font-bold text-slate-400 uppercase tracking-wider block mb-1">Jadwal & Spesifikasi:</span>
                <p class="text-slate-700"><strong>Penjemputan:</strong> {{ $order->pickup_date->format('d M Y') }} ({{ $order->pickup_time }})</p>
                <p class="text-slate-700"><strong>Kecepatan:</strong> {{ ucfirst(str_replace('_', ' ', $order->speed_type)) }}</p>
                <p class="text-slate-700"><strong>Pengiriman:</strong> {{ $order->completion_action }}</p>
                @if ($order->notes)
                    <p class="text-slate-500 mt-1 italic">Catatan: {{ $order->notes }}</p>
                @endif
            </div>
        </div>

        <!-- Itemized Table -->
        <div class="py-6">
            <table class="w-full text-xs text-left">
                <thead>
                    <tr class="border-b-2 border-stone-300 font-bold text-slate-800 uppercase tracking-wider">
                        <th class="py-3">No</th>
                        <th class="py-3">Layanan / Item Cucian</th>
                        <th class="py-3 text-center">Jumlah</th>
                        <th class="py-3 text-right">Tarif Satuan</th>
                        <th class="py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @foreach ($order->items as $index => $item)
                        <tr>
                            <td class="py-3 text-slate-500 font-mono">{{ $index + 1 }}</td>
                            <td class="py-3 font-semibold text-slate-900">{{ $item->service_name_snapshot }}</td>
                            <td class="py-3 text-center font-mono">{{ $item->quantity }} {{ $item->unit }}</td>
                            <td class="py-3 text-right font-mono">{{ $item->formatted_unit_price }}</td>
                            <td class="py-3 text-right font-mono font-bold text-slate-900">{{ $item->formatted_subtotal }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-stone-300 font-bold text-slate-900">
                        <td colspan="4" class="py-4 text-right text-sm">TOTAL ESTIMASI PEMBAYARAN:</td>
                        <td class="py-4 text-right text-base text-[#0B2545] font-extrabold font-mono">
                            {{ $order->formatted_total }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Footer Notice & Signature -->
        <div class="pt-8 border-t border-stone-200 grid grid-cols-2 gap-6 text-xs text-slate-500">
            <div>
                <h5 class="font-bold text-slate-700 uppercase mb-1">Ketentuan Layanan NWlaundry:</h5>
                <ul class="list-disc list-inside space-y-1 text-[11px] leading-relaxed">
                    <li>Klaim cucian kurang bersih berlaku maksimal 1x24 jam sejak diterima.</li>
                    <li>Kami tidak bertanggung jawab atas barang berharga yang tertinggal dalam saku.</li>
                    <li>Pembayaran dapat dilakukan secara tunai atau QRIS saat kurir mengantar cucian.</li>
                </ul>
            </div>
            <div class="text-center flex flex-col justify-between">
                <span class="text-[11px] text-slate-400">Petugas / Kasir Outlet,</span>
                <div class="h-14"></div>
                <span class="font-bold text-slate-800 border-t border-stone-300 inline-block px-8 pt-1">
                    {{ $order->outlet_name_snapshot }}
                </span>
            </div>
        </div>

    </div>

    <script>
        window.addEventListener('pageshow', function (event) {
            const navEntries = window.performance && window.performance.getEntriesByType
                ? window.performance.getEntriesByType('navigation')
                : [];
            const isBackForward = event.persisted || (navEntries.length > 0 && navEntries[0].type === 'back_forward');
            if (isBackForward) {
                document.documentElement.style.visibility = 'hidden';
                window.location.reload();
            }
        });
    </script>
</body>
</html>
