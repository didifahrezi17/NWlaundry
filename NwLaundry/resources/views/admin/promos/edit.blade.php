@extends('layouts.admin')

@section('title', 'Edit Promo ' . $promo->title . ' - NW Express Laundry Admin')
@section('header_title', 'Edit Data Promo')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="bg-white p-8 rounded-3xl border border-stone-200 shadow-xs">
        <div class="border-b border-stone-200 pb-4 mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#0B2545]">Formulir Edit Promo</h2>
                <p class="text-xs text-slate-500">Perbarui rincian promo, highlight teks, atau syarat dan ketentuan.</p>
            </div>
            <a href="{{ route('admin.promos.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                &larr; Kembali ke Daftar
            </a>
        </div>

        <form method="POST" action="{{ route('admin.promos.update', $promo) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Judul Promo <span class="text-rose-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title', $promo->title) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>

                <div>
                    <label for="badge" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Badge / Label Singkat</label>
                    <input type="text" id="badge" name="badge" value="{{ old('badge', $promo->badge) }}" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>
            </div>

            <div>
                <label for="highlight_text" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kalimat Highlight Promo <span class="text-rose-500">*</span></label>
                <input type="text" id="highlight_text" name="highlight_text" value="{{ old('highlight_text', $promo->highlight_text) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-bold text-[#0B2545] focus:ring-2 focus:ring-[#EAB308]">
            </div>

            <div>
                <label for="description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Deskripsi Promo</label>
                <textarea id="description" name="description" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">{{ old('description', $promo->description) }}</textarea>
            </div>

            <div>
                <label for="terms" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Keterangan / Syarat & Ketentuan</label>
                <textarea id="terms" name="terms" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">{{ old('terms', $promo->terms) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="order_num" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nomor Urutan Tampilan</label>
                    <input type="number" id="order_num" name="order_num" value="{{ old('order_num', $promo->order_num) }}" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>

                <div>
                    <label for="image" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Foto / Banner</label>
                    <input type="file" id="image" name="image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#0B2545] file:text-white hover:file:bg-[#123663]">
                </div>
            </div>

            <!-- Status Aktif Toggle -->
            <div>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $promo->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded text-[#0B2545] focus:ring-[#EAB308]">
                    <span class="text-xs font-bold text-slate-800">Status Aktif (Tampilkan di website pelanggan)</span>
                </label>
            </div>

            <div class="pt-4 border-t border-stone-200 flex items-center justify-end gap-3">
                <a href="{{ route('admin.promos.index') }}" class="px-5 py-2.5 rounded-xl border border-stone-300 text-slate-700 text-xs font-bold hover:bg-stone-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0B2545] hover:bg-[#123663] text-white text-xs font-bold transition-colors shadow-xs">
                    Simpan Perubahan Promo
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
