@php
    $colors = [
        'payouts' => ['iconBg' => 'bg-[#ffecef]', 'icon' => 'text-[#f55767]', 'title' => 'text-[#f55767]'],
        'network' => ['iconBg' => 'bg-[#f4f4ff]', 'icon' => 'text-[#2563ff]', 'title' => 'text-[#2563ff]'],
        'badge' => ['iconBg' => 'bg-[#e4ffee]', 'icon' => 'text-[#40975f]', 'title' => 'text-[#40975f]'],
];
@endphp


<div class="xlm:ml-[50px] xlm:mr-[160px] lg:ml-[50px] lg:mr-[80px]">
    <div class="flex gap-[30px] px-[10px] mt-[15px] text-center flex-col items-center justify-center lg:mt-[113px] lg:flex-row lg:gap-0 lg:text-start lg:px-0 xs:mt-[60px]">
        <h3 class="font-semibold md:text-[40px] text-[28px] text-[#242f51] max-w-[430px] xlm:mr-[77px] lg:mr-[38px]">
            Smart jackpots that
            you may love this
            anytime & anywhere
        </h3>
        <div class="lg:h-[148px] lg:w-[1px] w-[148px] h-[1px] bg-[#4b4a48]"></div>
        <div class="text-[#616368] md:text-base text-sm max-w-[406px] xlm:ml-[47px] lg:ml-[23px]">
            The rise of mobile devices transforms the way we
            consume information entirely and the world's most
            elevant channels such as Facebook.
        </div>
    </div>
    <div class="flex flex-col items-center text-center justify-center lg:text-left lg:mt-[144px] mt-[70px] gap-[60px] xlm:gap-[120px] lg:flex-row">
        <x-feature-card icon-name="bill" :colors="$colors['payouts']" class="flex-col lg:items-start">
            <x-slot:title>
                Automatic Payouts
            </x-slot:title>
            Get your blood tests delivered at
            home collect a sample from the
            news your blood tests.
        </x-feature-card>
        <x-feature-card icon-name="network" :colors="$colors['network']" class="flex-col lg:items-start">
            <x-slot:title>
                Network Effect
            </x-slot:title>
            Get your blood tests delivered at
            home collect a sample from the
            news your blood tests.
        </x-feature-card>
        <x-feature-card icon-name="badge" :colors="$colors['badge']" class="flex-col lg:items-start">
            <x-slot:title>
                Bigger Rewards Method
            </x-slot:title>
            Get your blood tests delivered at
            home collect a sample from the
            news your blood tests.
        </x-feature-card>
    </div>
</div>

