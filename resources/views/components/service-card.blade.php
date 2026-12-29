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

    $activeSpeedLabel = match($activeSpeed) {
        'one_day' => 'One Day (24 Jam)',
        'express' => 'Express (6 Jam)',
        'kilat' => 'Quick (3 Jam)',
        default => 'Reguler (3 Hari)',
    };
    $activeSpeedTitle = match($activeSpeed) {
        'one_day' => 'One Day',
        'express' => 'Express',
        'kilat' => 'Quick',
        default => 'Reguler',
    };

    $catSlug = strtolower($service->category?->slug ?? '');
    $nameLower = strtolower($service->name);
    $isKiloanIcon = str_contains($catSlug, 'kiloan') || str_contains($nameLower, 'kiloan') || strtolower($service->unit) === 'kg';
    $isBeddingIcon = str_contains($catSlug, 'bedding') || str_contains($catSlug, 'home') || str_contains($nameLower, 'bedding') || str_contains($nameLower, 'bed cover') || str_contains($nameLower, 'home');
@endphp

<div class="service-card group bg-white rounded-2xl border border-slate-200 overflow-hidden transition-colors hover:border-slate-300 flex flex-col justify-between"
     data-category="{{ $service->category?->slug }}"
     data-service-id="{{ $service->id }}"
     data-service-name="{{ $service->name }}"
     data-unit="{{ $service->unit }}"
     data-price-reguler="{{ $regPrice?->price ?? 0 }}"
     data-price-one_day="{{ $oneDayPrice?->price ?? 0 }}"
     data-price-express="{{ $expressPrice?->price ?? 0 }}"
     data-price-kilat="{{ $kilatPrice?->price ?? 0 }}">
    
    <div>
        <!-- Image -->
        <div class="relative h-48 w-full overflow-hidden bg-slate-100">
            @if($service->image_url)
                <img src="{{ $service->image_url }}" alt="{{ $service->name }}" width="600" height="360" class="w-full h-full object-cover" loading="lazy">
            @else
                <div class="w-full h-full bg-[#0B1F3A] flex flex-col items-center justify-center p-5 text-center select-none">
                    @if($isKiloanIcon)
                        <svg class="w-8 h-8 mb-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="3" stroke-width="1.8" stroke="#FFFFFF"/>
                            <circle cx="12" cy="13" r="5" stroke-width="1.8" stroke="#EAB308"/>
                            <circle cx="12" cy="13" r="2.2" stroke-width="1.5" stroke="#EAB308"/>
                        </svg>
                    @elseif($isBeddingIcon)
                        <svg class="w-8 h-8 mb-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" stroke="#FFFFFF" d="M3 10V7a2 2 0 012-2h14a2 2 0 012 2v3M3 10v9m18-9v9M3 14h18"/>
                            <rect x="5" y="8" width="5" height="4" rx="1" stroke-width="1.5" stroke="#EAB308"/>
                            <rect x="14" y="8" width="5" height="4" rx="1" stroke-width="1.5" stroke="#EAB308"/>
                        </svg>
                    @else
                        <svg class="w-8 h-8 mb-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" stroke="#FFFFFF" d="M12 4a2 2 0 100-4 2 2 0 000 4v2m-8 6l8-4 8 4-8 12-8-12z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" stroke="#EAB308" d="M12 13v7"/>
                        </svg>
                    @endif
                    <span class="text-sm font-bold text-white">{{ $service->name }}</span>
                    <span class="text-xs text-slate-300 mt-0.5">{{ $service->category?->name ?? 'Layanan Laundry' }}</span>
                </div>
            @endif
        </div>

        <!-- Body -->
        <div class="p-6">
            <div class="flex items-center justify-between gap-2 text-xs text-slate-500 font-medium mb-1.5">
                <span>{{ $service->category?->name ?? 'Layanan' }}</span>
                <span class="font-mono">/ {{ $service->unit }}</span>
            </div>
            <h3 class="text-lg font-bold text-[#0F172A] mb-2">
                {{ $service->name }}
            </h3>
            <p class="text-xs text-[#64748B] leading-relaxed line-clamp-3 mb-4">
                {{ $service->description }}
            </p>

            <!-- Price Tier Badges Preview -->
            <div class="bg-[#FDFBF7] p-3.5 rounded-2xl border border-[#E7E5E4] space-y-2">
                <div class="flex items-baseline justify-between">
                    <span class="text-[11px] font-medium text-slate-500 speed-title-label">Tarif ({{ $activeSpeedTitle }}):</span>
                    <span class="text-base font-extrabold text-[#0B2545] speed-price-display">
                        Rp {{ number_format($activePriceObj?->price ?? 0, 0, ',', '.') }}
                        <span class="text-[10px] font-normal text-slate-500">/{{ $service->unit }}</span>
                    </span>
                </div>
                <div class="flex items-center justify-between text-[11px] text-slate-500 border-t border-stone-200/80 pt-2">
                    <span>Estimasi Selesai:</span>
                    <span class="font-semibold text-emerald-700 speed-duration-display">
                        {{ $activePriceObj?->estimated_duration ?? '3 Hari' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Action -->
    <div class="p-6 pt-0">
        <button type="button" onclick="openOrderModal(null, {{ Js::from($service->name) }}, {{ Js::from($activeSpeedLabel) }}, {{ (int) $service->id }})" class="w-full py-2.5 px-4 rounded-xl bg-[#0B2545] hover:bg-[#123663] active:bg-[#07192f] text-white font-bold text-xs flex items-center justify-center gap-2 shadow-xs transition-colors">
            <svg class="w-4 h-4 text-[#EAB308]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Pesan Layanan Ini</span>
        </button>
    </div>
</div>
