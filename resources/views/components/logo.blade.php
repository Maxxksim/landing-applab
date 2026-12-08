@props(['variant' => 'header'])

@php
    $variants = [
        'header' => ['app' => 'text-[#fcae61]', 'lab' => 'text-[#242f51]'],
        'footer' => ['app' => 'text-[#fcae61]', 'lab' => 'text-white'],
    ];
    $colors = $variants[$variant] ?? $variants['header'];
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center text-3xl h-[32px] font-bold']) }}>
    <span class="{{ $colors['app'] }}">App</span>
    <span class="{{ $colors['lab'] }}">Lab</span>
</div>


