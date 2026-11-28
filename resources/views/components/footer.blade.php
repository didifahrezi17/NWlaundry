@props(['profile' => null, 'outlets' => collect()])

@php
    $brandName = $profile?->brand_name ?? 'NW Express Laundry';
    $mainWa = $profile?->formatted_whatsapp ?? '6285274132311';
    $mainAddress = $profile?->business_address ?? 'Pekanbaru, Riau';
    $operatingHours = $profile?->operating_hours ?? 'Setiap hari: 08.00–21.00 WIB';
@endphp

<footer class="bg-[#071528] text-slate-300 pt-16 pb-12 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
            <!-- Brand & Slogan -->
            <div class="space-y-4">
                <a href="{{ route('home') }}#beranda" class="inline-block focus:outline-hidden">
                    <x-logo theme="dark" height="h-10" />
                </a>
                <p class="text-xs text-[#EAB308] font-bold">
                    BERSIH, RAPI, WANGI & CEPAT, KAMI SOLUSINYA!
                </p>
                <p class="text-xs text-slate-300 leading-relaxed">
                    NW Express Laundry menyediakan layanan pencucian pakaian dan berbagai kebutuhan laundry dengan mengutamakan kebersihan, kerapian, keharuman, serta pelayanan yang praktis. Kami Jemput, Kami Antar.
                </p>
                <div class="pt-2 text-xs text-slate-300 space-y-2">
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-[#0284C7] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>{{ $mainAddress }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#0284C7] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ $operatingHours }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#16A34A] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span class="font-mono text-[#16A34A] font-bold">Hotline Antar Jemput: 0852-7413-2311</span>
                    </div>
                </div>
            </div>

            <!-- Quick Navigation (Smooth Anchor Links) -->
            <div>
                <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Navigasi Cepat</h4>
                <ul class="space-y-2.5 text-xs text-slate-300">
                    <li><a href="#beranda" class="hover:text-[#EAB308] transition-colors">Beranda Utama</a></li>
                    <li><a href="#promo" class="hover:text-[#EAB308] transition-colors">Promo NW Express</a></li>
                    <li><a href="#layanan" class="hover:text-[#EAB308] transition-colors">Keunggulan & Layanan</a></li>
                    <li><a href="#harga" class="hover:text-[#EAB308] transition-colors">Daftar Harga & Kecepatan</a></li>
                    <li><a href="#outlet" class="hover:text-[#EAB308] transition-colors">Peta 6 Cabang Pekanbaru</a></li>
                    <li><a href="#pesan-laundry" class="hover:text-[#EAB308] transition-colors">Formulir Pesan Laundry</a></li>
                </ul>
            </div>

            <!-- 6 Outlets List -->
            <div>
                <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4">6 Cabang Outlet Pekanbaru</h4>
                <ul class="space-y-2.5 text-xs text-slate-300">
                    @forelse ($outlets as $out)
                        <li class="flex items-center justify-between">
                            <span class="truncate pr-2 font-medium">{{ $out->name }}</span>
                            <a href="https://wa.me/{{ $out->formatted_whatsapp }}" target="_blank" rel="noopener" class="text-[11px] text-[#16A34A] hover:underline shrink-0 font-mono font-bold">
                                WA
                            </a>
                        </li>
                    @empty
                        <li>NW Express Laundry — Srikandi</li>
                        <li>NW Express Laundry — Rambutan</li>
                        <li>NW Express Laundry — Kapau Sari</li>
                        <li>NW Express Laundry — Tengku Bey</li>
                        <li>NW Express Laundry — Melati Sukajadi</li>
                        <li>NW Express Laundry — Melati Indah</li>
                    @endforelse
                </ul>
            </div>

            <!-- Contact & Action (NO admin link) -->
            <div class="space-y-4">
                <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Layanan Antar Jemput</h4>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Gratis antar jemput hingga radius 4 km! Melayani penjemputan dan pengantaran se-Pekanbaru (S&K berlaku).
                </p>
                <a href="https://wa.me/{{ $mainWa }}?text=Halo%20NW%20Express%20Laundry,%20saya%20ingin%20memesan%20layanan%20antar%20jemput."
                   target="_blank"
                   rel="noopener"
                   class="inline-flex items-center gap-2 px-4 py-3 rounded-2xl bg-[#16A34A] hover:bg-[#15803D] active:scale-95 text-white font-bold text-xs transition-all shadow-md">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.99.54 1.777.818 2.796.819h.005c3.18 0 5.767-2.587 5.767-5.767.001-3.182-2.585-5.77-5.766-5.771zm3.393 8.163c-.144.405-.837.774-1.17.823-.312.045-.699.076-2.008-.466-1.503-.623-2.47-2.155-2.544-2.253-.075-.098-.616-.819-.616-1.562 0-.743.389-1.109.528-1.261.139-.153.303-.191.405-.191.102 0 .204.002.293.007.093.006.219-.036.342.261.128.307.436 1.066.474 1.144.038.077.064.168.013.268-.051.101-.077.164-.153.253-.076.089-.16.199-.229.267-.076.076-.156.158-.067.311.089.153.396.654.85 1.059.585.521 1.077.683 1.23.759.153.076.242.064.331-.039.09-.102.383-.446.485-.599.102-.153.204-.127.342-.077.139.051.884.417 1.036.493.153.076.255.114.293.178.038.064.038.371-.106.776z"/></svg>
                    <span>Hubungi Layanan Antar Jemput</span>
                </a>
            </div>
        </div>

        <!-- Bottom Copyright -->
        <div class="pt-8 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 gap-4">
            <p>&copy; {{ date('Y') }} {{ $brandName }} Pekanbaru. Hak Cipta Dilindungi.</p>
            <p class="text-slate-400">6 Cabang Outlet Pekanbaru &bull; Gratis Antar-Jemput (Radius {{ $profile?->pickup_radius ?? '4 km' }}) &bull; Setiap Hari 08.00–21.00 WIB</p>
        </div>
    </div>
</footer>

<!-- Single Floating WhatsApp Button -->
<aside aria-label="Kontak Cepat WhatsApp" class="fixed bottom-6 right-6 z-40 flex items-center group">
    <div class="hidden sm:block mr-3 px-3 py-1.5 bg-white text-[#0B1F3A] text-xs font-bold rounded-xl shadow-lg border border-slate-200 opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none">
        Chat Hotline Antar Jemput
    </div>
    <a href="https://wa.me/{{ $mainWa }}?text=Halo%20NW%20Express%20Laundry,%20saya%20ingin%20pesan%20layanan%20laundry%20antar-jemput."
       target="_blank"
       rel="noopener"
       class="w-14 h-14 rounded-full bg-[#16A34A] hover:bg-[#15803D] text-white flex items-center justify-center shadow-lg hover:shadow-2xl hover:scale-105 active:scale-95 transition-all duration-300 ring-4 ring-emerald-400/30"
       title="Hubungi Hotline Antar Jemput NW Express Laundry">
        <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.99.54 1.777.818 2.796.819h.005c3.18 0 5.767-2.587 5.767-5.767.001-3.182-2.585-5.77-5.766-5.771zm3.393 8.163c-.144.405-.837.774-1.17.823-.312.045-.699.076-2.008-.466-1.503-.623-2.47-2.155-2.544-2.253-.075-.098-.616-.819-.616-1.562 0-.743.389-1.109.528-1.261.139-.153.303-.191.405-.191.102 0 .204.002.293.007.093.006.219-.036.342.261.128.307.436 1.066.474 1.144.038.077.064.168.013.268-.051.101-.077.164-.153.253-.076.089-.16.199-.229.267-.076.076-.156.158-.067.311.089.153.396.654.85 1.059.585.521 1.077.683 1.23.759.153.076.242.064.331-.039.09-.102.383-.446.485-.599.102-.153.204-.127.342-.077.139.051.884.417 1.036.493.153.076.255.114.293.178.038.064.038.371-.106.776z"/></svg>
    </a>
</aside>
