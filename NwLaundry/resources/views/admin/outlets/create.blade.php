@extends('layouts.admin')

@section('title', 'Tambah Outlet Baru - NWlaundry Admin')
@section('header_title', 'Tambah Cabang Outlet Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="bg-white p-8 rounded-3xl border border-stone-200 shadow-xs">
        <div class="border-b border-stone-200 pb-4 mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#0B2545]">Formulir Tambah Outlet</h2>
                <p class="text-xs text-slate-500">Data outlet ini akan langsung ditampilkan pada peta Leaflet dan kartu cabang pelanggan.</p>
            </div>
            <a href="{{ route('admin.outlets.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                &larr; Kembali ke Daftar
            </a>
        </div>

        <form method="POST" action="{{ route('admin.outlets.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Cabang Outlet <span class="text-rose-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: NWlaundry Outlet Dago (Pusat)" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>

                <div>
                    <label for="whatsapp" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nomor WhatsApp Resmi <span class="text-rose-500">*</span></label>
                    <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" required placeholder="Contoh: 081234567891" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>
            </div>

            <div>
                <label for="address" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Alamat Lengkap <span class="text-rose-500">*</span></label>
                <textarea id="address" name="address" rows="3" required placeholder="Jl. Ir. H. Juanda No. 102, Dago, Coblong, Kota Bandung, Jawa Barat 40132" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">{{ old('address') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label for="opening_hours" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Jam Operasional <span class="text-rose-500">*</span></label>
                    <input type="text" id="opening_hours" name="opening_hours" value="{{ old('opening_hours', 'Setiap hari: 08.00–21.00 WIB') }}" required placeholder="08.00–21.00 WIB" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>

                <div>
                    <label for="latitude" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Latitude (Peta) <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.0000001" id="latitude" name="latitude" value="{{ old('latitude', '0.4850000') }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>

                <div>
                    <label for="longitude" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Longitude (Peta) <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.0000001" id="longitude" name="longitude" value="{{ old('longitude', '101.4350000') }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>
            </div>

            <!-- Link Profil Google Maps -->
            <div>
                <label for="maps_url" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Link Profil Google Maps</label>
                <input type="url" id="maps_url" name="maps_url" value="{{ old('maps_url') }}" placeholder="Contoh: https://maps.app.goo.gl/... atau https://www.google.com/maps/place/..." class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                <p class="text-[11px] text-slate-500 mt-1">Opsional. Masukkan link profil tempat / bisnis resmi di Google Maps agar tombol <strong>Rute</strong> pelanggan langsung membuka profil cabang lengkap dengan foto, ulasan, dan navigasi tempat.</p>
            </div>

            <!-- Image Upload & Preview -->
            <div>
                <label for="image" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Foto Outlet</label>
                <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(event)" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#0B2545] file:text-white hover:file:bg-[#123663]">
                <div id="imagePreviewContainer" class="mt-3 hidden">
                    <img id="imagePreview" src="#" alt="Preview" class="h-40 rounded-2xl object-cover border border-stone-200">
                </div>
            </div>

            <!-- Status Aktif Toggle -->
            <div>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-[#0B2545] focus:ring-[#EAB308]">
                    <span class="text-xs font-bold text-slate-800">Status Aktif (Tampilkan di peta & form order)</span>
                </label>
            </div>

            <div class="pt-4 border-t border-stone-200 flex items-center justify-end gap-3">
                <a href="{{ route('admin.outlets.index') }}" class="px-5 py-2.5 rounded-xl border border-stone-300 text-slate-700 text-xs font-bold hover:bg-stone-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0B2545] hover:bg-[#123663] text-white text-xs font-bold transition-colors shadow-xs">
                    Simpan Outlet Baru
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('imagePreview');
        const container = document.getElementById('imagePreviewContainer');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                container.classList.remove('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
