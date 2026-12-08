@props(['isHeader' => true])

@php
    $links = [
        'Home'        => 'home',
        'Key Features' => 'key-features',
        'Pricing'     => 'pricing',
        'Testimonial' => 'testimonial',
        'FAQ'         => 'faq',
    ];
@endphp

<nav {{ $attributes->merge(['class' => 'items-center text-[#242f51] gap-[16px] lg:gap-[36px] md:gap-[13px]']) }}>
    @foreach($links as $label => $href)
        <x-link href="{{ $href }}"
                @click.prevent="$scrollTo('{{ $href }}'); $dispatch('menu-closing')">
            {{ $label }}
        </x-link>
    @endforeach

    @if($isHeader)
        <x-link class="md:hidden">Try for free</x-link>
    @endif
</nav>