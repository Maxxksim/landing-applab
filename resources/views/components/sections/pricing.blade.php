@php
    $activeBtn = 'text-white font-bold';
    $notActiveBtn = 'text-body font-medium cursor-pointer hover:underline';

    $features = [
         'Drag & Drop Builder',
         "1,000's of Templates",
         'Blog Support Tools',
         'eCommerce Store',
    ];

    $plans = [
        [
            'title' => 'Business Class',
            'subTitle' => 'For small teams or office',
            'price' => [
                'monthly' => 0,
                'annually' => 594,
            ],
            'features' => $features,
            'button' => [
                'monthly' => 'Start free trail',
                'annually' => 'Subscribe now',
                ],
            'trialLink' => [
                'monthly' => null,
                'annually' => 'Or Start a month trail',
                'link' => '/trail/business-class',
                ],
        ],
        [
            'title' => 'Pro Master',
            'subTitle' => 'For Best opportunities',
            'price' => [
                'monthly' => 99,
                'annually' => 891,
                ],
            'features' => $features,
            'button' => [
                'monthly' => 'Subscribe now',
                'annually' => 'Subscribe now',
            ],
            'trialLink' => [
                'monthly' => 'Or Start 14 days trail',
                'annually' => 'Or Start 14 days trail',
                'link' => '/trail/pro-master'
            ],
        ],
    ];
@endphp

<section>
    <x-container class="flex flex-col items-center text-center" x-data="{ paymentPeriod: 'monthly' }">
        <x-heading id="pricing" size="title-md" class="max-w-[571px] lg:mt-[174px]">Get awesome features, without
            extra charges
        </x-heading>
        <x-sub-heading class="max-w-[634px] mt-[30px]">
            The rise of mobile devices transforms the way we consume information entirely
            and the world's most elevant channels such as Facebook.
        </x-sub-heading>

        <div class="max-w-[283px] w-full flex border-2 border-plan-border
          rounded-[29px] relative p-[3px] mt-[40px] mb-[20px] lg:mt-[78px] lg:mb-[39px]">

            <div class="absolute w-[136px] h-[48px] rounded-[29px] bg-accent
                 transition-transform duration-300 ease-in-out"
                 :class="paymentPeriod === 'annually' ? 'translate-x-full' : 'translate-x-0'"></div>

            <x-button variant="switcher" class="relative z-10 flex-1 bg-transparent transition-colors duration-300"
                      @click="paymentPeriod = 'monthly'"
                      ::class="paymentPeriod === 'monthly' ? '{{ $activeBtn }}' : '{{ $notActiveBtn }}'">
                Monthly
            </x-button>
            <x-button variant="switcher" class="relative z-10 flex-1 bg-transparent transition-colors duration-300"
                      @click="paymentPeriod = 'annually'"
                      ::class="paymentPeriod === 'annually' ? '{{ $activeBtn }}' : '{{ $notActiveBtn }}'">
                Annually
            </x-button>
        </div>

        <div class="flex w-full flex-col items-center gap-[40px] justify-center md:items-start md:flex-row xlm:ml-[35px]">
            @foreach($plans as $plan)
                <x-plan-card :plan="$plan"/>
            @endforeach
        </div>
    </x-container>
    <x-section-line class="mt-[52px] md:mt-[104px]" />
</section>