@props([
    'theme' => 'light',
    'height' => 'h-10',
    'iconOnly' => false,
    'class' => '',
])

<x-brand-logo :theme="$theme" :height="$height" :iconOnly="$iconOnly" :class="$class" />
