@extends('layouts.admin')

@section('title', 'Edit Layanan ' . $service->name . ' - NWlaundry Admin')
@section('header_title', 'Edit Layanan & Tarif: ' . $service->name)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="bg-white p-8 rounded-3xl border border-stone-200 shadow-xs">
        <div class="border-b border-stone-200 pb-4 mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#0B2545]">Formulir Edit Layanan & Tarif</h2>
                <p class="text-xs text-slate-500">Perubahan harga langsung tercermin pada katalog dan kalkulator pelanggan.</p>
            </div>
            <a href="{{ route('admin.services.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                &larr; Kembali ke Daftar
            </a>
        </div>

        <form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Basic Service Info -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="sm:col-span-2">
                    <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Layanan <span class="text-rose-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $service->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>

                <div>
                    <label for="service_category_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kategori <span class="text-rose-500">*</span></label>
                    <select id="service_category_id" name="service_category_id" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white focus:ring-2 focus:ring-[#EAB308]">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('service_category_id', $service->service_category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="unit" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Satuan Perhitungan <span class="text-rose-500">*</span></label>
                    <input type="text" id="unit" name="unit" value="{{ old('unit', $service->unit) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                    <span class="text-[11px] text-slate-400 mt-1 block">Contoh: kg untuk kiloan, pcs untuk kemeja/bed cover.</span>
                </div>

                <div>
                    <label for="image" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Foto Layanan</label>
                    <div class="flex items-center gap-3 mb-3">
                        @if($service->image)
                            <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="w-14 h-14 rounded-xl object-cover border border-slate-200 shrink-0 shadow-2xs">
                            <div class="flex-1">
                                <span class="text-xs font-bold text-[#0B1F3A] block">Foto Terpasang</span>
                                <span class="text-[11px] text-slate-400 block mb-1.5">Pilih file baru di bawah jika ingin mengganti foto.</span>
                                <button type="submit"
                                        form="delete-service-photo-form"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus foto layanan {{ $service->name }}?')"
                                        class="inline-flex items-center gap-1.5 bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors shadow-2xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    <span>Hapus Foto</span>
                                </button>
                            </div>
                        @else
                            <div class="w-14 h-14 rounded-xl bg-slate-100 border border-slate-200 flex flex-col items-center justify-center text-slate-400 shrink-0">
                                <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="text-[8px] font-bold uppercase leading-none">Kosong</span>
                            </div>
                            <div>
                                <span class="text-xs font-semibold text-slate-500 block">Belum ada foto</span>
                                <span class="text-[11px] text-slate-400">Unggah foto format JPG, PNG, atau WEBP.</span>
                            </div>
                        @endif
                    </div>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#0B1F3A] file:text-white hover:file:bg-[#123663] cursor-pointer">
                    <span class="text-[11px] text-slate-400 mt-1 block">Format: JPG, PNG, atau WEBP (Maksimal 2MB).</span>
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Deskripsi Layanan</label>
                <textarea id="description" name="description" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">{{ old('description', $service->description) }}</textarea>
            </div>

            <!-- 4 SPEED TARIFF CONFIGURATION -->
            @php
                $pReg = $service->prices->firstWhere('speed_type', 'reguler');
                $pOne = $service->prices->firstWhere('speed_type', 'one_day');
                $pExp = $service->prices->firstWhere('speed_type', 'express');
                $pKil = $service->prices->firstWhere('speed_type', 'kilat');
            @endphp

            <div class="bg-stone-50 p-6 rounded-2xl border border-stone-200 space-y-4">
                <div class="border-b border-stone-200 pb-2">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#0B2545]">
                        Tarif Harga 4 Kecepatan Pengerjaan
                    </h3>
                    <p class="text-[11px] text-slate-500">Perubahan harga di sini otomatis tersinkronisasi ke katalog dan kalkulator order.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Reguler -->
                    <div class="bg-white p-4 rounded-xl border border-stone-200 space-y-2">
                        <span class="text-xs font-bold text-slate-800 block">1. Tarif Reguler</span>
                        <div>
                            <label class="text-[10px] text-slate-400 font-semibold block mb-1">Harga (Rp)</label>
                            <input type="number" step="1" min="0" name="prices[reguler][price]" value="{{ old('prices.reguler.price', $pReg?->price ?? 5000) }}" required class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs font-mono font-bold">
                        </div>
                        <div>
                            <label class="text-[10px] text-slate-400 font-semibold block mb-1">Estimasi Durasi</label>
                            <input type="text" name="prices[reguler][duration]" value="{{ old('prices.reguler.duration', $pReg?->estimated_duration ?? '3 Hari') }}" required class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs">
                        </div>
                    </div>

                    <!-- One Day -->
                    <div class="bg-white p-4 rounded-xl border border-stone-200 space-y-2">
                        <span class="text-xs font-bold text-blue-700 block">2. Tarif One Day</span>
                        <div>
                            <label class="text-[10px] text-slate-400 font-semibold block mb-1">Harga (Rp)</label>
                            <input type="number" step="1" min="0" name="prices[one_day][price]" value="{{ old('prices.one_day.price', $pOne?->price ?? 8000) }}" required class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs font-mono font-bold">
                        </div>
                        <div>
                            <label class="text-[10px] text-slate-400 font-semibold block mb-1">Estimasi Durasi</label>
                            <input type="text" name="prices[one_day][duration]" value="{{ old('prices.one_day.duration', $pOne?->estimated_duration ?? '24 Jam') }}" required class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs">
                        </div>
                    </div>

                    <!-- Express -->
                    <div class="bg-white p-4 rounded-xl border border-stone-200 space-y-2">
                        <span class="text-xs font-bold text-indigo-700 block">3. Tarif Express</span>
                        <div>
                            <label class="text-[10px] text-slate-400 font-semibold block mb-1">Harga (Rp)</label>
                            <input type="number" step="1" min="0" name="prices[express][price]" value="{{ old('prices.express.price', $pExp?->price ?? 12000) }}" required class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs font-mono font-bold">
                        </div>
                        <div>
                            <label class="text-[10px] text-slate-400 font-semibold block mb-1">Estimasi Durasi</label>
                            <input type="text" name="prices[express][duration]" value="{{ old('prices.express.duration', $pExp?->estimated_duration ?? '6 Jam') }}" required class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs">
                        </div>
                    </div>

                    <!-- Quick / Kilat -->
                    <div class="bg-white p-4 rounded-xl border border-stone-200 space-y-2">
                        <span class="text-xs font-bold text-amber-700 block">4. Tarif Quick (Kilat)</span>
                        <div>
                            <label class="text-[10px] text-slate-400 font-semibold block mb-1">Harga (Rp)</label>
                            <input type="number" step="1" min="0" name="prices[kilat][price]" value="{{ old('prices.kilat.price', $pKil?->price ?? 16000) }}" required class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs font-mono font-bold">
                        </div>
                        <div>
                            <label class="text-[10px] text-slate-400 font-semibold block mb-1">Estimasi Durasi</label>
                            <input type="text" name="prices[kilat][duration]" value="{{ old('prices.kilat.duration', $pKil?->estimated_duration ?? '3 Jam') }}" required class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Status Toggle -->
            <div>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded text-[#0B2545] focus:ring-[#EAB308]">
                    <span class="text-xs font-bold text-slate-800">Status Aktif (Tampilkan di katalog dan form pemesanan pelanggan)</span>
                </label>
            </div>

            <div class="pt-4 border-t border-stone-200 flex items-center justify-end gap-3">
                <a href="{{ route('admin.services.index') }}" class="px-5 py-2.5 rounded-xl border border-stone-300 text-slate-700 text-xs font-bold hover:bg-stone-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0B2545] hover:bg-[#123663] text-white text-xs font-bold transition-colors shadow-xs">
                    Simpan Perubahan Layanan
                </button>
            </div>
        </form>

        @if($service->image)
            <form id="delete-service-photo-form" method="POST" action="{{ route('admin.services.delete-photo', $service) }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endif
    </div>

</div>
@endsection
