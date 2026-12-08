@props(['isHeader' => true])


<nav {{ $attributes->merge(['class' => 'items-center text-[#242f51] gap-[16px] lg:gap-[36px] md:gap-[13px]']) }}>
    <x-link href="#">Home</x-link>
    <x-link href="#">Key Features</x-link>
    <x-link href="#">Pricing</x-link>
    <x-link href="#">Testimonial</x-link>
    <x-link href="#">FAQ</x-link>
    @if($isHeader)
        <x-link class="md:hidden">Try for free</x-link>
    @endif
</nav>