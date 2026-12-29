@extends('layouts.admin')

@section('title', 'Pengaturan Profil Usaha - NW Express Laundry')
@section('header_title', 'Pengaturan Profil Usaha')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-2xs">
        <div class="border-b border-slate-200 pb-4 mb-6">
            <h2 class="text-base font-black text-[#0B1F3A]">Identitas Brand & Informasi Bisnis</h2>
            <p class="text-xs text-slate-500">Sesuaikan nama brand, teks hero landing page, hotline pusat, radius gratis ongkir, dan ketentuan layanan.</p>
        </div>

        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Brand Name & Logo -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="brand_name" class="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-2">Nama Brand Usaha <span class="text-rose-500">*</span></label>
                    <input type="text" id="brand_name" name="brand_name" value="{{ old('brand_name', $profile->brand_name ?? 'NW Express Laundry') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs text-[#0B1F3A] focus:ring-2 focus:ring-[#EAB308]">
                </div>

                <div>
                    <label for="logo" class="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-2">Logo Usaha</label>
                    <div class="flex items-center gap-3 mb-2">
                        @if ($profile->logo_url)
                            <img id="logoPreview" src="{{ $profile->logo_url }}" alt="Logo" class="h-10 w-auto object-contain border border-slate-200 rounded-lg p-1 bg-slate-50">
                        @else
                            <div id="logoPreviewPlaceholder" class="w-10 h-10 rounded-2xl bg-[#0B1F3A] text-white flex items-center justify-center font-bold text-sm">
                                <span class="text-[#EAB308]">NW</span>
                            </div>
                            <img id="logoPreview" src="#" alt="Preview" class="h-10 w-auto object-contain border border-slate-200 rounded-lg p-1 bg-slate-50 hidden">
                        @endif
                        <span class="text-[11px] text-slate-400">PNG / JPG / WEBP max 2MB</span>
                    </div>
                    <input type="file" id="logo" name="logo" accept="image/png,image/jpeg,image/webp" onchange="previewLogo(event)" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#0B1F3A] file:text-white hover:file:bg-[#123663]">
                </div>
            </div>

            <!-- Hero Section Texts -->
            <div class="space-y-4 pt-4 border-t border-slate-200">
                <h3 class="text-xs font-black uppercase tracking-wider text-[#0B1F3A]">
                    Teks Hero Landing Page (Pelanggan)
                </h3>

                <div>
                    <label for="hero_title" class="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Slogan / Headline Utama <span class="text-rose-500">*</span></label>
                    <input type="text" id="hero_title" name="hero_title" value="{{ old('hero_title', $profile->hero_title ?? 'BERSIH, RAPI, WANGI & CEPAT, KAMI SOLUSINYA!') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs text-[#0B1F3A] focus:ring-2 focus:ring-[#EAB308]">
                </div>

                <div>
                    <label for="hero_subtitle" class="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Deskripsi Usaha / Subheadline Hero <span class="text-rose-500">*</span></label>
                    <textarea id="hero_subtitle" name="hero_subtitle" rows="3" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs text-[#0B1F3A] focus:ring-2 focus:ring-[#EAB308]">{{ old('hero_subtitle', $profile->hero_subtitle) }}</textarea>
                </div>

                <div>
                    <label for="promotion_text" class="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Teks Badge Promo Kecil</label>
                    <input type="text" id="promotion_text" name="promotion_text" value="{{ old('promotion_text', $profile->promotion_text ?? 'Gratis Antar Jemput (Radius 4 km) se-Pekanbaru') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs text-[#0B1F3A] focus:ring-2 focus:ring-[#EAB308]">
                </div>
            </div>

            <!-- Contact & Operation Info -->
            <div class="space-y-4 pt-4 border-t border-slate-200">
                <h3 class="text-xs font-black uppercase tracking-wider text-[#0B1F3A]">
                    Hotline Pusat & Pengaturan Antar Jemput
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="main_whatsapp" class="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Hotline Antar Jemput <span class="text-rose-500">*</span></label>
                        <input type="text" id="main_whatsapp" name="main_whatsapp" value="{{ old('main_whatsapp', $profile->main_whatsapp ?? '0852-7413-2311') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-mono font-bold text-[#16A34A] focus:ring-2 focus:ring-[#EAB308]">
                        <span class="text-[10px] text-slate-400 mt-1 block">Nomor WA tombol hotline</span>
                    </div>

                    <div>
                        <label for="pickup_radius" class="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Radius Gratis Ongkir <span class="text-rose-500">*</span></label>
                        <input type="text" id="pickup_radius" name="pickup_radius" value="{{ old('pickup_radius', $profile->pickup_radius ?? '4 km') }}" required placeholder="4 km" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs text-[#0B1F3A] focus:ring-2 focus:ring-[#EAB308]">
                        <span class="text-[10px] text-slate-400 mt-1 block">Jarak gratis antar-jemput</span>
                    </div>

                    <div>
                        <label for="operating_hours" class="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Jam Operasional <span class="text-rose-500">*</span></label>
                        <input type="text" id="operating_hours" name="operating_hours" value="{{ old('operating_hours', $profile->operating_hours ?? 'Setiap hari: 08.00–21.00 WIB') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs text-[#0B1F3A] focus:ring-2 focus:ring-[#EAB308]">
                        <span class="text-[10px] text-slate-400 mt-1 block">Jam buka seluruh outlet</span>
                    </div>
                </div>

                <div>
                    <label for="business_address" class="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Alamat Kantor Pusat / Kota <span class="text-rose-500">*</span></label>
                    <textarea id="business_address" name="business_address" rows="2" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs text-[#0B1F3A] focus:ring-2 focus:ring-[#EAB308]">{{ old('business_address', $profile->business_address ?? 'Kota Pekanbaru, Riau') }}</textarea>
                </div>
            </div>

            <!-- Program Undian & S&K Info -->
            <div class="space-y-4 pt-4 border-t border-slate-200">
                <h3 class="text-xs font-black uppercase tracking-wider text-[#0B1F3A]">
                    Program Undian Pelanggan & Syarat Ketentuan
                </h3>

                <div class="p-4 rounded-xl bg-[#FDFBF7] border border-slate-200 text-xs space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#EAB308]"></span>
                        <span class="font-bold text-[#0B1F3A]">Program Undian Ten Ten:</span>
                        <span class="text-slate-600">Diselenggarakan setiap 6 bulan sekali. Syarat: unduh aplikasi Ten Ten di Google Play Store.</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#16A34A]"></span>
                        <span class="font-bold text-[#0B1F3A]">Jaminan Layanan:</span>
                        <span class="text-slate-600">Satu customer satu mesin, pemeriksaan sebelum cuci, update WhatsApp, garansi pakaian tidak tertukar/hilang.</span>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end">
                <button type="submit" class="px-6 py-3 rounded-xl bg-[#EAB308] hover:bg-yellow-400 text-[#0B1F3A] text-xs font-black transition-all shadow-xs">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function previewLogo(event) {
        const input = event.target;
        const preview = document.getElementById('logoPreview');
        const placeholder = document.getElementById('logoPreviewPlaceholder');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
