@extends('layouts.app')

@section('title', ($profile->brand_name ?? 'NW Express Laundry') . ' - Bersih, Rapi, Wangi & Cepat, Kami Solusinya!')

@section('content')

    @php
        $srvDaily = $allActiveServices->first(fn($s) => str_contains(strtolower($s->name), 'kiloan')) ?? $allActiveServices->firstWhere('id', 1);
        $srvPremium = $allActiveServices->first(fn($s) => str_contains(strtolower($s->name), 'satuan')) ?? $allActiveServices->firstWhere('id', 2);
        $srvHousehold = $allActiveServices->first(fn($s) => str_contains(strtolower($s->name), 'bedding') || str_contains(strtolower($s->name), 'home')) ?? $allActiveServices->firstWhere('id', 3);
        $firstOutletWithImage = $outlets->first(fn($o) => !empty($o->image_url));
    @endphp

    <!-- ============================================================== -->
    <!-- 1. HERO SECTION (#beranda) - Latar Deep Navy (#0B1F3A)        -->
    <!-- ============================================================== -->
    <section id="beranda" class="scroll-mt-20 relative overflow-hidden bg-[#0B1F3A] text-white pt-8 pb-16 lg:pt-14 lg:pb-24 border-b border-slate-800">
        <!-- Subtle Glow Background -->
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-[#0284C7]/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-[#EAB308]/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

                <!-- Kolom Kiri: lg:col-span-7 -->
                <div class="lg:col-span-7 space-y-6 reveal-on-scroll">
                    <!-- Badge Emas -->
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EAB308]/15 border border-[#EAB308]/40 text-[#EAB308] text-xs font-bold tracking-wide shadow-2xs">
                        <span class="w-2 h-2 rounded-full bg-[#EAB308] animate-ping"></span>
                        <span>Gratis Antar Jemput (Radius 4 km) se-Pekanbaru</span>
                    </div>

                    <!-- Judul Putih dengan Aksen Emas (#EAB308) -->
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white leading-tight tracking-tight">
                        BERSIH, RAPI, WANGI & CEPAT, <span class="text-[#EAB308]">KAMI SOLUSINYA!</span>
                    </h1>

                    <!-- Subheadline & Deskripsi Singkat -->
                    <div class="space-y-3">
                        <span class="inline-block text-xs sm:text-sm font-extrabold text-[#EAB308] bg-[#EAB308]/15 border border-[#EAB308]/30 px-3.5 py-1 rounded-xl">
                            Kami Jemput, Kami Antar.
                        </span>
                        <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-xl">
                            {{ $profile->hero_subtitle ?? 'NW Express Laundry menyediakan layanan pencucian pakaian dan perlengkapan rumah tangga dengan mengutamakan kebersihan, kerapian, keharuman, serta pelayanan praktis antar-jemput di 6 cabang resmi Pekanbaru.' }}
                        </p>
                    </div>

                    <!-- Tombol Aksi: CTA Emas & Outline Putih -->
                    <div class="pt-2 flex flex-wrap items-center gap-3">
                        <!-- Primary CTA: Pesan Antar Jemput (Buka Modal Form Order) -->
                        <button type="button"
                                onclick="openOrderModal()"
                                class="inline-flex items-center gap-2 px-7 py-3.5 rounded-2xl bg-[#EAB308] hover:bg-yellow-400 active:scale-95 text-[#0B1F3A] font-black text-sm shadow-lg hover:shadow-xl transition-all duration-200">
                            <svg class="w-5 h-5 text-[#0B1F3A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            <span>Pesan Antar Jemput</span>
                        </button>

                        <!-- Secondary CTA: Cek Daftar Harga (Scroll ke #harga) -->
                        <a href="#harga"
                           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-transparent hover:bg-white/10 border-2 border-white/30 text-white font-bold text-sm shadow-2xs transition-all duration-200">
                            <svg class="w-4 h-4 text-[#EAB308]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Cek Daftar Harga</span>
                        </a>

                        <!-- Tertiary CTA: Cari Outlet -->
                        <a href="#outlet"
                           class="inline-flex items-center gap-2 px-4 py-3.5 text-slate-300 hover:text-white font-semibold text-xs transition-colors">
                            <span>Lihat 6 Cabang</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>

                    <!-- Highlight Bar Bawah -->
                    <div class="pt-5 border-t border-slate-800 grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs text-slate-300">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg bg-white/10 text-[#EAB308] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <span class="font-semibold">{{ $profile->operating_hours ?? '08.00–21.00 WIB' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg bg-white/10 text-[#0284C7] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="font-semibold">1 Mesin 1 Customer</span>
                        </div>
                        <div class="flex items-center gap-2 col-span-2 sm:col-span-1">
                            <div class="w-7 h-7 rounded-lg bg-white/10 text-[#16A34A] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <span class="font-semibold">Pengecekan Awal Rinci</span>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: lg:col-span-5 (Visual Bingkai Emas Rapi) -->
                <div class="lg:col-span-5 relative reveal-on-scroll stagger-2">
                    <div class="relative mx-auto max-w-md lg:max-w-none rounded-3xl overflow-hidden border-2 border-[#EAB308]/60 shadow-2xl bg-slate-900 group">
                        <img src="https://images.unsplash.com/photo-1545173168-9f1947eebb7f?auto=format&fit=crop&w=1200&q=85"
                             alt="Mesin Cuci Laundry Komersial NW Express Laundry"
                             class="w-full h-[440px] object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0B1F3A]/80 via-transparent to-transparent pointer-events-none"></div>

                        <!-- Info Overlay Bagian Bawah Gambar -->
                        <div class="absolute bottom-4 left-4 right-4 bg-[#0B1F3A]/90 backdrop-blur-md p-3.5 rounded-2xl border border-white/10 text-white flex items-center justify-between">
                            <div>
                                <span class="text-xs font-black block">NW Express Laundry</span>
                                <span class="text-[11px] text-[#EAB308] font-bold">Standard Mesin Komersial Modern</span>
                            </div>
                            <span class="w-2.5 h-2.5 rounded-full bg-[#16A34A] animate-pulse"></span>
                        </div>
                    </div>

                    <!-- Floating Badge 1: 6 Cabang Outlet -->
                    <div class="absolute -top-3 left-2 sm:-left-3 bg-white p-3 rounded-2xl shadow-xl border border-slate-200 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#0B1F3A] text-white flex items-center justify-center font-bold">
                            <svg class="w-5 h-5 text-[#EAB308]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-xs font-black text-[#0B1F3A] block">6 Cabang Outlet</span>
                            <span class="text-[10px] text-[#0284C7] font-bold">Tersebar di Pekanbaru</span>
                        </div>
                    </div>

                    <!-- Floating Badge 2: Gratis Antar Jemput -->
                    <div class="absolute -bottom-3 right-2 sm:-right-3 bg-white p-3 rounded-2xl shadow-xl border border-slate-200 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#16A34A] text-white flex items-center justify-center font-black">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-xs font-black text-[#0B1F3A] block">Gratis Antar Jemput</span>
                            <span class="text-[10px] text-[#16A34A] font-bold">Radius s/d 4 km</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- ============================================================== -->
    <!-- 2. PROMO & 4 KEUNGGULAN UTAMA - Latar Putih Bersih (#FFFFFF)  -->
    <!-- ============================================================== -->
    <section id="promo" class="scroll-mt-20 py-16 lg:py-20 bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Bagian Promo Spesial -->
            <div class="text-center max-w-2xl mx-auto mb-10 reveal-on-scroll">
                <span class="text-xs font-extrabold uppercase tracking-wider text-[#0284C7] bg-blue-50 px-3 py-1 rounded-full border border-blue-200">
                    Promo NW Express Laundry
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#0B1F3A] mt-3">
                    Penawaran Spesial & Promo Hemat
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-2">
                    Dapatkan penawaran istimewa untuk pencucian harian dan bed cover keluarga di seluruh cabang NW Express Laundry.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto mb-16">
                @forelse ($promos as $promo)
                    <div class="bg-[#FDFBF7] rounded-2xl border border-slate-200 shadow-xs hover:shadow-md transition-all p-6 flex flex-col justify-between reveal-on-scroll stagger-1">
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <span class="px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-[#EAB308] text-[#0B1F3A]">
                                    {{ $promo->badge ?? 'Promo Spesial' }}
                                </span>
                                <span class="text-xs font-bold text-[#0284C7]">Pekanbaru</span>
                            </div>
                            <h3 class="text-lg font-black text-[#0B1F3A] mb-2">
                                {{ $promo->title }}
                            </h3>
                            <div class="text-sm font-extrabold text-[#0284C7] bg-blue-50/70 p-3 rounded-xl border border-blue-100 mb-3">
                                {{ $promo->highlight_text }}
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed mb-4">
                                {{ $promo->description }}
                            </p>
                            @if($promo->terms)
                                <p class="text-[11px] text-slate-500 italic mb-4">
                                    * {{ $promo->terms }}
                                </p>
                            @endif
                        </div>

                        <button type="button"
                                onclick="openOrderModal()"
                                class="w-full py-3 rounded-xl bg-[#0B1F3A] hover:bg-[#123663] text-white font-bold text-xs shadow-xs transition-colors text-center">
                            Ambil Promo Ini
                        </button>
                    </div>
                @empty
                    <!-- Default Promo 1: Bed Cover -->
                    <div class="bg-[#FDFBF7] rounded-2xl border border-slate-200 shadow-xs p-6 flex flex-col justify-between reveal-on-scroll stagger-1">
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <span class="px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-[#EAB308] text-[#0B1F3A]">
                                    Promo Bed Cover
                                </span>
                                <span class="text-xs font-bold text-[#0284C7]">Semua Outlet</span>
                            </div>
                            <h3 class="text-lg font-black text-[#0B1F3A] mb-2">
                                Cuci 2 Bed Cover GRATIS 1 Bed Cover
                            </h3>
                            <div class="text-sm font-extrabold text-[#0284C7] bg-blue-50/70 p-3 rounded-xl border border-blue-100 mb-3">
                                Bawa 3 Bayar 2 untuk Semua Ukuran Bed Cover
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed mb-4">
                                Nikmati kebersihan dan keharuman bed cover keluarga dengan penawaran gratis 1 bed cover setiap pencucian 2 unit.
                            </p>
                        </div>
                        <button type="button"
                                onclick="openOrderModal()"
                                class="w-full py-3 rounded-xl bg-[#0B1F3A] hover:bg-[#123663] text-white font-bold text-xs transition-colors">
                            Ambil Promo Ini
                        </button>
                    </div>

                    <!-- Default Promo 2: Cuci Komplit -->
                    <div class="bg-[#FDFBF7] rounded-2xl border border-slate-200 shadow-xs p-6 flex flex-col justify-between reveal-on-scroll stagger-2">
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <span class="px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-[#EAB308] text-[#0B1F3A]">
                                    Promo Cuci Komplit
                                </span>
                                <span class="text-xs font-bold text-[#0284C7]">Non-Member</span>
                            </div>
                            <h3 class="text-lg font-black text-[#0B1F3A] mb-2">
                                Cuci Komplit 10 KG GRATIS 1 KG
                            </h3>
                            <div class="text-sm font-extrabold text-[#0284C7] bg-blue-50/70 p-3 rounded-xl border border-blue-100 mb-3">
                                Dapatkan Gratis 1 KG Cucian Kiloan Komplit
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed mb-4">
                                Khusus pelanggan non-member untuk pencucian pakaian komplit minimal 10 kilogram di seluruh cabang NW Express Laundry.
                            </p>
                        </div>
                        <button type="button"
                                onclick="openOrderModal()"
                                class="w-full py-3 rounded-xl bg-[#0B1F3A] hover:bg-[#123663] text-white font-bold text-xs transition-colors">
                            Ambil Promo Ini
                        </button>
                    </div>
                @endforelse
            </div>

            <!-- 4 KARTU HIGHLIGHT UTAMA (1 Baris Simetris) -->
            <div class="pt-4">
                <div class="text-center max-w-2xl mx-auto mb-10 reveal-on-scroll">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#0284C7] bg-blue-50 px-3 py-1 rounded-full border border-blue-200">
                        Keunggulan Kami
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-[#0B1F3A] mt-3">
                        Standar Kualitas & Layanan Unggulan
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-2">
                        4 komitmen utama yang menjadikan NW Express Laundry pilihan nomor satu masyarakat Pekanbaru.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 max-w-6xl mx-auto">
                    <!-- Kartu 1: Mulai Rp5.000/kg -->
                    <div class="bg-[#FDFBF7] p-6 rounded-2xl border border-slate-200 hover:shadow-md transition-all flex flex-col justify-between reveal-on-scroll stagger-1">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-blue-100 text-[#0284C7] flex items-center justify-center font-black text-lg mb-4">
                                Rp
                            </div>
                            <span class="text-xs font-bold text-[#0284C7] block uppercase tracking-wider mb-1">Hemat & Transparan</span>
                            <h3 class="text-lg font-black text-[#0B1F3A] mb-2">Mulai Rp5.000/kg</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Tarif cuci kiloan hemat dan terjangkau untuk pakaian harian dengan deterjen higienis dan pewangi tahan lama.
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-200/80 text-[11px] font-bold text-[#0B1F3A]">
                            ✓ Timbang akurat & transparan
                        </div>
                    </div>

                    <!-- Kartu 2: Quick 3 Jam (AKSEN KONTRAS DEEP NAVY #0B1F3A) -->
                    <div class="bg-[#0B1F3A] text-white p-6 rounded-2xl border-2 border-[#EAB308]/60 shadow-xl hover:shadow-2xl transition-all flex flex-col justify-between reveal-on-scroll stagger-2 transform lg:-translate-y-1">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-[#EAB308] text-[#0B1F3A] flex items-center justify-center font-black mb-4 shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-black text-[#EAB308] block uppercase tracking-wider mb-1">Layanan Kilat Spesial</span>
                            <h3 class="text-lg font-black text-white mb-2">Quick 3 Jam</h3>
                            <p class="text-xs text-slate-300 leading-relaxed">
                                Solusi pakaian darurat selesai rapi dan wangi hanya dalam 3 jam kerja, siap pakai tepat saat Anda membutuhkannya.
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-white/15 text-[11px] font-extrabold text-[#EAB308]">
                            ★ Pilihan tercepat di Pekanbaru
                        </div>
                    </div>

                    <!-- Kartu 3: Gratis Antar-Jemput <= 4 km -->
                    <div class="bg-[#FDFBF7] p-6 rounded-2xl border border-slate-200 hover:shadow-md transition-all flex flex-col justify-between reveal-on-scroll stagger-3">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-[#16A34A] flex items-center justify-center mb-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-bold text-[#16A34A] block uppercase tracking-wider mb-1">Praktis Tanpa Keluar</span>
                            <h3 class="text-lg font-black text-[#0B1F3A] mb-2">Gratis Antar-Jemput</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Bebas ongkir antar-jemput hingga radius 4 km dari cabang terdekat. Cukup pesan lewat website atau WhatsApp.
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-200/80 text-[11px] font-bold text-[#16A34A]">
                            ✓ Radius 4 km dari 6 cabang
                        </div>
                    </div>

                    <!-- Kartu 4: 1 Mesin 1 Pelanggan -->
                    <div class="bg-[#FDFBF7] p-6 rounded-2xl border border-slate-200 hover:shadow-md transition-all flex flex-col justify-between reveal-on-scroll stagger-4">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-blue-100 text-[#0284C7] flex items-center justify-center mb-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-bold text-[#0284C7] block uppercase tracking-wider mb-1">Higienis & Aman</span>
                            <h3 class="text-lg font-black text-[#0B1F3A] mb-2">1 Mesin 1 Pelanggan</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Pakaian Anda tidak pernah dicampur dengan pakaian orang lain. Terjamin higienis, bersih, dan bebas tertukar.
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-200/80 text-[11px] font-bold text-[#0B1F3A]">
                            ✓ Jaminan higienitas 100%
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>


    <!-- ============================================================== -->
    <!-- 3. KATALOG 3 LAYANAN (#layanan) - Latar Abu-abu (#F8FAFC)      -->
    <!-- ============================================================== -->
    <section id="layanan" class="scroll-mt-20 py-16 lg:py-24 bg-[#F8FAFC] border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12 reveal-on-scroll">
                <span class="text-xs font-extrabold uppercase tracking-wider text-[#0284C7] bg-blue-50 px-3 py-1 rounded-full border border-blue-200">
                    Katalog Layanan
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#0B1F3A] mt-3">
                    Layanan Pencucian Profesional
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-2">
                    Solusi praktis, higienis, dan wangi untuk pakaian harian, pakaian kerja, hingga perlengkapan tidur keluarga Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
                <!-- Kartu 1: Daily Kiloan -->
                <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group reveal-on-scroll stagger-1">
                    <div>
                        <!-- Gambar Dinamis atau Placeholder Elegan -->
                        <div class="p-4 pb-0">
                            @if($srvDaily?->image_url)
                                <img src="{{ $srvDaily->image_url }}" alt="Daily Kiloan" class="w-full h-44 object-cover rounded-xl shadow-xs">
                            @else
                                <div class="w-full h-44 rounded-xl bg-gradient-to-br from-[#0B1F3A] to-[#123663] flex flex-col items-center justify-center p-4 text-center select-none shadow-xs border border-white/10 group-hover:from-[#0e274a] group-hover:to-[#17447d] transition-colors">
                                    <div class="w-12 h-12 rounded-xl bg-white/10 border border-[#EAB308]/40 flex items-center justify-center text-[#EAB308] mb-2 shadow-xs">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect x="3" y="3" width="18" height="18" rx="3" stroke-width="2" stroke="#FFFFFF" fill="#0B1F3A"/>
                                            <circle cx="12" cy="13" r="5" stroke-width="2" stroke="#EAB308" fill="#123663"/>
                                            <circle cx="12" cy="13" r="2.5" stroke-width="1.5" stroke="#EAB308"/>
                                            <circle cx="6.5" cy="6.5" r="1" fill="#FFFFFF"/>
                                            <circle cx="10" cy="6.5" r="1" fill="#FFFFFF"/>
                                            <line x1="14" y1="6.5" x2="18" y2="6.5" stroke="#EAB308" stroke-width="1.5" stroke-linecap="round"/>
                                        </svg>
                                    </div>
                                    <span class="text-xs font-black text-white tracking-tight">Daily Kiloan</span>
                                    <span class="text-[10px] font-bold text-[#EAB308] mt-1 bg-[#EAB308]/20 px-2.5 py-0.5 rounded-full border border-[#EAB308]/30">Foto Segera Hadir</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-6 space-y-3">
                            <div class="flex items-center justify-between">
                                <h3 class="font-black text-[#0B1F3A] text-lg">
                                    Daily Kiloan
                                </h3>
                                <span class="text-[10px] font-extrabold uppercase bg-blue-50 text-[#0284C7] px-2 py-0.5 rounded-md border border-blue-100">
                                    /kg
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Cuci kering lipat dan cuci kering setrika untuk pakaian harian keluarga. Menggunakan mesin terpisah satu pelanggan satu mesin, deterjen higienis, dan pelembut wangi tahan lama.
                            </p>
                        </div>
                    </div>

                    <div class="p-6 pt-0">
                        <button type="button"
                                onclick="openOrderModal(null, 'Daily Kiloan')"
                                class="w-full py-3 rounded-xl bg-[#0B1F3A] hover:bg-[#123663] text-white font-bold text-xs shadow-xs transition-colors">
                            Pilih
                        </button>
                    </div>
                </div>

                <!-- Kartu 2: Premium Satuan -->
                <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group reveal-on-scroll stagger-2">
                    <div>
                        <!-- Gambar Dinamis atau Placeholder Elegan -->
                        <div class="p-4 pb-0">
                            @if($srvPremium?->image_url)
                                <img src="{{ $srvPremium->image_url }}" alt="Premium Satuan" class="w-full h-44 object-cover rounded-xl shadow-xs">
                            @else
                                <div class="w-full h-44 rounded-xl bg-gradient-to-br from-[#0B1F3A] to-[#123663] flex flex-col items-center justify-center p-4 text-center select-none shadow-xs border border-white/10 group-hover:from-[#0e274a] group-hover:to-[#17447d] transition-colors">
                                    <div class="w-12 h-12 rounded-xl bg-white/10 border border-[#EAB308]/40 flex items-center justify-center text-[#EAB308] mb-2 shadow-xs">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" stroke="#FFFFFF" d="M12 4a2 2 0 100-4 2 2 0 000 4v2m-8 6l8-4 8 4-8 12-8-12z" fill="#0B1F3A"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" stroke="#0284C7" d="M8 10l4 3 4-3"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" stroke="#EAB308" d="M12 13v7"/>
                                        </svg>
                                    </div>
                                    <span class="text-xs font-black text-white tracking-tight">Premium Satuan</span>
                                    <span class="text-[10px] font-bold text-[#EAB308] mt-1 bg-[#EAB308]/20 px-2.5 py-0.5 rounded-full border border-[#EAB308]/30">Foto Segera Hadir</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-6 space-y-3">
                            <div class="flex items-center justify-between">
                                <h3 class="font-black text-[#0B1F3A] text-lg">
                                    Premium Satuan
                                </h3>
                                <span class="text-[10px] font-extrabold uppercase bg-amber-50 text-amber-800 px-2 py-0.5 rounded-md border border-amber-200">
                                    /pcs
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Perawatan wet clean individual per potong untuk kemeja, jas, blazer, gamis, gaun pesta, jaket, dan pakaian berbahan khusus dengan teknologi steam uap presisi.
                            </p>
                        </div>
                    </div>

                    <div class="p-6 pt-0">
                        <button type="button"
                                onclick="openOrderModal(null, 'Premium Satuan')"
                                class="w-full py-3 rounded-xl bg-[#0B1F3A] hover:bg-[#123663] text-white font-bold text-xs shadow-xs transition-colors">
                            Pilih
                        </button>
                    </div>
                </div>

                <!-- Kartu 3: Home & Bedding -->
                <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group reveal-on-scroll stagger-3">
                    <div>
                        <!-- Gambar Dinamis atau Placeholder Elegan -->
                        <div class="p-4 pb-0">
                            @if($srvHousehold?->image_url)
                                <img src="{{ $srvHousehold->image_url }}" alt="Home & Bedding" class="w-full h-44 object-cover rounded-xl shadow-xs">
                            @else
                                <div class="w-full h-44 rounded-xl bg-gradient-to-br from-[#0B1F3A] to-[#123663] flex flex-col items-center justify-center p-4 text-center select-none shadow-xs border border-white/10 group-hover:from-[#0e274a] group-hover:to-[#17447d] transition-colors">
                                    <div class="w-12 h-12 rounded-xl bg-white/10 border border-[#EAB308]/40 flex items-center justify-center text-[#EAB308] mb-2 shadow-xs">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" stroke="#FFFFFF" d="M3 10V7a2 2 0 012-2h14a2 2 0 012 2v3M3 10v9m18-9v9M3 14h18" fill="#0B1F3A"/>
                                            <rect x="5" y="8" width="5" height="4" rx="1" stroke-width="1.5" stroke="#0284C7" fill="#123663"/>
                                            <rect x="14" y="8" width="5" height="4" rx="1" stroke-width="1.5" stroke="#0284C7" fill="#123663"/>
                                        </svg>
                                    </div>
                                    <span class="text-xs font-black text-white tracking-tight">Home & Bedding</span>
                                    <span class="text-[10px] font-bold text-[#EAB308] mt-1 bg-[#EAB308]/20 px-2.5 py-0.5 rounded-full border border-[#EAB308]/30">Foto Segera Hadir</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-6 space-y-3">
                            <div class="flex items-center justify-between">
                                <h3 class="font-black text-[#0B1F3A] text-lg">
                                    Home & Bedding
                                </h3>
                                <span class="text-[10px] font-extrabold uppercase bg-emerald-50 text-[#16A34A] px-2 py-0.5 rounded-md border border-emerald-100">
                                    /pcs & m²
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Pencucian higienis untuk bed cover (semua ukuran), sprei set, selimut tebal, gorden, dan karpet dengan mesin kapasitas besar serta pengeringan higienis bebas tungau.
                            </p>
                        </div>
                    </div>

                    <div class="p-6 pt-0">
                        <button type="button"
                                onclick="openOrderModal(null, 'Home & Bedding')"
                                class="w-full py-3 rounded-xl bg-[#0B1F3A] hover:bg-[#123663] text-white font-bold text-xs shadow-xs transition-colors">
                            Pilih
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ============================================================== -->
    <!-- 4. SECTION TAB HARGA (#harga) - Latar Biru Sangat Lembut (#F0F9FF) -->
    <!-- ============================================================== -->
    <section id="harga"
             class="scroll-mt-20 py-16 lg:py-24 bg-[#F0F9FF] border-b border-slate-200"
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

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10 reveal-on-scroll">
                <span class="text-xs font-extrabold uppercase tracking-wider text-[#0284C7] bg-white px-3.5 py-1 rounded-full border border-blue-200 shadow-2xs">
                    Layanan & Harga
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#0B1F3A] mt-3">
                    Pilih Kategori, Lalu Kecepatan
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-2">
                    Harga transparan dan seragam berlaku di seluruh 6 cabang NW Express Laundry Pekanbaru.
                </p>
            </div>

            <!-- Tab Kategori (3 Kategori Utama) -->
            <div class="flex flex-wrap items-center justify-center gap-2 mb-8 reveal-on-scroll">
                <button type="button"
                        @click="activeCategory = 'kiloan'"
                        :class="activeCategory === 'kiloan' ? 'bg-[#0B1F3A] text-white shadow-sm' : 'bg-white text-[#0B1F3A] hover:bg-slate-100'"
                        class="px-5 py-2.5 rounded-full border border-slate-300 text-xs font-bold transition-all">
                    Daily Kiloan
                </button>
                <button type="button"
                        @click="activeCategory = 'satuan'"
                        :class="activeCategory === 'satuan' ? 'bg-[#0B1F3A] text-white shadow-sm' : 'bg-white text-[#0B1F3A] hover:bg-slate-100'"
                        class="px-5 py-2.5 rounded-full border border-slate-300 text-xs font-bold transition-all">
                    Premium Satuan
                </button>
                <button type="button"
                        @click="activeCategory = 'households'"
                        :class="activeCategory === 'households' ? 'bg-[#0B1F3A] text-white shadow-sm' : 'bg-white text-[#0B1F3A] hover:bg-slate-100'"
                        class="px-5 py-2.5 rounded-full border border-slate-300 text-xs font-bold transition-all">
                    Home & Bedding
                </button>
            </div>

            <!-- Pricing Box: Kartu Putih Ber-Border Jelas -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-md p-6 sm:p-8 space-y-6 reveal-on-scroll stagger-1">
                <!-- Kecepatan Row -->
                <div class="flex flex-wrap items-center gap-3 pb-6 border-b border-slate-200">
                    <span class="text-xs font-black uppercase text-slate-500 tracking-wider mr-2">
                        Kecepatan
                    </span>
                    <button type="button"
                            @click="activeSpeed = 'reguler'"
                            :class="activeSpeed === 'reguler' ? 'bg-[#0284C7] text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition-all text-center">
                        <div>Reguler</div>
                        <div class="text-[10px] opacity-90 font-medium">3 Hari</div>
                    </button>
                    <button type="button"
                            @click="activeSpeed = 'one_day'"
                            :class="activeSpeed === 'one_day' ? 'bg-[#0284C7] text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition-all text-center">
                        <div>One Day</div>
                        <div class="text-[10px] opacity-90 font-medium">24 Jam</div>
                    </button>
                    <button type="button"
                            @click="activeSpeed = 'express'"
                            :class="activeSpeed === 'express' ? 'bg-[#0284C7] text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition-all text-center">
                        <div>Express</div>
                        <div class="text-[10px] opacity-90 font-medium">6 Jam</div>
                    </button>
                    <button type="button"
                            @click="activeSpeed = 'quick'"
                            :class="activeSpeed === 'quick' ? 'bg-[#0B1F3A] text-[#EAB308] ring-2 ring-[#EAB308] shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition-all text-center">
                        <div>Quick</div>
                        <div class="text-[10px] opacity-90 font-medium">3 Jam</div>
                    </button>
                </div>

                <!-- Active Speed Info Banner -->
                <div class="bg-[#F0F9FF] p-4 rounded-2xl border border-blue-100 flex items-center justify-between">
                    <div>
                        <span class="text-xs text-slate-500 block">Daftar Harga untuk Kecepatan:</span>
                        <span class="text-sm font-black text-[#0B1F3A]" x-text="speedLabel"></span>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-[#EAB308] text-[#0B1F3A]">
                        Paling Dipilih
                    </span>
                </div>

                <!-- Price Items List -->
                <div class="divide-y divide-slate-100">
                    <template x-for="(item, idx) in currentItems" :key="idx">
                        <div class="py-3.5 flex items-center justify-between text-xs sm:text-sm">
                            <span class="font-bold text-[#0B1F3A]" x-text="item.name"></span>
                            <span class="font-extrabold text-[#0284C7] font-mono" x-text="item.price"></span>
                        </div>
                    </template>
                </div>

                <!-- CTA Order from Pricing Card -->
                <div class="pt-4 border-t border-slate-200">
                    <button type="button"
                            onclick="openOrderModal()"
                            class="w-full py-3.5 rounded-2xl bg-[#EAB308] hover:bg-yellow-400 active:scale-95 text-[#0B1F3A] font-black text-sm shadow-md transition-all text-center">
                        Pesan Sekarang dengan Tarif Ini
                    </button>
                </div>
            </div>

            <!-- Notes Bawah -->
            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-slate-600 reveal-on-scroll stagger-2">
                <div class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-[#16A34A] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>Harga cucian kiloan dihitung per kilogram, berlaku seragam di seluruh 6 cabang Pekanbaru.</span>
                </div>
                <div class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-[#16A34A] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>Gratis antar jemput hingga radius 4 km dari cabang terdekat.</span>
                </div>
                <div class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-[#16A34A] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>Karpet, stroller, dan cucian satuan besar memiliki tarif tersendiri.</span>
                </div>
                <div class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-[#16A34A] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>Pilihan kecepatan pengerjaan: Reguler (3 Hari), One Day (24 Jam), Express (6 Jam), Quick (3 Jam).</span>
                </div>
            </div>
        </div>
    </section>


    <!-- ============================================================== -->
    <!-- 5. SECTION PETA & 6 CABANG OUTLET (#outlet) - Latar Putih (#FFF) -->
    <!-- ============================================================== -->
    <section id="outlet" class="scroll-mt-20 py-16 lg:py-24 bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-10 reveal-on-scroll">
                <span class="text-xs font-extrabold uppercase tracking-wider text-[#0284C7] bg-blue-50 px-3 py-1 rounded-full border border-blue-200">
                    Jaringan 6 Cabang
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#0B1F3A] mt-3">
                    Peta Lokasi & Cabang NW Express Laundry
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-2">
                    Hadir lebih dekat dengan Anda di 6 titik strategis Kota Pekanbaru. Jam operasional setiap hari: <strong>08.00–21.00 WIB</strong>.
                </p>
                <div class="mt-3 inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-[#16A34A] text-xs font-bold">
                    <span class="w-2 h-2 rounded-full bg-[#16A34A]"></span>
                    <span>Gratis Antar Jemput radius s/d 4 km dari setiap cabang!</span>
                </div>
            </div>

            <!-- 1 Peta Interaktif Utama Leaflet -->
            <div class="rounded-3xl overflow-hidden border border-slate-300 shadow-xl bg-slate-100 relative mb-12 reveal-on-scroll">
                <div id="nwMainMap" class="w-full h-[450px] sm:h-[500px] z-10"></div>
                <div class="absolute bottom-4 left-4 z-20 bg-white/95 backdrop-blur-md px-4 py-2 rounded-xl shadow-md border border-slate-200 text-xs font-bold text-[#0B1F3A] flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-[#0B1F3A] border-2 border-[#EAB308]"></span>
                    <span>6 Cabang NW Express Laundry di Pekanbaru</span>
                </div>
            </div>

            <!-- 6 Kartu Detail Cabang Outlet di Bawah Peta -->
            <div>
                <h3 class="text-lg font-black text-[#0B1F3A] mb-6 flex items-center gap-2 reveal-on-scroll">
                    <svg class="w-5 h-5 text-[#EAB308]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span>Daftar 6 Cabang NW Express Laundry</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($outlets as $index => $outlet)
                        <div class="bg-[#FDFBF7] rounded-2xl border border-slate-200 shadow-xs hover:shadow-lg transition-all overflow-hidden flex flex-col justify-between cursor-pointer group reveal-on-scroll stagger-{{ ($index % 3) + 1 }}"
                             onclick="focusOutletOnMap({{ $outlet->latitude }}, {{ $outlet->longitude }}, '{{ $outlet->name }}')">
                            <!-- Outlet Photo or Elegant Placeholder -->
                            <div class="h-44 overflow-hidden relative bg-slate-100">
                                @if ($outlet->image_url)
                                    <img src="{{ $outlet->image_url }}" alt="{{ $outlet->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-[#0B1F3A] to-[#123663] flex flex-col items-center justify-center p-4 text-center select-none group-hover:from-[#0d2749] group-hover:to-[#17457e] transition-colors">
                                        <div class="w-12 h-12 rounded-2xl bg-white/10 border border-[#EAB308]/30 flex items-center justify-center text-[#EAB308] mb-2 shadow-xs">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                        </div>
                                        <span class="text-xs font-black text-white tracking-tight line-clamp-1">NW Express Laundry</span>
                                        <span class="text-[10px] font-bold text-[#EAB308] mt-0.5">{{ str_replace('NW Express Laundry — ', '', $outlet->name) }}</span>
                                    </div>
                                @endif
                                <div class="absolute top-3 right-3">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#16A34A] text-white shadow-xs">
                                        Buka
                                    </span>
                                </div>
                            </div>

                            <!-- Outlet Details -->
                            <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                                <div>
                                    <h4 class="font-black text-[#0B1F3A] text-base group-hover:text-[#0284C7] transition-colors">
                                        {{ $outlet->name }}
                                    </h4>
                                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">
                                        {{ $outlet->address }}
                                    </p>
                                    <div class="mt-3 flex items-center gap-2 text-xs text-slate-600 font-semibold">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>{{ $outlet->opening_hours ?? 'Setiap hari: 08.00–21.00 WIB' }}</span>
                                    </div>
                                    <div class="mt-1 flex items-center gap-2 text-xs text-[#16A34A] font-bold font-mono">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                        <span>{{ $outlet->whatsapp }}</span>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="pt-3 border-t border-slate-200/80 flex items-center gap-2">
                                    <button type="button"
                                            onclick="event.stopPropagation(); openOrderModal({{ $outlet->id }})"
                                            class="flex-1 py-2.5 rounded-xl bg-[#EAB308] hover:bg-yellow-400 active:scale-95 text-[#0B1F3A] font-black text-xs transition-all text-center shadow-xs">
                                        Pesan di Cabang Ini
                                    </button>
                                    <a href="{{ $outlet->directions_url }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       onclick="event.stopPropagation()"
                                       class="p-2.5 rounded-xl border border-slate-300 hover:bg-white text-[#0B1F3A] transition-colors"
                                       title="Buka profil Google Maps / rute cabang">
                                        <svg class="w-4 h-4 text-[#0284C7]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>


    <!-- ============================================================== -->
    <!-- 6. SECTION FORM PEMESANAN (SPLIT 2 KOLOM) (#pesan-laundry)    -->
    <!-- Latar Deep Navy (#0B1F3A) Penuh                               -->
    <!-- ============================================================== -->
    <section id="pesan-laundry" class="scroll-mt-20 py-16 lg:py-24 bg-[#0B1F3A] text-white border-t border-slate-800 relative overflow-hidden">
        <!-- Glow Decoration -->
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-[#0284C7]/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-[#EAB308]/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

                <!-- Kolom Kiri: lg:col-span-5 -->
                <div class="lg:col-span-5 space-y-6 reveal-on-scroll">
                    <div>
                        <span class="text-xs font-black uppercase tracking-wider text-[#EAB308] block mb-2">
                            — FORM PESAN
                        </span>
                        <h2 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                            Pesan antar jemput
                        </h2>
                        <p class="text-sm text-slate-300 mt-3 leading-relaxed">
                            Layanan antar jemput cucian praktis untuk seluruh area Pekanbaru. Kami jemput ke rumah, kos, kantor, atau apartemen Anda.
                        </p>
                    </div>

                    <!-- Jam Layanan & Fasilitas -->
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-4 space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-[#EAB308] text-[#0B1F3A] flex items-center justify-center font-bold shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-white block">Jam Layanan Operasional</span>
                                <span class="text-xs text-[#EAB308] font-bold">08.00–21.00 WIB (Setiap Hari)</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 pt-2 border-t border-white/10">
                            <div class="w-8 h-8 rounded-lg bg-emerald-500 text-white flex items-center justify-center font-bold shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="text-xs text-slate-300 font-semibold">Gratis antar jemput s/d radius 4 km dari cabang pilihan</span>
                        </div>
                    </div>

                    <!-- Kotak Visual Berbingkai Emas -->
                    <div class="rounded-3xl border-2 border-[#EAB308]/60 overflow-hidden shadow-2xl relative bg-slate-900 group">
                        <div class="w-full bg-gradient-to-br from-[#0B1F3A] via-[#123663] to-[#0284C7] p-6 flex flex-col justify-between select-none">
                            <!-- Top Header: Badge NW & Badge Pekanbaru -->
                            <div class="flex items-center justify-between mb-3">
                                <div class="w-10 h-10 rounded-xl bg-white/10 border border-[#EAB308]/40 flex items-center justify-center text-[#EAB308] font-black text-sm shadow-sm backdrop-blur-sm">
                                    NW
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-[#EAB308] text-[#0B1F3A] uppercase tracking-wider shadow-sm">
                                    Pekanbaru
                                </span>
                            </div>

                            <!-- Middle: 3 Poin Alur Antar-Jemput -->
                            <div class="space-y-3 py-3 border-y border-white/10 my-1">
                                <div class="flex items-start gap-2.5">
                                    <div class="w-5 h-5 rounded-full bg-[#EAB308]/20 text-[#EAB308] flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <span class="text-xs text-white leading-snug font-medium">Pesan online dalam 1 menit tanpa perlu timbang sendiri</span>
                                </div>
                                <div class="flex items-start gap-2.5">
                                    <div class="w-5 h-5 rounded-full bg-[#EAB308]/20 text-[#EAB308] flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </div>
                                    <span class="text-xs text-white leading-snug font-medium">Kurir menjemput langsung ke rumah, kos, atau kantor</span>
                                </div>
                                <div class="flex items-start gap-2.5">
                                    <div class="w-5 h-5 rounded-full bg-[#EAB308]/20 text-[#EAB308] flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                    </div>
                                    <span class="text-xs text-white leading-snug font-medium">Notifikasi otomatis saat cucian selesai & siap diantar</span>
                                </div>
                            </div>

                            <!-- Bottom: Info Brand -->
                            <div class="mt-2">
                                <span class="text-[11px] font-bold text-[#EAB308] uppercase tracking-wider block">Official Laundry Network</span>
                                <h4 class="text-base sm:text-lg font-black text-white mt-0.5">NW Express Laundry</h4>
                                <p class="text-xs text-slate-300 mt-0.5">6 Cabang Siap Melayani Antar-Jemput Anda.</p>
                            </div>
                        </div>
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
                    <div style="background-color: #0B1F3A; border: 2.5px solid #EAB308; width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.3); color: #EAB308; font-weight: 900; font-size: 11px;">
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
                <div style="font-family: 'Plus Jakarta Sans', sans-serif; padding: 4px; min-width: 220px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <span style="font-size: 9px; font-weight: 800; background: #16A34A; color: white; padding: 2px 8px; border-radius: 9999px; text-transform: uppercase;">Buka</span>
                        <span style="font-size: 10px; color: #64748B;">08.00–21.00 WIB</span>
                    </div>
                    <h4 style="font-weight: 900; color: #0B1F3A; font-size: 13px; margin: 0 0 4px 0;">${outlet.name}</h4>
                    <p style="font-size: 11px; color: #475569; margin: 0 0 8px 0; line-height: 1.4;">${outlet.address}</p>
                    <div style="font-size: 11px; font-weight: bold; color: #16A34A; margin-bottom: 8px;">WA: ${outlet.whatsapp}</div>
                    <div style="display: flex; gap: 6px;">
                        <button onclick="openOrderModal(${outlet.id})" style="flex: 1; background: #EAB308; color: #0B1F3A; border: none; padding: 6px 10px; border-radius: 8px; font-weight: 800; font-size: 11px; cursor: pointer;">
                            Pesan di Cabang Ini
                        </button>
                        <a href="${directionsLink}" target="_blank" rel="noopener noreferrer" style="background: #0284C7; color: white; padding: 6px 10px; border-radius: 8px; font-weight: 700; font-size: 11px; text-decoration: none; display: flex; align-items: center;">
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
        mapInstance.flyTo([lat, lng], 15, { duration: 1.2 });
        if (markersMap[name]) {
            setTimeout(() => {
                markersMap[name].openPopup();
            }, 600);
        }
    }
</script>
@endpush
