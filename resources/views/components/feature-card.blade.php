@props([
    'feature',
    'iconSize' => 'w-[58px] h-[58px]',
    'viewBox' => '0 0 58 58',
])

@php
    $colors = array_merge([
        'iconBg' => 'bg-black',
        'icon'   => 'text-black',
        'title'  => 'text-primary',
    ], $feature['colors'] ?? []);
@endphp

<div {{ $attributes->merge(['class' => 'flex gap-[35px] items-center']) }}>
    <div class="min-w-[88px] min-h-[88px] flex items-center justify-center rounded-full
    {{ $colors['iconBg'] }}
    {{ $colors['icon'] }}
    ">
        <div>
            <x-icon :icon-size="$iconSize" :view-box="$viewBox" :name="$feature['icon']"/>
        </div>
    </div>
    <div>
        <x-heading level="3" size="card" class="{{ $colors['title'] }} text-[20px]">{{ $feature['title'] }}</x-heading>
        <x-sub-heading class="max-w-[270px] mt-[12px]">
            {{ $feature['text'] }}
        </x-sub-heading>
    </div>
</div>


