@props(['variant' => 'header'])

@php
    $variants = [
        'header' => ['app' => 'text-brand', 'lab' => 'text-primary'],
        'footer' => ['app' => 'text-brand', 'lab' => 'text-white'],
    ];
    $colors = $variants[$variant] ?? $variants['header'];
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center text-3xl h-[32px] font-bold']) }}>
    <span class="{{ $colors['app'] }}">App</span>
    <span class="{{ $colors['lab'] }}">Lab</span>
</div>


