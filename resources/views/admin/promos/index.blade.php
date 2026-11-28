@extends('layouts.admin')

@section('title', 'Manajemen Promo - NW Express Laundry')
@section('header_title', 'Manajemen Promo')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-2xs">
        <div>
            <h2 class="text-base font-black text-[#0B1F3A]">Daftar Promo NW Express Laundry ({{ $promos->count() }})</h2>
            <p class="text-xs text-slate-500">Kelola promo yang tampil di section promo halaman depan website.</p>
        </div>
        <a href="{{ route('admin.promos.create') }}" class="px-5 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#123663] text-white font-bold text-xs flex items-center gap-2 shadow-2xs transition-colors self-start sm:self-auto">
            <svg class="w-4 h-4 text-[#EAB308]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Promo Baru</span>
        </a>
    </div>

    <!-- Promo Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse ($promos as $promo)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-md transition-shadow flex flex-col justify-between">
                <div>
                    <!-- Promo Header -->
                    <div class="p-6 bg-[#0B1F3A] text-white relative">
                        <div class="flex items-center justify-between mb-2">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#EAB308] text-[#0B1F3A]">
                                {{ $promo->badge ?? 'Promo Spesial' }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider {{ $promo->is_active ? 'bg-[#16A34A] text-white' : 'bg-slate-500 text-white' }}">
                                {{ $promo->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <h3 class="text-base font-black tracking-tight mb-1 text-white">
                            {{ $promo->title }}
                        </h3>
                        <p class="text-lg font-black text-[#EAB308]">
                            {{ $promo->highlight_text }}
                        </p>
                    </div>

                    <!-- Details -->
                    <div class="p-6 space-y-3 text-xs">
                        @if ($promo->description)
                            <p class="text-slate-600 leading-relaxed">{{ $promo->description }}</p>
                        @endif

                        @if ($promo->terms)
                            <div class="p-3 rounded-xl bg-[#FDFBF7] border border-slate-200 text-slate-700 text-[11px]">
                                <strong>Keterangan / S&K:</strong> {{ $promo->terms }}
                            </div>
                        @endif

                        <div class="pt-2 text-slate-400 text-[11px] flex items-center justify-between">
                            <span>Urutan: #{{ $promo->order_num }}</span>
                            <span>Diperbarui: {{ $promo->updated_at ? $promo->updated_at->format('d/m/Y') : '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="p-6 pt-0 border-t border-slate-100 flex items-center justify-end gap-2 mt-2">
                    <a href="{{ route('admin.promos.edit', $promo) }}" class="p-2 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 transition-colors" title="Edit Promo">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                    <form method="POST" action="{{ route('admin.promos.destroy', $promo) }}" onsubmit="return confirm('Hapus promo ini?')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 rounded-lg bg-slate-100 text-slate-500 hover:text-red-600 hover:bg-red-50 transition-colors" title="Hapus Promo">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-2 bg-white p-8 rounded-2xl border border-slate-200 text-center text-slate-400">
                Belum ada data promo aktif.
            </div>
        @endforelse
    </div>

</div>
@endsection
