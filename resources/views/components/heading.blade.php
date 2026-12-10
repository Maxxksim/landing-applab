@props(['level' => 2, 'size' => null])

@php
    $tag = 'h' . $level;
    $sizes = [
        'hero'  => 'text-[32px] leading-[125%] md:text-[46px] lg:text-[60px]',
        'title-xl' => 'text-[30px] leading-[120.83%] md:text-[36px] lg:text-[48px]',
        'title-lg' => 'text-[26px] leading-[125%] md:text-[30px] lg:text-[40px]',
        'title-md' => 'text-[24px] leading-[127.78%] md:text-[27px] lg:text-[36px]',
        'card'     => 'text-lg lg:text-xl',
    ];
    $weight = (int) $level === 3 ? 'font-bold' : 'font-semibold';
@endphp

<{{ $tag }} {{ $attributes->class(['text-primary text-balance lg:text-wrap', $weight, $sizes[$size] ?? null]) }}>{{ $slot }}</{{ $tag }}>