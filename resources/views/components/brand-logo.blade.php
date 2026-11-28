@props([
    'theme' => 'light',     // 'light' (Navy text) or 'dark' (White text)
    'height' => 'h-10',     // CSS height class e.g. h-9, h-10, h-12
    'iconOnly' => false,    // boolean: whether to only render the squircle emblem
    'class' => '',
])

@php
    $textColor = $theme === 'dark' ? 'text-white' : 'text-[#0B1F3A]';
    $subtextColor = $theme === 'dark' ? 'text-slate-300' : 'text-slate-500';
@endphp

<div class="inline-flex items-center gap-3 select-none {{ $class }}">
    <!-- Squircle Emblem Icon with Folded Ribbon "NW" -->
    <svg class="{{ $height }} w-auto aspect-square shrink-0 drop-shadow-sm" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="brandSquircleBg" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#0E1E32"/>
                <stop offset="100%" stop-color="#06101E"/>
            </linearGradient>

            <!-- N Ribbon Fold Gradients -->
            <linearGradient id="brandNLeftStem" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#FFFFFF"/>
                <stop offset="100%" stop-color="#E2E8F0"/>
            </linearGradient>

            <linearGradient id="brandNFoldUnder" x1="0%" y1="0%" x2="0%" y2="100%">
                <stop offset="0%" stop-color="#94A3B8"/>
                <stop offset="100%" stop-color="#FFFFFF"/>
            </linearGradient>

            <linearGradient id="brandNRightStem" x1="0%" y1="100%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#CBD5E1"/>
                <stop offset="100%" stop-color="#FFFFFF"/>
            </linearGradient>

            <!-- W Gold Ribbon Gradients -->
            <linearGradient id="brandWFold1" x1="0%" y1="100%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#B45309"/>
                <stop offset="50%" stop-color="#D97706"/>
                <stop offset="100%" stop-color="#F59E0B"/>
            </linearGradient>

            <linearGradient id="brandWFold2" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#FDE047"/>
                <stop offset="60%" stop-color="#F59E0B"/>
                <stop offset="100%" stop-color="#D97706"/>
            </linearGradient>

            <linearGradient id="brandWFold3" x1="0%" y1="100%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#D97706"/>
                <stop offset="60%" stop-color="#F59E0B"/>
                <stop offset="100%" stop-color="#FDE047"/>
            </linearGradient>

            <filter id="brandSoftShadow" x="-10%" y="-10%" width="120%" height="120%">
                <feDropShadow dx="0" dy="3" stdDeviation="4" flood-color="#000000" flood-opacity="0.35"/>
            </filter>
        </defs>

        <!-- Dark Navy Squircle Box -->
        <rect x="10" y="10" width="180" height="180" rx="44" fill="url(#brandSquircleBg)" filter="url(#brandSoftShadow)" />

        <!-- Monogram Ribbon "NW" -->
        <g>
            <!-- N: Left Vertical Strip -->
            <polygon points="38,62 58,62 58,155 38,155" fill="url(#brandNLeftStem)" />

            <!-- N: Diagonal Fold with Top 3D Shadow -->
            <polygon points="38,62 58,62 76,104 56,104" fill="url(#brandNFoldUnder)" opacity="0.85" />
            <polygon points="56,86 76,86 104,155 84,155" fill="#FFFFFF" />

            <!-- N: Right Vertical Upward Stem -->
            <polygon points="84,155 104,155 118,62 98,62" fill="url(#brandNRightStem)" />

            <!-- W: Interlocking Folded Ribbon in Gold -->
            <polygon points="98,155 116,155 132,94 114,94" fill="url(#brandWFold1)" />
            <polygon points="114,94 132,94 148,155 130,155" fill="url(#brandWFold2)" />
            <polygon points="130,155 148,155 170,62 152,62" fill="url(#brandWFold3)" />
        </g>
    </svg>

    @if(!$iconOnly)
        <!-- Brand Typography: "NW Express" & "LAUNDRY •" -->
        <div class="flex flex-col justify-center leading-none">
            <span class="font-extrabold tracking-tight text-base sm:text-lg {{ $textColor }}">
                NW Express
            </span>
            <div class="flex items-center gap-1.5 mt-1">
                <span class="text-[9px] sm:text-[10px] font-extrabold tracking-[0.28em] uppercase {{ $subtextColor }}">
                    LAUNDRY
                </span>
                <!-- Blue dot at end of LAUNDRY -->
                <span class="w-1.5 h-1.5 rounded-full bg-[#0284C7] inline-block shadow-xs"></span>
            </div>
        </div>
    @endif
</div>
