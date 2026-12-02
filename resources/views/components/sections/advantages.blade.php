@php
    $subTitle = 'Get your blood tests delivered at
            home collect a sample from the
            news your blood tests.';

    $colors = [
        'app'              => ['iconBg' => 'bg-[#ffecef]', 'icon' => 'text-[#000000]', 'title' => 'text-[#242f51]'],
        'trophy'           => ['iconBg' => 'bg-[#eaf9ff]', 'icon' => 'text-[#000000]', 'title' => 'text-[#242f51]'],
        'cloud-storage'    => ['iconBg' => 'bg-[#fff6d3]', 'icon' => 'text-[#000000]', 'title' => 'text-[#242f51]'],
        'customization'    => ['iconBg' => 'bg-[#e4ffee]', 'icon' => 'text-[#000000]', 'title' => 'text-[#242f51]'],
        'ux-planning'      => ['iconBg' => 'bg-[#f4f4ff]', 'icon' => 'text-[#000000]', 'title' => 'text-[#242f51]'],
        'customer-support' => ['iconBg' => 'bg-[#fdeee4]', 'icon' => 'text-[#000000]', 'title' => 'text-[#242f51]'],
    ];

    $titles = [
        'app'              => 'App Development',
        'trophy'           => '10 Times Award',
        'cloud-storage'    => 'Cloud Storage',
        'customization'    => 'Customization',
        'ux-planning'      => 'UX Planning',
        'customer-support' => 'Customer Support',
    ];
@endphp

<section>
    <div class="bg-[#e5e6e5] h-[2px] w-full mb-[35px] mt-[35px] md:mb-[70px] lg:mt-[73px] lg:mb-[141px] "></div>
    <x-container>
        <div class="flex flex-col items-center gap-[35px] text-center mb-[94px]">
            <h4 class="text-[#242f51] text-[24px] md:text-[27px] lg:text-[30px] xlm:text-4xl max-w-[450px] font-semibold">
                Why you should choose
                our app
            </h4>
            <div class="text-[#616368] md:text-base text-sm max-w-[640px]">The rise of mobile devices transforms the way we consume
                information entirely
                and the world's most elevant channels such as Facebook.
            </div>
        </div>
        <div class="grid gap-x-[47px] grid-cols-1 md:grid-cols-[repeat(2,max-content)] lg:grid-cols-[repeat(3,max-content)] gap-y-[70px] xlm:gap-x-[95px]  justify-center">


            @foreach ($titles as $key => $title)
                <x-feature-card :icon-name="$key" :colors="$colors[$key]" class="flex-col text-center">
                    <x-slot:title>
                        {{ $title }}
                    </x-slot:title>
                    {{ $subTitle }}
                </x-feature-card>
            @endforeach
        </div>
    </x-container>
</section>


