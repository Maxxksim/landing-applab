@props(['variant' => 'primary', 'href' => '#'])

@php
    $variants = [
        'primary'   => 'hover:text-link-hover focus-visible:text-link-hover md:hover:text-brand focus-visible:text-brand',
        'secondary' => 'text-accent hover:underline focus-visible:underline',
        'social'    => 'hover:text-white focus-visible:text-white'
        ];

    $isAnchor = str_starts_with($href, '#');
@endphp

<a href="{{ $href }}"
   @if($isAnchor) @click.prevent="$scrollTo('{{ $href }}')" @endif
        {{ $attributes->merge(['class' => "flex justify-center items-center min-w-[44px] min-h-[44px] cursor-pointer lg:text-base {$variants[$variant]}"]) }}>
    {{ $slot }}
</a>