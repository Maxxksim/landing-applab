@php
    $subTitle = 'Get your blood tests delivered at
            home collect a sample from the
            news your blood tests.';

    $colors = [
        'app'              => ['iconBg' => 'bg-[#ffecef]'],
        'ux-planning'      => ['iconBg' => 'bg-[#e4ffee]'],
        'cloud-storage'    => ['iconBg' => 'bg-[#fff6d3]'],
        'customer-support' => ['iconBg' => 'bg-[#f4f4ff]'],
    ];

    $titles = [
        'app'              => 'App Development',
        'ux-planning'      => 'UX Planning',
        'cloud-storage'    => 'Cloud Storage',
        'customer-support' => 'Customer Support',
    ];
@endphp

<section class="flex flex-col lg:flex-row">
    <x-container class="relative flex flex-col items-center lg:items-start lg:flex-row">

        <div class="flex flex-col text-center items-center lg:items-stretch lg:text-left lg:ml-[40px]">

            <h4 class="text-[#242f51] font-semibold mt-[50px] text-4xl max-w-[320px] lg:mt-[196px]">Ultimate features
                that we built</h4>
            <div class="text-[#616368] text-base max-w-[392px] mt-[30px]">
                The rise of mobile devices transforms the way we
                consume information entirely.
            </div>


            <div class="grid grid-cols-[repeat(1,max-content)] justify-center content-center md:grid-cols-[repeat(2,max-content)]
                gap-y-[60px] gap-x-[25px] mt-[64px] xlm:gap-x-[95px]">
                @foreach ($titles as $key => $title)
                    <x-feature-card :icon-name="$key" :colors="$colors[$key]"
                                    class="flex-col text-center items-center lg:items-start lg:text-left">
                        <x-slot:title>
                            {{ $title }}
                        </x-slot:title>
                        {{ $subTitle }}
                    </x-feature-card>
                @endforeach
            </div>

            <x-button class="mt-[55px]">See all</x-button>
        </div>
    </x-container>
    <div class="w-full ml-auto mt-[30px] lg:-ml-[50px] max-w-[720px] lg:mt-[380px] xlm:-ml-[1.282%] xlm:mt-[253px]">

        <div class="relative w-full max-w-[720px] aspect-[720/806]">

            <div class="absolute top-0 right-0 w-[92.08%] aspect-[663/772]
                    bg-[url('/resources/images/ultimate-features/phone-background.png')]
                    bg-no-repeat bg-[length:100%_100%]">
            </div>

            <img class="absolute left-0 top-[12.03%] w-[63.61%] h-auto"
                 src="{{ Vite::asset('resources/images/ultimate-features/phone1.png') }}"
                 alt="Enhance Productivity">

            <img class="absolute bottom-0 right-[7.638%] w-[64.03%] h-auto"
                 src="{{ Vite::asset('resources/images/ultimate-features/phone2.png') }}"
                 alt="Enhance Productivity">
        </div>
    </div>
</section>


