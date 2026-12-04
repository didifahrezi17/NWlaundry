@props(['service', 'activeSpeed' => 'reguler'])

@php
    $regPrice = $service->prices->firstWhere('speed_type', 'reguler');
    $oneDayPrice = $service->prices->firstWhere('speed_type', 'one_day');
    $expressPrice = $service->prices->firstWhere('speed_type', 'express');
    $kilatPrice = $service->prices->firstWhere('speed_type', 'kilat');

    $activePriceObj = match($activeSpeed) {
        'one_day' => $oneDayPrice,
        'express' => $expressPrice,
        'kilat' => $kilatPrice,
        default => $regPrice,
    };
@endphp

<div class="service-card group bg-white rounded-3xl border border-[#E7E5E4] overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between"
     data-category="{{ $service->category?->slug }}"
     data-service-id="{{ $service->id }}"
     data-service-name="{{ $service->name }}"
     data-unit="{{ $service->unit }}"
     data-price-reguler="{{ $regPrice?->price ?? 0 }}"
     data-price-one_day="{{ $oneDayPrice?->price ?? 0 }}"
     data-price-express="{{ $expressPrice?->price ?? 0 }}"
     data-price-kilat="{{ $kilatPrice?->price ?? 0 }}">
    
    <div>
        <!-- Image & Category Tag -->
        <div class="relative h-48 w-full overflow-hidden bg-stone-100">
            <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
            
            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-white/90 backdrop-blur-md text-[#0B2545] shadow-xs">
                {{ $service->category?->name ?? 'Layanan' }}
            </span>
            
            <div class="absolute bottom-3 left-3 right-3 text-white">
                <span class="text-[11px] text-white/80 block">Satuan Perhitungan:</span>
                <span class="text-xs font-bold uppercase tracking-wider bg-[#EAB308] text-[#0F172A] px-2 py-0.5 rounded-md inline-block">
                    / {{ $service->unit }}
                </span>
            </div>
        </div>

        <!-- Body -->
        <div class="p-6">
            <h3 class="text-lg font-bold text-[#0F172A] group-hover:text-[#0B2545] transition-colors mb-2">
                {{ $service->name }}
            </h3>
            <p class="text-xs text-[#64748B] leading-relaxed line-clamp-3 mb-4">
                {{ $service->description }}
            </p>

            <!-- Price Tier Badges Preview -->
            <div class="bg-[#FDFBF7] p-3.5 rounded-2xl border border-[#E7E5E4] space-y-2">
                <div class="flex items-baseline justify-between">
                    <span class="text-[11px] font-medium text-slate-500 speed-title-label">Tarif ({{ ucfirst(str_replace('_', ' ', $activeSpeed)) }}):</span>
                    <span class="text-base font-extrabold text-[#0B2545] speed-price-display">
                        Rp {{ number_format($activePriceObj?->price ?? 0, 0, ',', '.') }}
                        <span class="text-[10px] font-normal text-slate-500">/{{ $service->unit }}</span>
                    </span>
                </div>
                <div class="flex items-center justify-between text-[11px] text-slate-500 border-t border-stone-200/80 pt-2">
                    <span>Estimasi Selesai:</span>
                    <span class="font-semibold text-emerald-700 speed-duration-display">
                        {{ $activePriceObj?->estimated_duration ?? '2-3 Hari' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Action -->
    <div class="p-6 pt-0">
        <button type="button" onclick="selectServiceForOrder({{ $service->id }}, '{{ addslashes($service->name) }}', '{{ $service->unit }}', {{ $regPrice?->price ?? 0 }})" class="w-full py-2.5 px-4 rounded-xl bg-[#0B2545] hover:bg-[#123663] active:bg-[#07192f] text-white font-bold text-xs flex items-center justify-center gap-2 shadow-xs transition-colors">
            <svg class="w-4 h-4 text-[#EAB308]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Pesan Layanan Ini</span>
        </button>
    </div>
</div>
