@props(['selectedPlan' => 'business'])

@php
    $planInfo = [
        'business' => [
            'price' => [
                'monthly' => '0',
                'annually' => '594',
                ],
            'title' => 'Business Class',
            'subTitle' => 'For small teams or office',
            'items' => ['Drag & Drop Builder', "1,000's of Templates", 'Blog Support Tools', 'eCommerce Store'],
        ],
        'pro' => [
            'price' => [
                'monthly' => '99',
                'annually' => '891',
                ],
            'title' => 'Pro Master',
            'subTitle' => 'For Best opportunities',
            'items' => ['Drag & Drop Builder', "1,000's of Templates", 'Blog Support Tools', 'eCommerce Store'],
            ],
    ];

    $plan = $planInfo[$selectedPlan] ?? $planInfo['business'];
@endphp

<div x-data="{ prices: @js($plan['price']) }" {{ $attributes->merge(['class' => 'text-[#616368] w-full max-w-[317px]
 rounded-[9px] border-2 border-transparent  hover:border-[#616368] transition-colors duration-200']) }}>
    <div class="bg-[#f4f7f9] w-full min-h-[234px] drop-shadow-[-3.837px_-54.866px_31px_#90A3B12E] flex flex-col items-center rounded-t-[9px]">
        <div class="flex items-end mt-[71px]">
            <div class="text-6xl text-[#242f51] font-semibold" x-text="'$' + prices[paymentPeriod]" >${{ $plan['price']['monthly'] }}</div>
            <div x-text="paymentPeriod === 'monthly' ? '/month' : '/year'">/month</div>
        </div>
        <div class="text-[#242f51] text-xl font-semibold mt-[32px]">
            {{ $plan['title'] }}
        </div>
        <div class="text-base mb-[38px]">
            {{ $plan['subTitle'] }}
        </div>
    </div>
    <div class="bg-white w-full min-h-[320px] shadow-[3.837px_54.866px_62px_0px_#90A3B12E] rounded-[9px] flex flex-col items-center pb-[26px]">
        <div class="flex flex-col gap-[31px] mb-[41px] mt-[38px]">
            @foreach($plan['items'] as $item)
                <div>
                    {{ $item }}
                </div>
            @endforeach
        </div>

        <x-button variant="subscriber">
            {{ $nameBtn }}
        </x-button>
        @isset($freeTrialLink)
            {{ $freeTrialLink }}
        @endisset
    </div>
</div>