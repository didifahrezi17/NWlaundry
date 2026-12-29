@extends('layouts.admin')

@section('title', 'Tambah Layanan Baru - NWlaundry Admin')
@section('header_title', 'Tambah Layanan & Atur Tarif')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="bg-white p-8 rounded-3xl border border-stone-200 shadow-xs">
        <div class="border-b border-stone-200 pb-4 mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#0B2545]">Formulir Layanan Baru</h2>
                <p class="text-xs text-slate-500">Layanan baru dan tarifnya akan langsung muncul di katalog publik dan kalkulator harga.</p>
            </div>
            <a href="{{ route('admin.services.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                &larr; Kembali ke Daftar
            </a>
        </div>

        <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Basic Service Info -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="sm:col-span-2">
                    <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Layanan <span class="text-rose-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Daily Kiloan" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>

                <div>
                    <label for="service_category_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kategori <span class="text-rose-500">*</span></label>
                    <select id="service_category_id" name="service_category_id" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white focus:ring-2 focus:ring-[#EAB308]">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('service_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="unit" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Satuan Perhitungan <span class="text-rose-500">*</span></label>
                    <input type="text" id="unit" name="unit" value="{{ old('unit', 'kg') }}" required placeholder="Contoh: kg, pcs, pasang, unit, meter" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                    <span class="text-[11px] text-slate-400 mt-1 block">Contoh: kg untuk kiloan, pcs untuk kemeja/bed cover, pasang untuk sepatu.</span>
                </div>

                <div>
                    <label for="image" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Foto Layanan (Opsional)</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#0B1F3A] file:text-white hover:file:bg-[#123663] cursor-pointer">
                    <span class="text-[11px] text-slate-400 mt-1 block">Format: JPG, PNG, atau WEBP (Maksimal 2MB).</span>
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Deskripsi Layanan</label>
                <textarea id="description" name="description" rows="3" placeholder="Jelaskan proses pencucian, deterjen, peruntukan bahan kain, dll." class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">{{ old('description') }}</textarea>
            </div>

            <!-- 4 SPEED TARIFF CONFIGURATION -->
            <div class="bg-stone-50 p-6 rounded-2xl border border-stone-200 space-y-4">
                <div class="border-b border-stone-200 pb-2">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#0B2545]">
                        Atur Tarif Harga 4 Tingkat Kecepatan
                    </h3>
                    <p class="text-[11px] text-slate-500">Tentukan harga per satuan dan estimasi durasi pengerjaan untuk setiap opsi kecepatan.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Reguler -->
                    <div class="bg-white p-4 rounded-xl border border-stone-200 space-y-2">
                        <span class="text-xs font-bold text-slate-800 block">1. Tarif Reguler</span>
                        <div>
                            <label class="text-[10px] text-slate-400 font-semibold block mb-1">Harga (Rp)</label>
                            <input type="number" step="1" min="0" name="prices[reguler][price]" value="{{ old('prices.reguler.price', 5000) }}" required class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs font-mono font-bold">
                        </div>
                        <div>
                            <label class="text-[10px] text-slate-400 font-semibold block mb-1">Estimasi Durasi</label>
                            <input type="text" name="prices[reguler][duration]" value="{{ old('prices.reguler.duration', '3 Hari') }}" required class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs">
                        </div>
                    </div>

                    <!-- One Day -->
                    <div class="bg-white p-4 rounded-xl border border-stone-200 space-y-2">
                        <span class="text-xs font-bold text-blue-700 block">2. Tarif One Day</span>
                        <div>
                            <label class="text-[10px] text-slate-400 font-semibold block mb-1">Harga (Rp)</label>
                            <input type="number" step="1" min="0" name="prices[one_day][price]" value="{{ old('prices.one_day.price', 8000) }}" required class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs font-mono font-bold">
                        </div>
                        <div>
                            <label class="text-[10px] text-slate-400 font-semibold block mb-1">Estimasi Durasi</label>
                            <input type="text" name="prices[one_day][duration]" value="{{ old('prices.one_day.duration', '24 Jam') }}" required class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs">
                        </div>
                    </div>

                    <!-- Express -->
                    <div class="bg-white p-4 rounded-xl border border-stone-200 space-y-2">
                        <span class="text-xs font-bold text-indigo-700 block">3. Tarif Express</span>
                        <div>
                            <label class="text-[10px] text-slate-400 font-semibold block mb-1">Harga (Rp)</label>
                            <input type="number" step="1" min="0" name="prices[express][price]" value="{{ old('prices.express.price', 12000) }}" required class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs font-mono font-bold">
                        </div>
                        <div>
                            <label class="text-[10px] text-slate-400 font-semibold block mb-1">Estimasi Durasi</label>
                            <input type="text" name="prices[express][duration]" value="{{ old('prices.express.duration', '6 Jam') }}" required class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs">
                        </div>
                    </div>

                    <!-- Quick / Kilat -->
                    <div class="bg-white p-4 rounded-xl border border-stone-200 space-y-2">
                        <span class="text-xs font-bold text-amber-700 block">4. Tarif Quick (Kilat)</span>
                        <div>
                            <label class="text-[10px] text-slate-400 font-semibold block mb-1">Harga (Rp)</label>
                            <input type="number" step="1" min="0" name="prices[kilat][price]" value="{{ old('prices.kilat.price', 16000) }}" required class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs font-mono font-bold">
                        </div>
                        <div>
                            <label class="text-[10px] text-slate-400 font-semibold block mb-1">Estimasi Durasi</label>
                            <input type="text" name="prices[kilat][duration]" value="{{ old('prices.kilat.duration', '3 Jam') }}" required class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Status Toggle -->
            <div>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-[#0B2545] focus:ring-[#EAB308]">
                    <span class="text-xs font-bold text-slate-800">Status Aktif (Tampilkan di katalog dan form pemesanan pelanggan)</span>
                </label>
            </div>

            <div class="pt-4 border-t border-stone-200 flex items-center justify-end gap-3">
                <a href="{{ route('admin.services.index') }}" class="px-5 py-2.5 rounded-xl border border-stone-300 text-slate-700 text-xs font-bold hover:bg-stone-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0B2545] hover:bg-[#123663] text-white text-xs font-bold transition-colors shadow-xs">
                    Simpan Layanan Baru
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
