@props(['variant' => 'primary'])

@php
    $commonStyle = 'bg-accent text-white hover:bg-accent-hover hover:drop-shadow-md hover:drop-shadow-accent-glow focus-visible:bg-accent-hover focus-visible:drop-shadow-md focus-visible:drop-shadow-accent-glow cursor-pointer';

    $variants = [
        'primary'   => 'w-[170px] h-[58px] font-bold rounded-[29px] ' . $commonStyle,
        'switcher' => 'w-[136px] h-[48px] rounded-[24px]',
        'subscriber' => 'w-[210px] h-[56px] rounded-[28px] font-semibold ' . $commonStyle,
    ];

@endphp

<button {{ $attributes->merge(['class' => "$variants[$variant]"]) }}>
    {{ $slot }}
</button>