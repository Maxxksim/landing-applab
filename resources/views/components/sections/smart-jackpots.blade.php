@php
    $text = 'Get your blood tests delivered at home collect a sample from the news your blood tests.';

    $features = [
        [
            'icon' => 'bill',
            'title' => 'Automatic Payouts',
            'text' => $text,
            'colors' => ['iconBg' => 'bg-tone-rose-soft', 'icon' => 'text-tone-rose', 'title' => 'text-tone-rose'],
        ],
        [
            'icon' => 'network',
            'title' => 'Network Effect',
            'text' => $text,
            'colors' => ['iconBg' => 'bg-tone-blue-soft', 'icon' => 'text-tone-blue', 'title' => 'text-tone-blue'],
        ],
        [
            'icon' => 'badge',
            'title' => 'Bigger Rewards Method',
            'text' => $text,
            'colors' => ['iconBg' => 'bg-tone-green-soft', 'icon' => 'text-tone-green', 'title' => 'text-tone-green'],
        ],
    ];
@endphp


<section>
    <x-container class=" flex flex-col lg:items-center xlm:items-stretch">
        <div class="flex flex-col  lg:ml-[20px] xlm:ml-[55px]">
            <div class="flex gap-[30px] mt-[15px] text-center flex-col
            xs:mt-[60px] lg:flex-row lg:gap-0 lg:text-start lg:px-0 lg:mt-[113px] items-center ">
                <x-heading size="title-lg" class="max-w-[430px] mr-[34px] xlm:mr-[68px]">
                    Smart jackpots that
                    you may love this
                    anytime & anywhere
                </x-heading>
                <div class="w-[148px] h-[1px] bg-divider-strong lg:w-[1px] lg:h-[148px]"></div>
                <x-sub-heading class="max-w-[410px] xlm:ml-[47px] lg:ml-[23px]">
                    The rise of mobile devices transforms the way we
                    consume information entirely and the world's most
                    elevant channels such as Facebook.
                </x-sub-heading>
            </div>
            <div class="flex flex-col items-center text-center  mt-[70px] gap-[60px] 
            lg:text-left lg:mt-[112px] lg:flex-row xlm:gap-[112px] lg:items-stretch">
                @foreach($features as $feature)
                    <x-feature-card :feature="$feature" class="flex-col lg:items-start gap-[30px]"/>
                @endforeach
            </div>
        </div>
    </x-container>
</section>

