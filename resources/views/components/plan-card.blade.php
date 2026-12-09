@props(['plan'])

<div x-data="{
        price: @js($plan['price']),
        button: @js($plan['button']),
        trialLink: @js($plan['trialLink']),
     }"
        {{ $attributes->merge(['class' => 'text-body w-full max-w-[317px]
            rounded-[9px] border-2 border-transparent hover:border-body transition-colors duration-200']) }}>

    <div class="bg-surface w-full min-h-[234px] drop-shadow-plan-top
     flex flex-col items-center rounded-t-[9px]">
        <div class="flex items-end mt-[71px]">
            <div class="text-6xl text-primary font-semibold"
                 x-text="'$' + price[paymentPeriod]">${{ $plan['price']['monthly'] }}</div>
            <div x-text="paymentPeriod === 'monthly' ? '/month' : '/year'">/month</div>
        </div>
        <x-heading level="3" size="card" class="mt-[32px]">
            {{ $plan['title'] }}
        </x-heading>
        <x-sub-heading class="mb-[38px]">
            {{ $plan['subTitle'] }}
        </x-sub-heading>
    </div>

    <div class="bg-white w-full min-h-[320px] shadow-plan
     rounded-[9px] flex flex-col items-center pb-[26px]">
        <ul class="flex flex-col gap-[31px] mb-[41px] mt-[38px] text-xs md:text-sm lg:text-base">
            @foreach($plan['features'] as $feature)
                <li>{{ $feature }}</li>
            @endforeach
        </ul>

        <x-button variant="subscriber">
            <span x-text="button[paymentPeriod]">{{ $plan['button']['monthly'] }}</span>
        </x-button>

        <x-link href="#" x-show="trialLink[paymentPeriod]" x-cloak variant="secondary" class="mt-[8px]">
            <span x-text="trialLink[paymentPeriod]">{{ $plan['trialLink']['monthly'] }}</span>
        </x-link>
    </div>
</div>