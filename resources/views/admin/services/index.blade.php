@extends('layouts.admin')

@section('title', 'Manajemen Layanan & Harga - NW Express Laundry')
@section('header_title', 'Manajemen Layanan & Harga')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-2xs">
        <div>
            <h2 class="text-base font-black text-[#0B1F3A]">Katalog Layanan & Matriks 4 Kecepatan ({{ $services->count() }})</h2>
            <p class="text-xs text-slate-500">Kelola tarif untuk 4 kecepatan layanan: Reguler (3 Hari), One Day (24 Jam), Express (6 Jam), Quick (3 Jam).</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="px-5 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#123663] text-white font-bold text-xs flex items-center gap-2 shadow-2xs transition-colors self-start sm:self-auto">
            <svg class="w-4 h-4 text-[#EAB308]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Layanan Baru</span>
        </a>
    </div>

    <!-- Services Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-600 font-bold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Foto & Layanan</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4 text-center">Satuan</th>
                        <th class="p-4 text-right">Reguler (3 Hari)</th>
                        <th class="p-4 text-right">One Day (24 Jam)</th>
                        <th class="p-4 text-right">Express (6 Jam)</th>
                        <th class="p-4 text-right">Quick (3 Jam)</th>
                        <th class="p-4 text-center">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($services as $srv)
                        @php
                            $pReg = $srv->prices->firstWhere('speed_type', 'reguler');
                            $pOne = $srv->prices->firstWhere('speed_type', 'one_day');
                            $pExp = $srv->prices->firstWhere('speed_type', 'express');
                            $pKil = $srv->prices->firstWhere('speed_type', 'kilat') ?? $srv->prices->firstWhere('speed_type', 'quick');
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    @if($srv->image_url)
                                        <img src="{{ $srv->image_url }}" alt="{{ $srv->name }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0 shadow-2xs">
                                    @else
                                        <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200 flex flex-col items-center justify-center p-1 text-center shrink-0">
                                            <svg class="w-4 h-4 text-slate-400 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            <span class="text-[9px] font-bold text-slate-400 leading-tight">Belum ada foto</span>
                                        </div>
                                    @endif
                                    <div>
                                        <span class="font-bold text-[#0B1F3A] block text-sm">{{ $srv->name }}</span>
                                        <span class="text-[11px] text-slate-400 line-clamp-1 max-w-xs">{{ $srv->description }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                                    {{ $srv->category?->name ?? 'Umum' }}
                                </span>
                            </td>
                            <td class="p-4 text-center font-bold text-[#0B1F3A]">
                                /{{ $srv->unit }}
                            </td>
                            <td class="p-4 text-right font-mono font-bold text-slate-700">
                                {{ $pReg ? 'Rp ' . number_format($pReg->price, 0, ',', '.') : '-' }}
                            </td>
                            <td class="p-4 text-right font-mono font-bold text-slate-700">
                                {{ $pOne ? 'Rp ' . number_format($pOne->price, 0, ',', '.') : '-' }}
                            </td>
                            <td class="p-4 text-right font-mono font-bold text-slate-700">
                                {{ $pExp ? 'Rp ' . number_format($pExp->price, 0, ',', '.') : '-' }}
                            </td>
                            <td class="p-4 text-right font-mono font-black text-[#0B1F3A]">
                                {{ $pKil ? 'Rp ' . number_format($pKil->price, 0, ',', '.') : '-' }}
                            </td>
                            <td class="p-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $srv->is_active ? 'bg-emerald-100 text-[#16A34A]' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $srv->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.services.edit', $srv) }}" class="p-1.5 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 transition-colors" title="Edit Layanan & Tarif">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.services.destroy', $srv) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan {{ $srv->name }}?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg bg-slate-100 text-slate-500 hover:text-red-600 hover:bg-red-50 transition-colors" title="Hapus Layanan">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-8 text-center text-slate-400">
                                Belum ada data layanan laundry.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
