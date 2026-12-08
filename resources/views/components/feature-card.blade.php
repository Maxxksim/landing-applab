@props([
    'feature',
    'iconSize' => 'w-[58px] h-[58px]',
    'viewBox' => '0 0 58 58',
])

@php
    $colors = array_merge([
        'iconBg' => 'bg-[#000000]',
        'icon'   => 'text-[#000000]',
        'title'  => 'text-[#242f51]',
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
        <h5 class="font-semibold {{ $colors['title'] }} text-[20px]">{{ $feature['title'] }}</h5>
        <div class="text-[#616368] max-w-[270px] mt-[12px]">
            {{ $feature['text'] }}
        </div>
    </div>
</div>


