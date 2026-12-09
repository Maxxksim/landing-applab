@props(['variant' => 'primary', 'href' => null])

@php
    $variants = [
        'primary'   => 'hover:text-pink-500 focus-visible:text-pink-500 md:hover:text-brand focus-visible:text-brand',
        'secondary' => 'text-accent hover:underline focus-visible:underline',
        'social'    => 'hover:text-white focus-visible:text-white'
        ];
@endphp

<a {{ $attributes->merge(['class' => "block lg:text-base flex justify-center items-center min-w-[44px] min-h-[44px] cursor-pointer $variants[$variant]"]) }}>
    {{ $slot }}
</a>