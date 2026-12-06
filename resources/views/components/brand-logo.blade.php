@props([
    'theme' => 'light',     // 'light' (background terang) or 'dark' (background gelap)
    'height' => 'h-11',     // CSS height class e.g. h-10, h-11, h-12, h-16
    'iconOnly' => false,    // boolean: tampilkan hanya ikon NW
    'class' => '',
])

@php
    $isDark = $theme === 'dark';
    $wrapperClasses = $isDark
        ? 'inline-flex items-center select-none bg-white rounded-xl px-2.5 py-1.5'
        : 'inline-flex items-center select-none';
@endphp

<div class="{{ $wrapperClasses }} {{ $class }}">
    @if($iconOnly)
        <img src="{{ asset('images/logo-nw-mark.png') }}"
             alt="NW Express Laundry"
             width="373"
             height="194"
             class="{{ $height }} w-auto object-contain shrink-0">
    @else
        <img src="{{ asset('images/logo-nw-laundry.png') }}"
             alt="NW Express Laundry"
             width="672"
             height="330"
             class="{{ $height }} w-auto object-contain shrink-0">
    @endif
</div>
