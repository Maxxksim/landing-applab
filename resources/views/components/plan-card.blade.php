@props(['selectedPlan' => 'business'])

@php
    $planInfo = [
        'business' => [
            'price' => '0',
            'title' => 'Business Class',
            'subTitle' => 'For small teams or office',
            'items' => ['Drag & Drop Builder', "1,000's of Templates", 'Blog Support Tools', 'eCommerce Store'],
            'textBtn' => 'Start free trail'
        ],
        'pro' => [
            'price' => '99',
            'title' => 'Pro Master',
            'subTitle' => 'For Best opportunities',
            'items' => ['Drag & Drop Builder', "1,000's of Templates", 'Blog Support Tools', 'eCommerce Store'],
            'textBtn' => 'Subscribe Now',
            ],
    ];

    $plan = $planInfo[$selectedPlan] ?? $planInfo['business'];
@endphp

<div {{ $attributes->merge(['class' => 'text-[#616368] w-full max-w-[317px]
 rounded-[9px] border-2 border-transparent  hover:border-[#616368] transition-colors duration-200']) }}>
    <div class="bg-[#f4f7f9] w-full drop-shadow-[-3.837px_-54.866px_31px_#90A3B12E] flex flex-col items-center rounded-t-[9px]">
        <div class="flex items-end mt-[71px]">
            <div class="text-6xl text-[#242f51] font-semibold">${{ $plan['price'] }}</div>
            <div class="text-lg ">/month</div>
        </div>
        <div class="text-[#242f51] text-xl font-semibold mt-[32px]">
            {{ $plan['title'] }}
        </div>
        <div class="text-base mb-[41px]">
            {{ $plan['subTitle'] }}
        </div>
    </div>
    <div class="bg-white w-full shadow-[3.837px_54.866px_62px_0px_#90A3B12E] rounded-[9px]">
        <div class="flex flex-col gap-[31px] mb-[41px] mt-[41px]">
            @foreach($plan['items'] as $item)
                <div>
                    {{ $item }}
                </div>
            @endforeach
        </div>

        <x-button variant="subscriber" class="mb-[25px]">
            {{ $plan['textBtn'] }}
        </x-button>
    </div>
</div>