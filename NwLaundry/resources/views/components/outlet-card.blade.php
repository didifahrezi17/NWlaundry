@props(['outlet'])

@php
    $mapsUrl = "https://www.google.com/maps/dir/?api=1&destination={$outlet->latitude},{$outlet->longitude}";
    $waUrl = "https://wa.me/{$outlet->formatted_whatsapp}?text=Halo%20{$outlet->name},%20saya%20ingin%20bertanya%20layanan%20laundry.";
@endphp

<div class="outlet-card bg-white rounded-3xl border border-[#E7E5E4] overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between"
     data-outlet-id="{{ $outlet->id }}"
     data-outlet-name="{{ $outlet->name }}"
     data-lat="{{ $outlet->latitude }}"
     data-lng="{{ $outlet->longitude }}">
    
    <div>
        <!-- Photo or Elegant Placeholder -->
        <div class="relative h-48 w-full overflow-hidden bg-stone-100">
            @if ($outlet->image_url)
                <img src="{{ $outlet->image_url }}" alt="{{ $outlet->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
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
            <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-[11px] font-bold bg-[#16A34A] text-white shadow-xs flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                Buka
            </span>
        </div>

        <!-- Info -->
        <div class="p-6 space-y-3">
            <h3 class="text-lg font-bold text-[#0B2545] leading-snug">
                {{ $outlet->name }}
            </h3>

            <div class="space-y-2 text-xs text-[#64748B]">
                <div class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-[#0B2545] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="leading-relaxed">{{ $outlet->address }}</span>
                </div>

                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-[#0B2545] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ $outlet->opening_hours }}</span>
                </div>

                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                    </svg>
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="font-mono text-emerald-700 hover:underline">
                        {{ $outlet->whatsapp }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="p-6 pt-0 grid grid-cols-2 gap-2">
        <a href="{{ $mapsUrl }}" target="_blank" rel="noopener" class="py-2.5 px-3 rounded-xl border border-stone-200 hover:bg-stone-50 text-slate-700 font-semibold text-xs flex items-center justify-center gap-1.5 transition-colors">
            <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
            </svg>
            <span>Petunjuk Arah</span>
        </a>

        <button type="button" onclick="selectOutletForOrder({{ $outlet->id }}, '{{ addslashes($outlet->name) }}')" class="py-2.5 px-3 rounded-xl bg-[#EAB308] hover:bg-yellow-500 active:bg-yellow-600 text-[#0F172A] font-bold text-xs flex items-center justify-center gap-1 shadow-xs transition-colors">
            <span>Pesan di Sini</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </button>
    </div>
</div>
