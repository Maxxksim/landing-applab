@props(['variant' => 'primary'])

@php
    $animation = 'hover:bg-blue-500 hover:drop-shadow-md hover:drop-shadow-purple-300 focus-visible:bg-blue-500 focus-visible:drop-shadow-md focus-visible:drop-shadow-purple-300 cursor-pointer';

    $variants = [
        'primary'   => 'w-[170px] h-[58px] font-bold text-white ' . $animation,
        'switcher' => 'w-[136px] h-[48px] rounded-[24px] font-regular',
        'subscriber' => 'w-[210px] h-[56px] rounded-[28px] font-semibold text-white ' . $animation,
    ];

@endphp

<button {{ $attributes->merge(['class' => "$variants[$variant] bg-[#2500f9] rounded-[29px]"]) }}>
    {{ $slot }}
</button>