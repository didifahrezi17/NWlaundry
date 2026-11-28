@extends('layouts.admin')

@section('title', 'Manajemen Cabang Outlet - NW Express Laundry')
@section('header_title', 'Manajemen Cabang Outlet')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-2xs">
        <div>
            <h2 class="text-base font-black text-[#0B1F3A]">Daftar 6 Cabang NW Express Laundry Pekanbaru</h2>
            <p class="text-xs text-slate-500">Kelola identitas cabang, no. WhatsApp admin cabang, jam operasional, titik koordinat, dan link Google Maps.</p>
        </div>
        <a href="{{ route('admin.outlets.create') }}" class="px-5 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#123663] text-white font-bold text-xs flex items-center gap-2 shadow-2xs transition-colors self-start sm:self-auto">
            <svg class="w-4 h-4 text-[#EAB308]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Outlet Baru</span>
        </a>
    </div>

    <!-- Outlets Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($outlets as $outlet)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-md transition-shadow flex flex-col justify-between">
                <div>
                    <!-- Photo or Elegant Placeholder -->
                    <div class="relative h-44 w-full bg-slate-100 overflow-hidden">
                        @if ($outlet->image_url)
                            <img src="{{ $outlet->image_url }}" alt="{{ $outlet->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-[#0B1F3A] to-[#123663] flex flex-col items-center justify-center p-4 text-center select-none">
                                <div class="w-12 h-12 rounded-2xl bg-white/10 border border-[#EAB308]/30 flex items-center justify-center text-[#EAB308] mb-2 shadow-xs">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                                <span class="text-xs font-black text-white tracking-tight line-clamp-1">NW Express Laundry</span>
                                <span class="text-[10px] font-bold text-[#EAB308] mt-0.5">{{ str_replace('NW Express Laundry — ', '', $outlet->name) }}</span>
                            </div>
                        @endif
                        <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $outlet->is_active ? 'bg-[#16A34A] text-white' : 'bg-slate-400 text-white' }}">
                            {{ $outlet->is_active ? 'Buka / Aktif' : 'Tutup' }}
                        </span>
                        <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-lg bg-black/60 backdrop-blur-xs text-white text-[11px] font-mono">
                            {{ $outlet->orders_count }} Pesanan
                        </span>
                    </div>

                    <!-- Details -->
                    <div class="p-5 space-y-2.5 text-xs">
                        <h3 class="font-black text-base text-[#0B1F3A] leading-snug">{{ $outlet->name }}</h3>
                        
                        <p class="text-slate-600 leading-relaxed">{{ $outlet->address }}</p>

                        <div class="pt-2 border-t border-slate-100 space-y-1.5 text-slate-500">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>{{ $outlet->opening_hours ?? 'Setiap hari: 08.00–21.00 WIB' }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#16A34A]" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                <span class="font-mono text-[#16A34A] font-bold">{{ $outlet->whatsapp }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-[11px] font-mono text-slate-400">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                <span>{{ $outlet->latitude }}, {{ $outlet->longitude }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="p-5 pt-0 border-t border-slate-100 flex items-center justify-between gap-2 mt-2">
                    <a href="https://www.google.com/maps/search/?api=1&query={{ $outlet->latitude }},{{ $outlet->longitude }}"
                       target="_blank"
                       rel="noopener"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-300 text-[11px] font-bold text-slate-700 hover:bg-slate-50 transition-colors">
                        <svg class="w-3.5 h-3.5 text-[#0284C7]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        <span>Maps</span>
                    </a>

                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('admin.outlets.edit', $outlet) }}" class="p-2 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 transition-colors" title="Edit Outlet">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        <form method="POST" action="{{ route('admin.outlets.destroy', $outlet) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus outlet {{ $outlet->name }}?')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-lg bg-slate-100 text-slate-500 hover:text-red-600 hover:bg-red-50 transition-colors" title="Hapus Outlet">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white p-8 rounded-2xl border border-slate-200 text-center text-slate-400">
                Belum ada data cabang outlet.
            </div>
        @endforelse
    </div>

</div>
@endsection
