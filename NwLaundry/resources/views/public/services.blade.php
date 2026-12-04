@extends('layouts.app')

@section('title', 'Katalog Layanan & Tarif - NWlaundry')
@section('meta_description', 'Lihat katalog 9 layanan laundry profesional NWlaundry dengan 4 pilihan kecepatan: Reguler, One Day, Express, dan Kilat 4 Jam.')

@section('content')
<div class="bg-[#FDFBF7] py-12 lg:py-16 border-b border-[#E7E5E4]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="text-xs font-bold uppercase tracking-wider text-[#0B2545] bg-[#0B2545]/10 px-3.5 py-1 rounded-full">
                Katalog Lengkap
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#0F172A] mt-3">
                Layanan & Tarif Harga NWlaundry
            </h1>
            <p class="text-sm text-[#64748B] mt-2">
                Pilih dari 9 spesialisasi layanan pencucian kami. Seluruh layanan diproses menggunakan mesin modern dan deterjen ramah serat dengan jaminan garansi cuci ulang.
            </p>
        </div>

        <!-- Filter Controls -->
        <div class="bg-white p-6 rounded-3xl border border-[#E7E5E4] shadow-xs mb-10 space-y-6">
            <!-- Categories -->
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">
                    Kategori Layanan:
                </label>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('services.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ empty($selectedCategory) ? 'bg-[#0B2545] text-white shadow-xs' : 'bg-stone-100 text-slate-700 hover:bg-stone-200' }}">
                        Semua Kategori ({{ $services->count() }})
                    </a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('services.index', ['kategori' => $cat->slug, 'kecepatan' => $speedType]) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $selectedCategory == $cat->slug ? 'bg-[#0B2545] text-white shadow-xs' : 'bg-stone-100 text-slate-700 hover:bg-stone-200' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Speed selector -->
            <div class="pt-4 border-t border-stone-200">
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">
                    Pilihan Kecepatan:
                </label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach (['reguler' => ['title' => 'Reguler', 'sub' => '2-3 Hari'], 'one_day' => ['title' => 'One Day', 'sub' => '24 Jam'], 'express' => ['title' => 'Express', 'sub' => '8 Jam'], 'kilat' => ['title' => 'Kilat', 'sub' => '4 Jam']] as $key => $info)
                        <a href="{{ route('services.index', ['kategori' => $selectedCategory, 'kecepatan' => $key]) }}" class="p-3 rounded-2xl transition-all {{ $speedType == $key ? 'border-2 border-[#EAB308] bg-yellow-50/50 shadow-xs' : 'border border-stone-200 bg-white hover:bg-stone-50' }}">
                            <span class="block text-xs font-bold text-[#0B2545]">{{ $info['title'] }}</span>
                            <span class="block text-[11px] text-slate-500">{{ $info['sub'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Grid Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($services as $srv)
                <x-service-card :service="$srv" :activeSpeed="$speedType" />
            @empty
                <div class="col-span-3 text-center py-16 bg-white rounded-3xl border border-dashed border-stone-300">
                    <p class="text-slate-500 text-sm">Tidak ada layanan yang ditemukan untuk filter yang dipilih.</p>
                </div>
            @endforelse
        </div>

        <!-- Bottom CTA Box -->
        <div class="mt-16 bg-[#0B2545] text-white rounded-3xl p-8 sm:p-12 text-center max-w-4xl mx-auto shadow-xl">
            <h3 class="text-2xl font-bold mb-3">Siap Menyerahkan Cucian Anda kepada NWlaundry?</h3>
            <p class="text-slate-300 text-xs sm:text-sm max-w-xl mx-auto mb-6">
                Tim kurir kami siap menjemput cucian ke lokasi Anda. Nikmati kemudahan layanan laundry profesional di 6 cabang outlet kami.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('home') }}#pesan-laundry" class="px-6 py-3.5 bg-[#EAB308] hover:bg-yellow-500 text-[#0F172A] font-extrabold text-sm rounded-xl shadow-md transition-all">
                    Pesan Antar-Jemput Sekarang
                </a>
                <a href="{{ route('outlets.index') }}" class="px-6 py-3.5 bg-white/10 hover:bg-white/20 text-white font-bold text-sm rounded-xl transition-all">
                    Lihat Peta 5 Outlet
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
