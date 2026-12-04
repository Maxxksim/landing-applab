@props(['variant' => 'primary'])

@php
    $commonStyle = 'bg-[#2500f9] text-white hover:bg-blue-500 hover:drop-shadow-md hover:drop-shadow-purple-300 focus-visible:bg-blue-500 focus-visible:drop-shadow-md focus-visible:drop-shadow-purple-300 cursor-pointer';

    $variants = [
        'primary'   => 'w-[170px] h-[58px] font-bold rounded-[29px] ' . $commonStyle,
        'switcher' => 'w-[136px] h-[48px] rounded-[24px]',
        'subscriber' => 'w-[210px] h-[56px] rounded-[28px] font-semibold ' . $commonStyle,
    ];

@endphp

<button {{ $attributes->merge(['class' => "$variants[$variant]"]) }}>
    {{ $slot }}
</button>