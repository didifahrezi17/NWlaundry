@extends('layouts.app')

@section('title', ($profile->brand_name ?? 'NW Express Laundry') . ' - Bersih, Rapi, Wangi & Cepat, Kami Solusinya!')

@section('content')

    @php
        $srvDaily = $allActiveServices->first(fn($s) => str_contains(strtolower($s->name), 'kiloan')) ?? $allActiveServices->firstWhere('id', 1);
        $srvPremium = $allActiveServices->first(fn($s) => str_contains(strtolower($s->name), 'satuan')) ?? $allActiveServices->firstWhere('id', 2);
        $srvHousehold = $allActiveServices->first(fn($s) => str_contains(strtolower($s->name), 'bedding') || str_contains(strtolower($s->name), 'home')) ?? $allActiveServices->firstWhere('id', 3);
    @endphp

    <!-- ============================================================== -->
    <!-- 1. HERO SECTION (#beranda) - Architectural Split Editorial     -->
    <!-- ============================================================== -->
    <section id="beranda" class="scroll-mt-20 bg-[#0B1F3A] text-white pt-10 pb-16 lg:pt-16 lg:pb-24 border-b border-slate-800">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                <!-- Kolom Kiri: Copy & Aksi Utama -->
                <div class="lg:col-span-6 space-y-6 reveal-on-scroll">
                    <div class="space-y-3">
                        <p class="text-xs sm:text-sm font-medium text-slate-300">
                            Layanan Laundry Antar-Jemput &middot; 6 Cabang Resmi Pekanbaru
                        </p>
                        <h1 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold text-white leading-[1.12] tracking-tight">
                            Bersih, Rapi, Wangi &amp; Cepat untuk Aktivitas Harian Anda.
                        </h1>
                    </div>

                    <div class="space-y-2.5 max-w-lg">
                        <p class="text-base font-semibold text-white">
                            Kami jemput ke lokasi, kami antar kembali tepat waktu.
                        </p>
                        <p class="text-sm sm:text-[15px] text-slate-300 leading-relaxed">
                            {{ $profile->hero_subtitle ?? 'NW Express Laundry menyediakan layanan pencucian pakaian dan perlengkapan rumah tangga dengan mengutamakan kebersihan, kerapian, keharuman, serta pelayanan praktis antar-jemput di 6 cabang resmi Pekanbaru.' }}
                        </p>
                    </div>

                    <!-- Baris CTA -->
                    <div class="pt-1 flex flex-wrap items-center gap-3">
                        <button type="button"
                                onclick="openOrderModal()"
                                class="inline-flex items-center justify-center gap-2 px-6 min-h-[48px] rounded-xl bg-[#EAB308] hover:bg-[#FACC15] active:scale-[0.99] text-[#0B1F3A] font-bold text-sm transition-colors">
                            <svg class="w-4 h-4 text-[#0B1F3A]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            <span>Pesan Antar Jemput</span>
                        </button>

                        <a href="#harga"
                           class="inline-flex items-center justify-center px-5 min-h-[48px] rounded-xl border border-white/25 hover:bg-white/10 text-white font-semibold text-sm transition-colors">
                            Lihat Daftar Harga
                        </a>
                    </div>

                    <!-- Pilar Operasional Terstruktur -->
                    <dl class="pt-6 border-t border-white/10 grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
                        <div>
                            <dt class="text-xs font-medium text-slate-400">Jam Operasional</dt>
                            <dd class="mt-1 text-sm font-bold text-white font-mono font-tabular">
                                08.00-21.00 WIB
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-slate-400">Antar Jemput Gratis</dt>
                            <dd class="mt-1 text-sm font-bold text-white font-mono font-tabular">
                                Radius s/d 4 km
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-slate-400">Standar Higienitas</dt>
                            <dd class="mt-1 text-sm font-bold text-white">
                                1 Mesin 1 Pelanggan
                            </dd>
                        </div>
                    </dl>
                </div>

                <!-- Kolom Kanan: Media Card Arsitektural -->
                <div class="lg:col-span-6 reveal-on-scroll stagger-2">
                    <div class="rounded-2xl overflow-hidden border border-white/15 bg-[#0F2747]">
                        <div class="relative overflow-hidden">
                            <img src="{{ asset('images/hero-handuk.jpg') }}"
                                 alt="Tumpukan handuk katun putih dan krem bersih serta rapi hasil cucian NW Express Laundry"
                                 width="1200"
                                 height="800"
                                 fetchpriority="high"
                                 class="w-full h-[280px] sm:h-[360px] lg:h-[400px] object-cover object-center">
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0B1F3A]/45 via-transparent to-transparent" aria-hidden="true"></div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-white/10 border-t border-white/10">
                            <div class="px-5 py-4">
                                <p class="text-xs text-slate-400">Pilihan Kecepatan</p>
                                <p class="text-sm font-bold text-white mt-0.5">Reguler 3 Hari s/d Quick 3 Jam</p>
                            </div>
                            <div class="px-5 py-4">
                                <p class="text-xs text-slate-400">Jangkauan Layanan</p>
                                <p class="text-sm font-bold text-white mt-0.5">6 Cabang Resmi di Pekanbaru</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- ============================================================== -->
    <!-- 2. PROMO & STANDAR LAYANAN (#promo) - Latar Putih (#FFFFFF)    -->
    <!-- ============================================================== -->
    <section id="promo" class="scroll-mt-20 py-16 lg:py-24 bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16 lg:space-y-20">

            <!-- Bagian Promo Spesial (Header rata kiri) -->
            <div class="space-y-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 reveal-on-scroll">
                    <div class="max-w-xl">
                        <p class="text-xs font-semibold text-slate-500 mb-1.5">
                            Promo NW Express Laundry
                        </p>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] tracking-tight">
                            Penawaran Spesial &amp; Promo Hemat
                        </h2>
                    </div>
                    <p class="text-sm text-slate-600 max-w-md md:text-right leading-relaxed">
                        Berlaku di seluruh cabang NW Express Laundry Pekanbaru untuk pencucian harian maupun bed cover keluarga.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse ($promos as $promo)
                        <article class="bg-[#F8FAFC] rounded-2xl border border-slate-200 p-6 sm:p-7 flex flex-col justify-between reveal-on-scroll stagger-1">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-xs text-slate-500 font-medium mb-3">
                                    <span>{{ $promo->badge ?? 'Promo Spesial' }}</span>
                                    <span>Pekanbaru</span>
                                </div>
                                <h3 class="text-xl font-bold text-[#0B1F3A] leading-snug mb-2">
                                    {{ $promo->title }}
                                </h3>
                                <p class="text-sm font-semibold text-[#0B1F3A] mb-2.5">
                                    {{ $promo->highlight_text }}
                                </p>
                                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                                    {{ $promo->description }}
                                </p>
                                @if($promo->terms)
                                    <p class="text-xs text-slate-500 mb-5">
                                        Ketentuan: {{ $promo->terms }}
                                    </p>
                                @endif
                            </div>

                            <div class="pt-4 border-t border-slate-200">
                                <button type="button"
                                        onclick="openOrderModal()"
                                        class="w-full min-h-[44px] rounded-xl bg-[#0B1F3A] hover:bg-[#132E54] text-white font-semibold text-sm transition-colors">
                                    Ambil Promo Ini
                                </button>
                            </div>
                        </article>
                    @empty
                        <article class="bg-[#F8FAFC] rounded-2xl border border-slate-200 p-6 sm:p-7 flex flex-col justify-between reveal-on-scroll stagger-1">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-xs text-slate-500 font-medium mb-3">
                                    <span>Promo Bed Cover</span>
                                    <span>Semua Outlet</span>
                                </div>
                                <h3 class="text-xl font-bold text-[#0B1F3A] leading-snug mb-2">
                                    Cuci 2 Bed Cover GRATIS 1 Bed Cover
                                </h3>
                                <p class="text-sm font-semibold text-[#0B1F3A] mb-2.5">
                                    Bawa 3 Bayar 2 untuk Semua Ukuran Bed Cover
                                </p>
                                <p class="text-sm text-slate-600 leading-relaxed mb-5">
                                    Nikmati kebersihan dan keharuman bed cover keluarga dengan penawaran gratis 1 bed cover setiap pencucian 2 unit.
                                </p>
                            </div>
                            <div class="pt-4 border-t border-slate-200">
                                <button type="button"
                                        onclick="openOrderModal()"
                                        class="w-full min-h-[44px] rounded-xl bg-[#0B1F3A] hover:bg-[#132E54] text-white font-semibold text-sm transition-colors">
                                    Ambil Promo Ini
                                </button>
                            </div>
                        </article>

                        <article class="bg-[#F8FAFC] rounded-2xl border border-slate-200 p-6 sm:p-7 flex flex-col justify-between reveal-on-scroll stagger-2">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-xs text-slate-500 font-medium mb-3">
                                    <span>Promo Cuci Komplit</span>
                                    <span>Non-Member</span>
                                </div>
                                <h3 class="text-xl font-bold text-[#0B1F3A] leading-snug mb-2">
                                    Cuci Komplit 10 KG GRATIS 1 KG
                                </h3>
                                <p class="text-sm font-semibold text-[#0B1F3A] mb-2.5">
                                    Dapatkan Gratis 1 KG Cucian Kiloan Komplit
                                </p>
                                <p class="text-sm text-slate-600 leading-relaxed mb-5">
                                    Khusus pelanggan non-member untuk pencucian pakaian komplit minimal 10 kilogram di seluruh cabang NW Express Laundry.
                                </p>
                            </div>
                            <div class="pt-4 border-t border-slate-200">
                                <button type="button"
                                        onclick="openOrderModal()"
                                        class="w-full min-h-[44px] rounded-xl bg-[#0B1F3A] hover:bg-[#132E54] text-white font-semibold text-sm transition-colors">
                                    Ambil Promo Ini
                                </button>
                            </div>
                        </article>
                    @endforelse
                </div>
            </div>

            <!-- Standar Kualitas (Komposisi Asimetris 4 + 8 Kolom) -->
            <div class="pt-14 border-t border-slate-200 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                <div class="lg:col-span-4 space-y-4 reveal-on-scroll">
                    <p class="text-xs font-semibold text-slate-500">
                        Keunggulan Kami
                    </p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] tracking-tight leading-snug">
                        Standar Kualitas di Setiap Cabang
                    </h2>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Setiap cucian melalui pengecekan awal, diproses di mesin terpisah per pelanggan, dan ditimbang secara transparan.
                    </p>
                </div>

                <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- 01 -->
                    <div class="bg-[#F8FAFC] p-6 rounded-2xl border border-slate-200 flex flex-col justify-between reveal-on-scroll stagger-1">
                        <div>
                            <span class="font-mono text-xs font-semibold text-slate-400">01</span>
                            <h3 class="text-base font-bold text-[#0B1F3A] mt-2 mb-2">Mulai Rp5.000/kg</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Tarif cuci kiloan transparan untuk pakaian harian dengan deterjen higienis dan pewangi tahan lama.
                            </p>
                        </div>
                        <p class="mt-4 pt-3 border-t border-slate-200 text-xs font-medium text-slate-700">
                            Timbang akurat dan seragam di semua cabang
                        </p>
                    </div>

                    <!-- 02 (Highlight Navy) -->
                    <div class="bg-[#0B1F3A] text-white p-6 rounded-2xl border border-slate-800 flex flex-col justify-between reveal-on-scroll stagger-2">
                        <div>
                            <span class="font-mono text-xs font-semibold text-[#EAB308]">02</span>
                            <h3 class="text-base font-bold text-white mt-2 mb-2">Quick 3 Jam</h3>
                            <p class="text-sm text-slate-300 leading-relaxed">
                                Solusi pakaian mendesak selesai rapi dan wangi dalam 3 jam kerja, siap pakai tepat waktu.
                            </p>
                        </div>
                        <p class="mt-4 pt-3 border-t border-white/15 text-xs font-semibold text-[#EAB308]">
                            Layanan tercepat untuk kebutuhan mendesak
                        </p>
                    </div>

                    <!-- 03 -->
                    <div class="bg-[#F8FAFC] p-6 rounded-2xl border border-slate-200 flex flex-col justify-between reveal-on-scroll stagger-3">
                        <div>
                            <span class="font-mono text-xs font-semibold text-slate-400">03</span>
                            <h3 class="text-base font-bold text-[#0B1F3A] mt-2 mb-2">Gratis Antar-Jemput</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Bebas ongkir antar-jemput hingga radius 4 km dari cabang terdekat cukup lewat formulir web atau WhatsApp.
                            </p>
                        </div>
                        <p class="mt-4 pt-3 border-t border-slate-200 text-xs font-medium text-slate-700">
                            Menjangkau 6 area utama Pekanbaru
                        </p>
                    </div>

                    <!-- 04 -->
                    <div class="bg-[#F8FAFC] p-6 rounded-2xl border border-slate-200 flex flex-col justify-between reveal-on-scroll stagger-4">
                        <div>
                            <span class="font-mono text-xs font-semibold text-slate-400">04</span>
                            <h3 class="text-base font-bold text-[#0B1F3A] mt-2 mb-2">1 Mesin 1 Pelanggan</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Pakaian Anda tidak pernah dicampur dengan pelanggan lain sehingga higienis, bersih, dan bebas tertukar.
                            </p>
                        </div>
                        <p class="mt-4 pt-3 border-t border-slate-200 text-xs font-medium text-slate-700">
                            Proses terpisah untuk setiap pesanan
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </section>


    <!-- ============================================================== -->
    <!-- 3. KATALOG 3 LAYANAN (#layanan) - Latar Abu (#F8FAFC)          -->
    <!-- ============================================================== -->
    <section id="layanan" class="scroll-mt-20 py-16 lg:py-24 bg-[#F8FAFC] border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 reveal-on-scroll">
                <div class="max-w-xl">
                    <p class="text-xs font-semibold text-slate-500 mb-1.5">
                        Katalog Layanan
                    </p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] tracking-tight">
                        Layanan Pencucian Profesional
                    </h2>
                    <p class="text-sm text-slate-600 mt-2">
                        Dari pakaian harian keluarga hingga perawatan khusus jas, gaun, dan perlengkapan tidur.
                    </p>
                </div>
                <a href="{{ route('services.index') }}"
                   class="inline-flex items-center justify-center px-4 min-h-[44px] rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-xs sm:text-sm font-semibold text-[#0B1F3A] transition-colors shrink-0">
                    Lihat Katalog Lengkap
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Kartu 1: Daily Kiloan -->
                <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col justify-between reveal-on-scroll stagger-1">
                    <div>
                        <div class="h-48 w-full bg-slate-100 overflow-hidden">
                            @if($srvDaily?->image_url)
                                <img src="{{ $srvDaily->image_url }}" alt="Daily Kiloan" width="600" height="360" loading="lazy" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-[#0B1F3A] flex flex-col items-center justify-center p-5 text-center select-none">
                                    <svg class="w-8 h-8 mb-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <rect x="3" y="3" width="18" height="18" rx="3" stroke-width="1.8" stroke="#FFFFFF"/>
                                        <circle cx="12" cy="13" r="5" stroke-width="1.8" stroke="#EAB308"/>
                                        <circle cx="12" cy="13" r="2.2" stroke-width="1.5" stroke="#EAB308"/>
                                    </svg>
                                    <span class="text-sm font-bold text-white">Daily Kiloan</span>
                                    <span class="text-xs text-slate-300 mt-0.5">Pakaian harian keluarga</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-6 space-y-2.5">
                            <div class="flex items-baseline justify-between gap-2">
                                <h3 class="font-bold text-[#0B1F3A] text-lg">Daily Kiloan</h3>
                                <span class="text-xs font-mono font-semibold text-slate-500">/kg</span>
                            </div>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Cuci kering lipat dan cuci kering setrika untuk pakaian harian dengan mesin terpisah, deterjen higienis, dan pelembut tahan lama.
                            </p>
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-2">
                        <button type="button"
                                onclick="openOrderModal(null, 'Daily Kiloan')"
                                class="w-full min-h-[44px] rounded-xl bg-[#0B1F3A] hover:bg-[#132E54] text-white font-semibold text-sm transition-colors">
                            Pilih Layanan
                        </button>
                    </div>
                </article>

                <!-- Kartu 2: Premium Satuan -->
                <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col justify-between reveal-on-scroll stagger-2">
                    <div>
                        <div class="h-48 w-full bg-slate-100 overflow-hidden">
                            @if($srvPremium?->image_url)
                                <img src="{{ $srvPremium->image_url }}" alt="Premium Satuan" width="600" height="360" loading="lazy" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-[#0B1F3A] flex flex-col items-center justify-center p-5 text-center select-none">
                                    <svg class="w-8 h-8 mb-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" stroke="#FFFFFF" d="M12 4a2 2 0 100-4 2 2 0 000 4v2m-8 6l8-4 8 4-8 12-8-12z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" stroke="#EAB308" d="M12 13v7"/>
                                    </svg>
                                    <span class="text-sm font-bold text-white">Premium Satuan</span>
                                    <span class="text-xs text-slate-300 mt-0.5">Jas, kemeja, gamis, dan gaun</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-6 space-y-2.5">
                            <div class="flex items-baseline justify-between gap-2">
                                <h3 class="font-bold text-[#0B1F3A] text-lg">Premium Satuan</h3>
                                <span class="text-xs font-mono font-semibold text-slate-500">/pcs</span>
                            </div>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Perawatan wet clean individual per potong untuk kemeja, jas, blazer, gamis, gaun pesta, jaket, dan bahan khusus dengan steam uap presisi.
                            </p>
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-2">
                        <button type="button"
                                onclick="openOrderModal(null, 'Premium Satuan')"
                                class="w-full min-h-[44px] rounded-xl bg-[#0B1F3A] hover:bg-[#132E54] text-white font-semibold text-sm transition-colors">
                            Pilih Layanan
                        </button>
                    </div>
                </article>

                <!-- Kartu 3: Home & Bedding -->
                <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col justify-between reveal-on-scroll stagger-3">
                    <div>
                        <div class="h-48 w-full bg-slate-100 overflow-hidden">
                            @if($srvHousehold?->image_url)
                                <img src="{{ $srvHousehold->image_url }}" alt="Home & Bedding" width="600" height="360" loading="lazy" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-[#0B1F3A] flex flex-col items-center justify-center p-5 text-center select-none">
                                    <svg class="w-8 h-8 mb-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" stroke="#FFFFFF" d="M3 10V7a2 2 0 012-2h14a2 2 0 012 2v3M3 10v9m18-9v9M3 14h18"/>
                                        <rect x="5" y="8" width="5" height="4" rx="1" stroke-width="1.5" stroke="#EAB308"/>
                                        <rect x="14" y="8" width="5" height="4" rx="1" stroke-width="1.5" stroke="#EAB308"/>
                                    </svg>
                                    <span class="text-sm font-bold text-white">Home &amp; Bedding</span>
                                    <span class="text-xs text-slate-300 mt-0.5">Bed cover, sprei, gorden, dan karpet</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-6 space-y-2.5">
                            <div class="flex items-baseline justify-between gap-2">
                                <h3 class="font-bold text-[#0B1F3A] text-lg">Home &amp; Bedding</h3>
                                <span class="text-xs font-mono font-semibold text-slate-500">/pcs &amp; m&sup2;</span>
                            </div>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Pencucian higienis untuk bed cover semua ukuran, sprei set, selimut tebal, gorden, dan karpet dengan mesin kapasitas besar.
                            </p>
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-2">
                        <button type="button"
                                onclick="openOrderModal(null, 'Home & Bedding')"
                                class="w-full min-h-[44px] rounded-xl bg-[#0B1F3A] hover:bg-[#132E54] text-white font-semibold text-sm transition-colors">
                            Pilih Layanan
                        </button>
                    </div>
                </article>
            </div>
        </div>
    </section>


    <!-- ============================================================== -->
    <!-- 4. SECTION TAB HARGA (#harga) - Split 2 Kolom (5 + 7)          -->
    <!-- ============================================================== -->
    <section id="harga"
             class="scroll-mt-20 py-16 lg:py-24 bg-white border-b border-slate-200"
             x-data="{
                activeCategory: 'kiloan',
                activeSpeed: 'reguler',
                prices: {
                    kiloan: {
                        reguler: [
                            { name: 'Cuci Kering Lipat', price: 'Rp5.000/kg' },
                            { name: 'Cuci Kering Gosok', price: 'Rp8.000/kg' },
                            { name: 'Setrika Kiloan', price: 'Rp5.000/kg' }
                        ],
                        one_day: [
                            { name: 'Cuci Kering Lipat', price: 'Rp8.000/kg' },
                            { name: 'Cuci Kering Gosok', price: 'Rp11.000/kg' },
                            { name: 'Setrika Kiloan', price: 'Rp8.000/kg' }
                        ],
                        express: [
                            { name: 'Cuci Kering Lipat', price: 'Rp12.000/kg' },
                            { name: 'Cuci Kering Gosok', price: 'Rp15.000/kg' },
                            { name: 'Setrika Kiloan', price: 'Rp11.000/kg' }
                        ],
                        quick: [
                            { name: 'Cuci Kering Lipat', price: 'Rp16.000/kg' },
                            { name: 'Cuci Kering Gosok', price: 'Rp20.000/kg' },
                            { name: 'Setrika Kiloan', price: 'Rp15.000/kg' }
                        ]
                    },
                    satuan: {
                        reguler: [
                            { name: 'Kemeja / Kaos', price: 'Rp15.000/pcs' },
                            { name: 'Jas / Blazer', price: 'Rp35.000/pcs' },
                            { name: 'Gaun / Dress', price: 'Rp40.000/pcs' },
                            { name: 'Jaket / Hoodie', price: 'Rp25.000/pcs' }
                        ],
                        one_day: [
                            { name: 'Kemeja / Kaos', price: 'Rp22.000/pcs' },
                            { name: 'Jas / Blazer', price: 'Rp50.000/pcs' },
                            { name: 'Gaun / Dress', price: 'Rp60.000/pcs' },
                            { name: 'Jaket / Hoodie', price: 'Rp35.000/pcs' }
                        ],
                        express: [
                            { name: 'Kemeja / Kaos', price: 'Rp30.000/pcs' },
                            { name: 'Jas / Blazer', price: 'Rp70.000/pcs' },
                            { name: 'Gaun / Dress', price: 'Rp80.000/pcs' },
                            { name: 'Jaket / Hoodie', price: 'Rp50.000/pcs' }
                        ],
                        quick: [
                            { name: 'Kemeja / Kaos', price: 'Rp40.000/pcs' },
                            { name: 'Jas / Blazer', price: 'Rp90.000/pcs' },
                            { name: 'Gaun / Dress', price: 'Rp100.000/pcs' },
                            { name: 'Jaket / Hoodie', price: 'Rp65.000/pcs' }
                        ]
                    },
                    households: {
                        reguler: [
                            { name: 'Bed Cover Sedang', price: 'Rp25.000/pcs' },
                            { name: 'Bed Cover Besar (King)', price: 'Rp35.000/pcs' },
                            { name: 'Sprei Set & Selimut Tebal', price: 'Rp20.000/pcs' },
                            { name: 'Gorden & Karpet', price: 'Rp15.000/m2' }
                        ],
                        one_day: [
                            { name: 'Bed Cover Sedang', price: 'Rp35.000/pcs' },
                            { name: 'Bed Cover Besar (King)', price: 'Rp45.000/pcs' },
                            { name: 'Sprei Set & Selimut Tebal', price: 'Rp30.000/pcs' },
                            { name: 'Gorden & Karpet', price: 'Rp25.000/m2' }
                        ],
                        express: [
                            { name: 'Bed Cover Sedang', price: 'Rp45.000/pcs' },
                            { name: 'Bed Cover Besar (King)', price: 'Rp60.000/pcs' },
                            { name: 'Sprei Set & Selimut Tebal', price: 'Rp40.000/pcs' },
                            { name: 'Gorden & Karpet', price: 'Rp35.000/m2' }
                        ],
                        quick: [
                            { name: 'Bed Cover Sedang', price: 'Rp60.000/pcs' },
                            { name: 'Bed Cover Besar (King)', price: 'Rp80.000/pcs' },
                            { name: 'Sprei Set & Selimut Tebal', price: 'Rp50.000/pcs' },
                            { name: 'Gorden & Karpet', price: 'Rp45.000/m2' }
                        ]
                    }
                },
                get currentItems() {
                    return this.prices[this.activeCategory]?.[this.activeSpeed] || [];
                },
                get speedLabel() {
                    return {
                        reguler: 'Reguler (3 Hari)',
                        one_day: 'One Day (24 Jam)',
                        express: 'Express (6 Jam)',
                        quick: 'Quick (3 Jam)'
                    }[this.activeSpeed];
                }
             }">

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

                <!-- Kolom Kiri: Info & Ketentuan Tarif -->
                <div class="lg:col-span-5 space-y-6 reveal-on-scroll">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 mb-1.5">
                            Daftar Tarif Resmi
                        </p>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] tracking-tight leading-snug">
                            Pilih Kategori, Lalu Kecepatan
                        </h2>
                        <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                            Harga transparan dan seragam berlaku di seluruh 6 cabang NW Express Laundry Pekanbaru.
                        </p>
                    </div>

                    <ul class="space-y-3 pt-4 border-t border-slate-200 text-sm text-slate-600">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-[#15803D] shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Cucian kiloan dihitung per kilogram sesuai timbangan digital di cabang.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-[#15803D] shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Gratis antar jemput hingga radius 4 km dari outlet terdekat.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-[#15803D] shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Karpet, stroller, dan item satuan besar memiliki tarif khusus per ukuran.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-[#15803D] shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Tersedia 4 pilihan durasi: Reguler, One Day, Express, dan Quick 3 Jam.</span>
                        </li>
                    </ul>
                </div>

                <!-- Kolom Kanan: Panel Interaktif Harga -->
                <div class="lg:col-span-7 bg-[#F8FAFC] rounded-2xl border border-slate-200 p-5 sm:p-7 space-y-6 reveal-on-scroll stagger-1">
                    <!-- Tab Kategori -->
                    <div class="grid grid-cols-3 gap-1.5 p-1 bg-slate-200/70 rounded-xl" role="tablist" aria-label="Kategori layanan">
                        <button type="button"
                                role="tab"
                                :aria-selected="activeCategory === 'kiloan'"
                                @click="activeCategory = 'kiloan'"
                                :class="activeCategory === 'kiloan' ? 'bg-white text-[#0B1F3A] shadow-2xs font-bold' : 'text-slate-600 hover:text-[#0B1F3A] font-medium'"
                                class="min-h-[42px] px-2 rounded-lg text-xs sm:text-sm transition-colors">
                            Daily Kiloan
                        </button>
                        <button type="button"
                                role="tab"
                                :aria-selected="activeCategory === 'satuan'"
                                @click="activeCategory = 'satuan'"
                                :class="activeCategory === 'satuan' ? 'bg-white text-[#0B1F3A] shadow-2xs font-bold' : 'text-slate-600 hover:text-[#0B1F3A] font-medium'"
                                class="min-h-[42px] px-2 rounded-lg text-xs sm:text-sm transition-colors">
                            Premium Satuan
                        </button>
                        <button type="button"
                                role="tab"
                                :aria-selected="activeCategory === 'households'"
                                @click="activeCategory = 'households'"
                                :class="activeCategory === 'households' ? 'bg-white text-[#0B1F3A] shadow-2xs font-bold' : 'text-slate-600 hover:text-[#0B1F3A] font-medium'"
                                class="min-h-[42px] px-2 rounded-lg text-xs sm:text-sm transition-colors">
                            Home &amp; Bedding
                        </button>
                    </div>

                    <!-- Kecepatan Row -->
                    <div class="space-y-2.5">
                        <span class="block text-xs font-semibold text-slate-600">Kecepatan pengerjaan</span>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                            <button type="button"
                                    @click="activeSpeed = 'reguler'"
                                    :aria-pressed="activeSpeed === 'reguler'"
                                    :class="activeSpeed === 'reguler' ? 'bg-[#0B1F3A] text-white border-[#0B1F3A]' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300'"
                                    class="px-3 py-2.5 min-h-[48px] rounded-xl border text-xs font-semibold transition-colors text-center">
                                <div>Reguler</div>
                                <div class="text-[11px] opacity-80 font-normal">3 Hari</div>
                            </button>
                            <button type="button"
                                    @click="activeSpeed = 'one_day'"
                                    :aria-pressed="activeSpeed === 'one_day'"
                                    :class="activeSpeed === 'one_day' ? 'bg-[#0B1F3A] text-white border-[#0B1F3A]' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300'"
                                    class="px-3 py-2.5 min-h-[48px] rounded-xl border text-xs font-semibold transition-colors text-center">
                                <div>One Day</div>
                                <div class="text-[11px] opacity-80 font-normal">24 Jam</div>
                            </button>
                            <button type="button"
                                    @click="activeSpeed = 'express'"
                                    :aria-pressed="activeSpeed === 'express'"
                                    :class="activeSpeed === 'express' ? 'bg-[#0B1F3A] text-white border-[#0B1F3A]' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300'"
                                    class="px-3 py-2.5 min-h-[48px] rounded-xl border text-xs font-semibold transition-colors text-center">
                                <div>Express</div>
                                <div class="text-[11px] opacity-80 font-normal">6 Jam</div>
                            </button>
                            <button type="button"
                                    @click="activeSpeed = 'quick'"
                                    :aria-pressed="activeSpeed === 'quick'"
                                    :class="activeSpeed === 'quick' ? 'bg-[#0B1F3A] text-[#EAB308] border-[#0B1F3A]' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300'"
                                    class="px-3 py-2.5 min-h-[48px] rounded-xl border text-xs font-semibold transition-colors text-center">
                                <div>Quick</div>
                                <div class="text-[11px] opacity-85 font-normal">3 Jam</div>
                            </button>
                        </div>
                    </div>

                    <!-- Price List -->
                    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                        <div class="px-4 sm:px-5 py-3 bg-slate-50 border-b border-slate-200 flex items-center justify-between gap-2 text-xs">
                            <span class="font-medium text-slate-500">Daftar tarif</span>
                            <span class="font-bold text-[#0B1F3A]" x-text="speedLabel"></span>
                        </div>
                        <div class="divide-y divide-slate-200 px-4 sm:px-5">
                            <template x-for="(item, idx) in currentItems" :key="idx">
                                <div class="py-3.5 flex items-center justify-between gap-4 text-sm">
                                    <span class="font-semibold text-[#0B1F3A]" x-text="item.name"></span>
                                    <span class="font-bold text-[#0B1F3A] font-mono font-tabular" x-text="item.price"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- CTA -->
                    <button type="button"
                            onclick="openOrderModal()"
                            class="w-full min-h-[48px] rounded-xl bg-[#EAB308] hover:bg-[#FACC15] active:scale-[0.99] text-[#0B1F3A] font-bold text-sm transition-colors">
                        Pesan Sekarang dengan Tarif Ini
                    </button>
                </div>

            </div>
        </div>
    </section>


    <!-- ============================================================== -->
    <!-- 5. SECTION PETA & 6 CABANG OUTLET (#outlet) - Latar Abu (#F8FAFC) -->
    <!-- ============================================================== -->
    <section id="outlet" class="scroll-mt-20 py-16 lg:py-24 bg-[#F8FAFC] border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 reveal-on-scroll">
                <div class="max-w-2xl">
                    <p class="text-xs font-semibold text-slate-500 mb-1.5">
                        Jaringan 6 Cabang Pekanbaru
                    </p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] tracking-tight">
                        Peta Lokasi &amp; Cabang NW Express Laundry
                    </h2>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Buka setiap hari pukul <strong class="text-[#0B1F3A]">08.00-21.00 WIB</strong> dengan gratis antar jemput hingga radius 4 km dari setiap cabang.
                    </p>
                </div>
                <a href="{{ route('outlets.index') }}"
                   class="inline-flex items-center justify-center px-4 min-h-[44px] rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-xs sm:text-sm font-semibold text-[#0B1F3A] transition-colors shrink-0">
                    Detail Semua Cabang
                </a>
            </div>

            <!-- 1 Peta Interaktif Utama Leaflet -->
            <div class="rounded-2xl overflow-hidden border border-slate-200 bg-slate-100 relative mb-12 reveal-on-scroll">
                <div id="nwMainMap" class="w-full h-[420px] sm:h-[480px] z-10"></div>
                <div class="absolute bottom-4 left-4 z-20 bg-white px-3.5 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-[#0B1F3A] flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#0B1F3A] border-2 border-[#EAB308]" aria-hidden="true"></span>
                    <span>6 Cabang NW Express Laundry di Pekanbaru</span>
                </div>
            </div>

            <!-- 6 Kartu Detail Cabang Outlet -->
            <div>
                <h3 class="text-lg font-bold text-[#0B1F3A] mb-6 reveal-on-scroll">
                    Daftar 6 Cabang NW Express Laundry
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($outlets as $index => $outlet)
                        <article class="bg-white rounded-2xl border border-slate-200 hover:border-slate-300 transition-colors overflow-hidden flex flex-col justify-between cursor-pointer group reveal-on-scroll stagger-{{ ($index % 3) + 1 }}"
                                 onclick="focusOutletOnMap({{ $outlet->latitude }}, {{ $outlet->longitude }}, '{{ $outlet->name }}')">
                            <div class="h-44 overflow-hidden relative bg-slate-100">
                                @if ($outlet->image_url)
                                    <img src="{{ $outlet->image_url }}" alt="{{ $outlet->name }}" width="600" height="360" loading="lazy" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-[#0B1F3A] flex flex-col items-center justify-center p-4 text-center select-none">
                                        <span class="text-sm font-bold text-white tracking-tight line-clamp-1">NW Express Laundry</span>
                                        <span class="text-xs font-medium text-slate-300 mt-1">{{ str_replace(['NW Express Laundry — ', 'NW Express Laundry - '], '', $outlet->name) }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <h4 class="font-bold text-[#0B1F3A] text-base group-hover:text-[#0369A1] transition-colors">
                                            {{ $outlet->name }}
                                        </h4>
                                        <span class="text-xs font-semibold text-[#15803D] shrink-0">Buka</span>
                                    </div>
                                    <p class="text-xs text-slate-600 mt-1.5 line-clamp-2 leading-relaxed">
                                        {{ $outlet->address }}
                                    </p>
                                    <div class="mt-3 flex items-center gap-2 text-xs text-slate-600 font-medium">
                                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>{{ $outlet->opening_hours ?? 'Setiap hari: 08.00-21.00 WIB' }}</span>
                                    </div>
                                    <div class="mt-1.5 flex items-center gap-2 text-xs text-[#15803D] font-semibold font-mono font-tabular">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                        <span>{{ $outlet->whatsapp }}</span>
                                    </div>
                                </div>

                                <div class="pt-3 border-t border-slate-200 flex items-center gap-2">
                                    <button type="button"
                                            onclick="event.stopPropagation(); openOrderModal({{ $outlet->id }})"
                                            class="flex-1 min-h-[44px] rounded-xl bg-[#EAB308] hover:bg-[#FACC15] text-[#0B1F3A] font-bold text-xs transition-colors">
                                        Pesan di Cabang Ini
                                    </button>
                                    <a href="{{ $outlet->directions_url }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       onclick="event.stopPropagation()"
                                       class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] rounded-xl border border-slate-300 hover:bg-slate-50 text-[#0B1F3A] transition-colors"
                                       aria-label="Buka rute Google Maps untuk {{ $outlet->name }}"
                                       title="Buka rute cabang di Google Maps">
                                        <svg class="w-4 h-4 text-[#0369A1]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>


    <!-- ============================================================== -->
    <!-- 6. SECTION FORM PEMESANAN (SPLIT 2 KOLOM) (#pesan-laundry)    -->
    <!-- ============================================================== -->
    <section id="pesan-laundry" class="scroll-mt-20 py-16 lg:py-24 bg-[#0B1F3A] text-white border-t border-slate-800">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

                <!-- Kolom Kiri: lg:col-span-5 -->
                <div class="lg:col-span-5 space-y-6 reveal-on-scroll">
                    <div>
                        <p class="text-xs font-semibold text-slate-300 mb-1.5">
                            Formulir Pemesanan
                        </p>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight tracking-tight">
                            Pesan Antar Jemput
                        </h2>
                        <p class="text-sm text-slate-300 mt-3 leading-relaxed">
                            Layanan antar jemput cucian praktis untuk seluruh area Pekanbaru. Kurir kami menjemput langsung ke rumah, kos, kantor, atau apartemen Anda.
                        </p>
                    </div>

                    <div class="bg-white/5 border border-white/10 rounded-2xl p-5 space-y-3.5 text-xs">
                        <div class="flex items-start gap-3">
                            <svg class="w-4 h-4 text-slate-300 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <div>
                                <span class="font-semibold text-white block">Jam Layanan Operasional</span>
                                <span class="text-slate-300 font-mono font-tabular">Setiap hari, 08.00-21.00 WIB</span>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 pt-3 border-t border-white/10">
                            <svg class="w-4 h-4 text-slate-300 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span class="text-slate-300 leading-relaxed">Gratis antar jemput hingga radius 4 km dari cabang pilihan.</span>
                        </div>
                    </div>

                    <div class="bg-white/5 border border-white/10 rounded-2xl p-5 space-y-3">
                        <h3 class="text-sm font-bold text-white">Alur Penjemputan</h3>
                        <ol class="space-y-2.5 text-xs text-slate-300 leading-relaxed list-decimal list-inside">
                            <li>Isi formulir singkat tanpa perlu menimbang cucian sendiri.</li>
                            <li>Kurir cabang terdekat menjemput langsung ke rumah, kos, atau kantor.</li>
                            <li>Admin mengabarkan lewat WhatsApp saat cucian selesai dan siap diantar.</li>
                        </ol>
                    </div>
                </div>

                <!-- Kolom Kanan: lg:col-span-7 (Form Pemesanan Inline) -->
                <div class="lg:col-span-7 reveal-on-scroll stagger-2">
                    <x-order-form :outlets="$outlets" :isModal="false" id="inline-order-form" />
                </div>

            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    // Leaflet Map Initialization for 6 Pekanbaru Outlets
    let mapInstance = null;
    let markersMap = {};

    document.addEventListener('DOMContentLoaded', function () {
        const outletsData = @json($outlets);

        if (!document.getElementById('nwMainMap') || typeof L === 'undefined') return;

        // Pekanbaru center coordinates
        mapInstance = L.map('nwMainMap', {
            scrollWheelZoom: false
        }).setView([0.4850, 101.4350], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 18
        }).addTo(mapInstance);

        // Custom Leaflet DivIcon with Deep Navy and Gold styling
        function createCustomPin(name) {
            return L.divIcon({
                className: 'custom-nw-pin',
                html: `
                    <div style="background-color: #0B1F3A; border: 2.5px solid #EAB308; width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.28); color: #EAB308; font-weight: 800; font-size: 11px;">
                        NW
                    </div>
                `,
                iconSize: [34, 34],
                iconAnchor: [17, 17],
                popupAnchor: [0, -20]
            });
        }

        const bounds = [];

        outletsData.forEach(function (outlet) {
            if (!outlet.latitude || !outlet.longitude) return;

            const latLng = [outlet.latitude, outlet.longitude];
            bounds.push(latLng);

            const directionsLink = outlet.directions_url || (outlet.latitude && outlet.longitude ? `https://www.google.com/maps/search/?api=1&query=${outlet.latitude},${outlet.longitude}` : `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(outlet.name + ' ' + (outlet.address || ''))}`);

            const popupContent = `
                <div style="font-family: 'Plus Jakarta Sans', sans-serif; padding: 12px; min-width: 230px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <span style="font-size: 11px; font-weight: 700; color: #15803D;">Buka</span>
                        <span style="font-size: 11px; color: #64748B;">08.00-21.00 WIB</span>
                    </div>
                    <h4 style="font-weight: 800; color: #0B1F3A; font-size: 13px; margin: 0 0 4px 0;">${outlet.name}</h4>
                    <p style="font-size: 11px; color: #475569; margin: 0 0 8px 0; line-height: 1.4;">${outlet.address}</p>
                    <div style="font-size: 11px; font-weight: 700; color: #15803D; margin-bottom: 10px;">WA: ${outlet.whatsapp}</div>
                    <div style="display: flex; gap: 6px;">
                        <button onclick="openOrderModal(${outlet.id})" style="flex: 1; background: #EAB308; color: #0B1F3A; border: none; padding: 8px 10px; border-radius: 8px; font-weight: 700; font-size: 11px; cursor: pointer;">
                            Pesan di Cabang Ini
                        </button>
                        <a href="${directionsLink}" target="_blank" rel="noopener noreferrer" style="background: #0B1F3A; color: white; padding: 8px 10px; border-radius: 8px; font-weight: 700; font-size: 11px; text-decoration: none; display: flex; align-items: center;">
                            Rute
                        </a>
                    </div>
                </div>
            `;

            const marker = L.marker(latLng, { icon: createCustomPin(outlet.name) })
                .addTo(mapInstance)
                .bindPopup(popupContent);

            markersMap[outlet.name] = marker;
        });

        if (bounds.length > 0) {
            mapInstance.fitBounds(bounds, { padding: [40, 40] });
        }
    });

    function focusOutletOnMap(lat, lng, name) {
        if (!mapInstance) return;
        mapInstance.flyTo([lat, lng], 15, { duration: 1.0 });
        if (markersMap[name]) {
            setTimeout(() => {
                markersMap[name].openPopup();
            }, 500);
        }
    }
</script>
@endpush
