@php
    $text = 'Get your blood tests delivered at home collect a sample from the news your blood tests.';

    $features = [
        [
            'icon' => 'bill',
            'title' => 'Automatic Payouts',
            'text' => $text,
            'colors' => ['iconBg' => 'bg-[#ffecef]', 'icon' => 'text-[#f55767]', 'title' => 'text-[#f55767]'],
        ],
        [
            'icon' => 'network',
            'title' => 'Network Effect',
            'text' => $text,
            'colors' => ['iconBg' => 'bg-[#f4f4ff]', 'icon' => 'text-[#2563ff]', 'title' => 'text-[#2563ff]'],
        ],
        [
            'icon' => 'badge',
            'title' => 'Bigger Rewards Method',
            'text' => $text,
            'colors' => ['iconBg' => 'bg-[#e4ffee]', 'icon' => 'text-[#40975f]', 'title' => 'text-[#40975f]'],
        ],
    ];
@endphp


<div class="xlm:ml-[50px] xlm:mr-[160px] lg:ml-[50px] lg:mr-[80px]">
    <div class="flex gap-[30px] px-[10px] mt-[15px] text-center flex-col items-center justify-center lg:mt-[113px]
     xs:mt-[60px] lg:flex-row lg:gap-0 lg:text-start lg:px-0">
        <h3 class="font-semibold md:text-[40px] text-[28px] text-[#242f51] max-w-[430px] xlm:mr-[77px] lg:mr-[38px]">
            Smart jackpots that
            you may love this
            anytime & anywhere
        </h3>
        <div class="w-[148px] h-[1px] bg-[#4b4a48] lg:w-[1px] lg:h-[148px]"></div>
        <div class="text-[#616368] md:text-base text-sm max-w-[406px] xlm:ml-[47px] lg:ml-[23px]">
            The rise of mobile devices transforms the way we
            consume information entirely and the world's most
            elevant channels such as Facebook.
        </div>
    </div>
    <div class="flex flex-col items-center text-center justify-center mt-[70px] gap-[60px]
     lg:text-left lg:mt-[144px] lg:flex-row xlm:gap-[120px]">
        @foreach($features as $feature)
            <x-feature-card :feature="$feature" class="flex-col lg:items-start"/>
        @endforeach
    </div>
</div>

