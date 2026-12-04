@extends('layouts.admin')

@section('title', 'Tambah Promo Baru - NW Express Laundry Admin')
@section('header_title', 'Tambah Promo Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="bg-white p-8 rounded-3xl border border-stone-200 shadow-xs">
        <div class="border-b border-stone-200 pb-4 mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#0B2545]">Formulir Promo Baru</h2>
                <p class="text-xs text-slate-500">Promo ini akan langsung tampil di section khusus Promo pada halaman utama pelanggan.</p>
            </div>
            <a href="{{ route('admin.promos.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                &larr; Kembali ke Daftar
            </a>
        </div>

        <form method="POST" action="{{ route('admin.promos.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Judul Promo <span class="text-rose-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required placeholder="Contoh: Promo 1 – Bed Cover" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>

                <div>
                    <label for="badge" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Badge / Label Singkat</label>
                    <input type="text" id="badge" name="badge" value="{{ old('badge') }}" placeholder="Contoh: Promo Bed Cover / Diskon Spesial" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>
            </div>

            <div>
                <label for="highlight_text" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kalimat Highlight Promo <span class="text-rose-500">*</span></label>
                <input type="text" id="highlight_text" name="highlight_text" value="{{ old('highlight_text') }}" required placeholder="Contoh: Cuci 2 Bed Cover GRATIS 1 Bed Cover" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-bold text-[#0B2545] focus:ring-2 focus:ring-[#EAB308]">
                <span class="text-[11px] text-slate-400 mt-1 block">Kalimat promosi utama yang dicetak tebal / mencolok.</span>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Deskripsi Promo</label>
                <textarea id="description" name="description" rows="3" placeholder="Jelaskan keuntungan atau paket promo ini kepada pelanggan..." class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">{{ old('description') }}</textarea>
            </div>

            <div>
                <label for="terms" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Keterangan / Syarat & Ketentuan</label>
                <textarea id="terms" name="terms" rows="2" placeholder="Contoh: Promo cuci komplit berlaku untuk pelanggan non-member. Syarat dan ketentuan berlaku." class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">{{ old('terms') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="order_num" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nomor Urutan Tampilan</label>
                    <input type="number" id="order_num" name="order_num" value="{{ old('order_num', 0) }}" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>

                <div>
                    <label for="image" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Foto / Banner Opsional</label>
                    <input type="file" id="image" name="image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#0B2545] file:text-white hover:file:bg-[#123663]">
                </div>
            </div>

            <!-- Status Aktif Toggle -->
            <div>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-[#0B2545] focus:ring-[#EAB308]">
                    <span class="text-xs font-bold text-slate-800">Status Aktif (Tampilkan di website pelanggan)</span>
                </label>
            </div>

            <div class="pt-4 border-t border-stone-200 flex items-center justify-end gap-3">
                <a href="{{ route('admin.promos.index') }}" class="px-5 py-2.5 rounded-xl border border-stone-300 text-slate-700 text-xs font-bold hover:bg-stone-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0B2545] hover:bg-[#123663] text-white text-xs font-bold transition-colors shadow-xs">
                    Simpan Promo Baru
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
