@extends('layouts.app')

@section('title', 'Lokasi 6 Cabang Outlet - NW Express Laundry Pekanbaru')
@section('meta_description', 'Kunjungi atau hubungi 6 cabang outlet resmi NW Express Laundry di Pekanbaru. Layanan laundry bersih, rapi, wangi, cepat, dan gratis antar-jemput hingga radius 4 km.')

@section('content')
<div class="bg-[#FDFBF7] py-12 lg:py-16 border-b border-[#E7E5E4]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-[#0B2545] bg-[#0B2545]/10 px-3.5 py-1 rounded-full">
                Jaringan Outlet Resmi Pekanbaru
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#0F172A] mt-3">
                6 Cabang Outlet NW Express Laundry
            </h1>
            <p class="text-sm text-[#64748B] mt-2 leading-relaxed">
                BERSIH, RAPI, WANGI & CEPAT, KAMI SOLUSINYA! Seluruh cabang dilengkapi mesin industri, standar 1 customer 1 mesin, buka setiap hari pukul <strong>08.00–21.00 WIB</strong>, serta melayani <strong>Gratis Antar Jemput radius 4 km</strong>.
            </p>

            <!-- Hotline Antar Jemput Banner -->
            <div class="mt-6 inline-flex flex-wrap items-center justify-center gap-3 p-2 px-4 rounded-2xl bg-white border border-stone-200 shadow-sm text-xs text-slate-700">
                <span class="flex items-center gap-1.5 font-bold text-[#0B2545]">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    Hotline Antar Jemput: <span class="font-mono text-emerald-700">0852-7413-2311</span>
                </span>
                <span class="text-slate-300 hidden sm:inline">&bull;</span>
                <a href="https://wa.me/6285274132311?text=Halo%20NW%20Express%20Laundry,%20saya%20ingin%20memesan%20layanan%20antar%20jemput." target="_blank" rel="noopener" class="font-bold text-emerald-600 hover:text-emerald-700 underline">
                    Chat WhatsApp Sekarang &rarr;
                </a>
            </div>
        </div>

        <!-- Interactive Map Container -->
        <div class="rounded-3xl overflow-hidden border-2 border-stone-200 shadow-xl bg-stone-100 relative mb-12">
            <div id="nwDedicatedOutletsMap" class="w-full h-[450px] sm:h-[520px] z-10"></div>
            <div class="absolute bottom-4 left-4 z-20 glass-panel px-4 py-2.5 rounded-xl shadow-md text-xs font-semibold text-slate-700 flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-[#0B2545] border-2 border-[#EAB308]"></span>
                <span>Peta 6 Cabang NW Express Laundry di Kota Pekanbaru</span>
            </div>
        </div>

        <!-- 6 Outlet Cards Grid -->
        <div class="mb-16">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <h2 class="text-xl font-bold text-[#0F172A] flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#EAB308]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span>Daftar 6 Cabang & Kontak Resmi</span>
                </h2>
                <span class="text-xs text-slate-500 font-medium">
                    Semua outlet buka setiap hari 08.00–21.00 WIB
                </span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($outlets as $outlet)
                    <x-outlet-card :outlet="$outlet" />
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    const dedicatedOutlets = @json($outlets);

    document.addEventListener('DOMContentLoaded', () => {
        const mapEl = document.getElementById('nwDedicatedOutletsMap');
        if (mapEl && typeof L !== 'undefined') {
            const map = L.map('nwDedicatedOutletsMap', {
                scrollWheelZoom: false
            });

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            const bounds = [];

            const customIcon = L.divIcon({
                className: 'custom-pin-marker',
                html: `<div style="background-color: #0B2545; width: 34px; height: 34px; border-radius: 50%; border: 3px solid #EAB308; display: flex; align-items: center; justify-content: center; color: white; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
                        <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                       </div>`,
                iconSize: [34, 34],
                iconAnchor: [17, 17],
                popupAnchor: [0, -20]
            });

            dedicatedOutlets.forEach(outlet => {
                if (outlet.latitude && outlet.longitude) {
                    const latLng = [outlet.latitude, outlet.longitude];
                    bounds.push(latLng);

                    const directionsUrl = outlet.directions_url || `https://www.google.com/maps/dir/?api=1&destination=${outlet.latitude},${outlet.longitude}`;
                    const waNum = outlet.whatsapp.replace(/[^0-9]/g, '').replace(/^0/, '62');
                    const waUrl = `https://wa.me/${waNum}?text=Halo%20${encodeURIComponent(outlet.name)},%20saya%20ingin%20bertanya%20layanan%20laundry.`;

                    const popupContent = `
                        <div style="font-family: 'Plus Jakarta Sans', sans-serif; width: 260px; padding: 14px;">
                            <span style="background: #EAB308; color: #0F172A; font-size: 9px; font-weight: 800; padding: 2px 6px; border-radius: 4px; text-transform: uppercase;">Outlet Resmi</span>
                            <h4 style="font-size: 14px; font-weight: 800; color: #0B2545; margin: 6px 0 4px 0;">${outlet.name}</h4>
                            <p style="font-size: 11px; color: #64748B; margin: 0 0 6px 0; line-height: 1.4;">${outlet.address}</p>
                            <div style="font-size: 11px; color: #0F172A; font-weight: 600; margin-bottom: 10px;">🕒 ${outlet.opening_hours}</div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 6px;">
                                <a href="${waUrl}" target="_blank" rel="noopener" style="display: flex; align-items: center; justify-content: center; background: #15803D; color: white; padding: 6px 8px; border-radius: 8px; font-size: 11px; font-weight: 700; text-decoration: none;">Chat WA</a>
                                <a href="${directionsUrl}" target="_blank" rel="noopener" style="display: flex; align-items: center; justify-content: center; background: #0B2545; color: white; padding: 6px 8px; border-radius: 8px; font-size: 11px; font-weight: 700; text-decoration: none;">Rute Peta</a>
                            </div>
                        </div>
                    `;

                    L.marker(latLng, { icon: customIcon })
                        .addTo(map)
                        .bindPopup(popupContent);
                }
            });

            if (bounds.length > 0) {
                map.fitBounds(bounds, { padding: [50, 50], maxZoom: 15 });
            }
        }
    });
</script>
@endpush
