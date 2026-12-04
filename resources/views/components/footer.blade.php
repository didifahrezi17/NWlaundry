@props(['profile' => null, 'outlets' => collect()])

@php
    $brandName = $profile?->brand_name ?? 'NW Express Laundry';
    $mainWa = $profile?->formatted_whatsapp ?? '6285274132311';
    $mainAddress = $profile?->business_address ?? 'Pekanbaru, Riau';
    $operatingHours = $profile?->operating_hours ?? 'Setiap hari: 08.00-21.00 WIB';
    $isHome = request()->routeIs('home');
@endphp

<footer class="bg-[#071528] text-slate-300 pt-16 pb-10 border-t border-slate-800">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 mb-12">
            <!-- Brand & Info -->
            <div class="lg:col-span-5 space-y-4">
                <a href="{{ $isHome ? '#beranda' : route('home') }}" class="inline-block rounded-lg">
                    <x-logo theme="dark" height="h-10" />
                </a>
                <p class="text-sm text-slate-300 leading-relaxed max-w-md">
                    NW Express Laundry menyediakan layanan pencucian pakaian dan perlengkapan rumah tangga dengan standar bersih, rapi, wangi, serta antar-jemput praktis di Pekanbaru.
                </p>
                <div class="pt-1 text-xs text-slate-300 space-y-2">
                    <div class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>{{ $mainAddress }}</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ $operatingHours }}</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span class="font-mono text-emerald-400 font-semibold">Hotline Antar Jemput: 0852-7413-2311</span>
                    </div>
                </div>

                <!-- Media Sosial -->
                <div class="pt-2 flex items-center gap-2.5">
                    <span class="text-xs text-slate-400 font-medium">Ikuti kami:</span>
                    <a href="https://www.instagram.com/nwmartpekanbaru"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors"
                       title="Instagram @nwmartpekanbaru"
                       aria-label="Instagram NW Express Laundry">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                    <a href="https://www.tiktok.com/@nwmart.pekanbaru"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors"
                       title="TikTok @nwmart.pekanbaru"
                       aria-label="TikTok NW Express Laundry">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1.04-.1z"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Navigasi -->
            <div class="lg:col-span-2">
                <h4 class="text-sm font-bold text-white mb-4">Navigasi</h4>
                <ul class="space-y-2.5 text-xs text-slate-300">
                    <li><a href="{{ $isHome ? '#beranda' : route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="{{ $isHome ? '#promo' : route('home') . '#promo' }}" class="hover:text-white transition-colors">Promo</a></li>
                    <li><a href="{{ $isHome ? '#layanan' : route('services.index') }}" class="hover:text-white transition-colors">Layanan</a></li>
                    <li><a href="{{ $isHome ? '#harga' : route('home') . '#harga' }}" class="hover:text-white transition-colors">Daftar Harga</a></li>
                    <li><a href="{{ $isHome ? '#outlet' : route('outlets.index') }}" class="hover:text-white transition-colors">Lokasi Outlet</a></li>
                    <li><a href="{{ $isHome ? '#pesan-laundry' : route('home') . '#pesan-laundry' }}" class="hover:text-white transition-colors">Pesan Laundry</a></li>
                </ul>
            </div>

            <!-- 6 Cabang Outlet -->
            <div class="lg:col-span-5 space-y-4">
                <h4 class="text-sm font-bold text-white">6 Cabang Outlet Pekanbaru</h4>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2.5 text-xs text-slate-300">
                    @forelse ($outlets as $out)
                        <li class="flex items-center justify-between gap-2 pb-2 border-b border-slate-800/80">
                            <span class="truncate font-medium">{{ $out->name }}</span>
                            <a href="https://wa.me/{{ $out->formatted_whatsapp }}" target="_blank" rel="noopener" class="text-xs text-emerald-400 hover:underline shrink-0 font-mono font-semibold">
                                WA
                            </a>
                        </li>
                    @empty
                        <li>NW Express Laundry - Srikandi</li>
                        <li>NW Express Laundry - Rambutan</li>
                        <li>NW Express Laundry - Kapau Sari</li>
                        <li>NW Express Laundry - Tengku Bey</li>
                        <li>NW Express Laundry - Melati Sukajadi</li>
                        <li>NW Express Laundry - Melati Indah</li>
                    @endforelse
                </ul>

                <div class="pt-2">
                    <a href="https://wa.me/{{ $mainWa }}?text=Halo%20NW%20Express%20Laundry,%20saya%20ingin%20memesan%20layanan%20antar%20jemput."
                       target="_blank"
                       rel="noopener"
                       class="inline-flex items-center justify-center gap-2 px-5 min-h-[44px] rounded-xl bg-[#15803D] hover:bg-[#166534] text-white font-semibold text-xs transition-colors">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.99.54 1.777.818 2.796.819h.005c3.18 0 5.767-2.587 5.767-5.767.001-3.182-2.585-5.77-5.766-5.771zm3.393 8.163c-.144.405-.837.774-1.17.823-.312.045-.699.076-2.008-.466-1.503-.623-2.47-2.155-2.544-2.253-.075-.098-.616-.819-.616-1.562 0-.743.389-1.109.528-1.261.139-.153.303-.191.405-.191.102 0 .204.002.293.007.093.006.219-.036.342.261.128.307.436 1.066.474 1.144.038.077.064.168.013.268-.051.101-.077.164-.153.253-.076.089-.16.199-.229.267-.076.076-.156.158-.067.311.089.153.396.654.85 1.059.585.521 1.077.683 1.23.759.153.076.242.064.331-.039.09-.102.383-.446.485-.599.102-.153.204-.127.342-.077.139.051.884.417 1.036.493.153.076.255.114.293.178.038.064.038.371-.106.776z"/></svg>
                        <span>Hubungi Hotline Antar Jemput</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 gap-3">
            <p>&copy; {{ date('Y') }} {{ $brandName }} Pekanbaru. Hak Cipta Dilindungi.</p>
            <p>6 Cabang Outlet Pekanbaru &bull; Gratis Antar-Jemput Radius {{ $profile?->pickup_radius ?? '4 km' }} &bull; 08.00-21.00 WIB</p>
        </div>
    </div>
