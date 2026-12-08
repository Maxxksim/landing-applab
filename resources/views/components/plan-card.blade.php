@props(['plan'])

<div x-data="{
        price: @js($plan['price']),
        button: @js($plan['button']),
        trialLink: @js($plan['trialLink']),
     }"
        {{ $attributes->merge(['class' => 'text-[#616368] w-full max-w-[317px]
            rounded-[9px] border-2 border-transparent hover:border-[#616368] transition-colors duration-200']) }}>

    <div class="bg-[#f4f7f9] w-full min-h-[234px] drop-shadow-[-3.837px_-54.866px_31px_#90A3B12E]
     flex flex-col items-center rounded-t-[9px]">
        <div class="flex items-end mt-[71px]">
            <div class="text-6xl text-[#242f51] font-semibold"
                 x-text="'$' + price[paymentPeriod]">${{ $plan['price']['monthly'] }}</div>
            <div x-text="paymentPeriod === 'monthly' ? '/month' : '/year'">/month</div>
        </div>
        <div class="text-[#242f51] text-xl font-semibold mt-[32px]">
            {{ $plan['title'] }}
        </div>
        <div class="text-base mb-[38px]">
            {{ $plan['subTitle'] }}
        </div>
    </div>

    <div class="bg-white w-full min-h-[320px] shadow-[3.837px_54.866px_62px_0px_#90A3B12E]
     rounded-[9px] flex flex-col items-center pb-[26px]">
        <div class="flex flex-col gap-[31px] mb-[41px] mt-[38px]">
            @foreach($plan['items'] as $item)
                <div>{{ $item }}</div>
            @endforeach
        </div>

        <x-button variant="subscriber">
            <span x-text="button[paymentPeriod]">{{ $plan['button']['monthly'] }}</span>
        </x-button>

        <x-link x-show="trialLink[paymentPeriod]" x-cloak variant="secondary" class="mt-[8px]">
            <span x-text="trialLink[paymentPeriod]">{{ $plan['trialLink']['monthly'] }}</span>
        </x-link>
    </div>
</div>