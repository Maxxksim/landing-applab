@props(['variant' => 'primary'])

@php
    $variants= [
        'primary' => 'hover:text-pink-500 focus-visible:text-text-pink-500 md:hover:text-[#fcae61] focus-visible:text-[#fcae61]',
        'secondary' => 'text-[#2500f9] hover:underline focus-visible:underline',
        'social' => 'hover:text-white focus-visible:text-white'
        ];
@endphp

<a {{ $attributes->merge(['class' => "block lg:text-base flex justify-center items-center min-w-[44px] min-h-[44px] cursor-pointer $variants[$variant]"]) }}>
    {{ $slot }}
</a>