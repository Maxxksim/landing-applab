@php
    $activeBtn = 'text-white font-bold';
    $notActiveBtn = 'text-[#616368]/[0.749] font-medium cursor-pointer hover:underline';
@endphp

<section>
    <x-container class="flex flex-col items-center text-center" x-data="{ paymentPeriod: 'monthly' }">
        <x-h4 id="pricing" class="max-w-[571px] mt-[50px] lg:mt-[174px]">Get awesome features, without
            extra charges
        </x-h4>
        <x-sub-heading class="max-w-[634px] mt-[33px]">
            The rise of mobile devices transforms the way we consume information entirely
            and the world's most elevant channels such as Facebook.
        </x-sub-heading>

        <div class="max-w-[283px] w-full flex border-2 border-[#ebebeb]
          rounded-[29px] mt-[41px] mb-[19px] lg:mt-[82px] lg:mb-[39px] relative p-[3px]">

            <div class="absolute w-[136px] h-[48px] rounded-[29px] bg-[#2500f9]
                 transition-transform duration-300 ease-in-out"
                 :class="paymentPeriod === 'annually' ? 'translate-x-full' : 'translate-x-0'"></div>

            <x-button variant="switcher" class="relative z-10 flex-1 bg-transparent transition-colors duration-300"
                      @click="paymentPeriod = 'monthly'"
                      ::class="paymentPeriod === 'monthly' ?  '{{ $activeBtn }}' : '{{ $notActiveBtn }}'">
                Monthly
            </x-button>
            <x-button variant='switcher' class="relative z-10 flex-1 bg-transparent transition-colors duration-300"
                      @click="paymentPeriod = 'annually'"
                      ::class="paymentPeriod === 'annually' ? '{{ $activeBtn }}' : '{{ $notActiveBtn }}'">
                Annually
            </x-button>
        </div>

        <div class="flex w-full flex-col items-center justify-center md:items-start gap-[40px] md:flex-row">
            <x-plan-card>
                <x-slot:name-btn>
                    <span x-text="paymentPeriod === 'annually' ? 'Subscribe now' : 'Start free trail'">
                        Start free trail
                    </span>
                </x-slot:name-btn>
                <x-slot:free-trial-link>
                    <x-link x-show="paymentPeriod === 'annually'" x-cloak variant="secondary" class="mt-[8px]">Or Start
                        a month trail
                    </x-link>
                </x-slot:free-trial-link>
            </x-plan-card>
            <x-plan-card selected-plan="pro">
                <x-slot:name-btn>Subscribe now</x-slot:name-btn>
                <x-slot:free-trial-link>
                    <x-link variant="secondary" class="mt-[8px]">Or Start 14 days trail</x-link>
                </x-slot:free-trial-link>
            </x-plan-card>
        </div>
    </x-container>
    <x-section-line class="mt-[52px] md:mt-[104px]" />
</section>

