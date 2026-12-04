@props(['maxW' => 'max-w-[1170px]'])

<div {{ $attributes->merge(['class' => "$maxW mx-auto px-[15px] box-content"]) }}>
    {{ $slot }}
</div>