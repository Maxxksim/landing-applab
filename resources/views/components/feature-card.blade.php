@props(['iconName', 'cardColor' => 'default', 'iconSize' => 'w-[58px] h-[58px]', 'viewBox' => '0 0 58 58'])

@php
    $cardColors = [
        'red'     => ['bg' => 'bg-[#ffecef]', 'text' => 'text-[#f55767]'],
        'blue'    => ['bg' => 'bg-[#f4f4ff]', 'text' => 'text-[#2563ff]'],
        'green'   => ['bg' => 'bg-[#e4ffee]', 'text' => 'text-[#40975f]'],
        'default' => ['bg' => 'bg-black',  'text' => 'text-black'],
    ];

    $color = $cardColors[$cardColor] ?? $cardColors['default'];
@endphp

<div {{ $attributes->merge(['class' => 'flex gap-[35px] items-center']) }}>
    <div class="w-[88px] h-[88px] flex items-center justify-center rounded-full {{ $color['bg'] }} {{ $color['text'] }}">
        <div>
            <x-icon :icon-size="$iconSize" :view-box="$viewBox" :name="$iconName" />
        </div>
    </div>
    <div>
        <h5 class="font-semibold {{ $color['text'] }} text-[20px]">{{ $title }}</h5>
        <div class="text-[#616368] max-w-[250px] mt-[15px]">
            {{ $slot }}
        </div>
    </div>
</div>