</footer>

<!-- Floating WhatsApp Contact Button -->
<aside aria-label="Kontak Cepat WhatsApp" class="fixed bottom-6 right-6 z-40">
    <a href="https://wa.me/{{ $mainWa }}?text=Halo%20NW%20Express%20Laundry,%20saya%20ingin%20pesan%20layanan%20laundry%20antar-jemput."
       target="_blank"
       rel="noopener"
       class="w-14 h-14 rounded-full bg-[#15803D] hover:bg-[#166534] text-white flex items-center justify-center shadow-lg transition-colors"
       aria-label="Hubungi Hotline Antar Jemput NW Express Laundry lewat WhatsApp"
       title="Chat Hotline Antar Jemput NW Express Laundry">
        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.99.54 1.777.818 2.796.819h.005c3.18 0 5.767-2.587 5.767-5.767.001-3.182-2.585-5.77-5.766-5.771zm3.393 8.163c-.144.405-.837.774-1.17.823-.312.045-.699.076-2.008-.466-1.503-.623-2.47-2.155-2.544-2.253-.075-.098-.616-.819-.616-1.562 0-.743.389-1.109.528-1.261.139-.153.303-.191.405-.191.102 0 .204.002.293.007.093.006.219-.036.342.261.128.307.436 1.066.474 1.144.038.077.064.168.013.268-.051.101-.077.164-.153.253-.076.089-.16.199-.229.267-.076.076-.156.158-.067.311.089.153.396.654.85 1.059.585.521 1.077.683 1.23.759.153.076.242.064.331-.039.09-.102.383-.446.485-.599.102-.153.204-.127.342-.077.139.051.884.417 1.036.493.153.076.255.114.293.178.038.064.038.371-.106.776z"/></svg>
    </a>
</aside>
