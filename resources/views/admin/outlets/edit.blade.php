@extends('layouts.admin')

@section('title', 'Edit Outlet ' . $outlet->name . ' - NWlaundry Admin')
@section('header_title', 'Edit Data Outlet: ' . $outlet->name)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="bg-white p-8 rounded-3xl border border-stone-200 shadow-xs">
        <div class="border-b border-stone-200 pb-4 mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#0B2545]">Formulir Edit Cabang Outlet</h2>
                <p class="text-xs text-slate-500">Perubahan data akan langsung memperbarui tampilan pada peta Leaflet dan kartu cabang.</p>
            </div>
            <a href="{{ route('admin.outlets.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                &larr; Kembali ke Daftar
            </a>
        </div>

        <form method="POST" action="{{ route('admin.outlets.update', $outlet) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Cabang Outlet <span class="text-rose-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $outlet->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>

                <div>
                    <label for="whatsapp" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nomor WhatsApp Resmi <span class="text-rose-500">*</span></label>
                    <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $outlet->whatsapp) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>
            </div>

            <div>
                <label for="address" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Alamat Lengkap <span class="text-rose-500">*</span></label>
                <textarea id="address" name="address" rows="3" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">{{ old('address', $outlet->address) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label for="opening_hours" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Jam Operasional <span class="text-rose-500">*</span></label>
                    <input type="text" id="opening_hours" name="opening_hours" value="{{ old('opening_hours', $outlet->opening_hours) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>

                <div>
                    <label for="latitude" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Latitude (Peta) <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.0000001" id="latitude" name="latitude" value="{{ old('latitude', $outlet->latitude) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>

                <div>
                    <label for="longitude" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Longitude (Peta) <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.0000001" id="longitude" name="longitude" value="{{ old('longitude', $outlet->longitude) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                </div>
            </div>

            <!-- Link Profil Google Maps -->
            <div>
                <label for="maps_url" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Link Profil Google Maps</label>
                <input type="url" id="maps_url" name="maps_url" value="{{ old('maps_url', $outlet->maps_url) }}" placeholder="Contoh: https://maps.app.goo.gl/... atau https://www.google.com/maps/place/..." class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-[#EAB308]">
                <p class="text-[11px] text-slate-500 mt-1">Opsional. Masukkan link profil tempat / bisnis resmi di Google Maps agar tombol <strong>Rute</strong> pelanggan langsung membuka profil cabang lengkap dengan foto, ulasan, dan navigasi tempat.</p>
                @if($outlet->maps_url)
                    <div class="mt-2 flex items-center gap-2">
                        <a href="{{ $outlet->maps_url }}" target="_blank" rel="noopener noreferrer" class="text-xs text-[#0284C7] hover:underline font-semibold flex items-center gap-1">
                            <span>Buka link saat ini</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Current Image & Upload -->
            <div>
                <label for="image" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Foto Outlet</label>
                <div class="flex items-center gap-4 mb-3">
                    <img id="imagePreview" src="{{ $outlet->image_url }}" alt="{{ $outlet->name }}" class="h-28 w-44 rounded-2xl object-cover border border-stone-200">
                    <div class="text-xs text-slate-500">
                        <p class="font-semibold text-slate-700">Foto saat ini</p>
                        <p class="text-[11px]">Unggah foto baru di bawah jika ingin mengganti.</p>
                    </div>
                </div>
                <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(event)" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#0B2545] file:text-white hover:file:bg-[#123663]">
            </div>

            <!-- Status Aktif Toggle -->
            <div>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $outlet->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded text-[#0B2545] focus:ring-[#EAB308]">
                    <span class="text-xs font-bold text-slate-800">Status Aktif (Tampilkan di peta & form pemesanan pelanggan)</span>
                </label>
            </div>

            <div class="pt-4 border-t border-stone-200 flex items-center justify-end gap-3">
                <a href="{{ route('admin.outlets.index') }}" class="px-5 py-2.5 rounded-xl border border-stone-300 text-slate-700 text-xs font-bold hover:bg-stone-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0B2545] hover:bg-[#123663] text-white text-xs font-bold transition-colors shadow-xs">
                    Simpan Perubahan Outlet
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
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
