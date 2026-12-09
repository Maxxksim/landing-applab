@php
    $text = 'Get your blood tests delivered at home collect a sample from the news your blood tests.';

    $features = [
        [
            'icon' => 'app',
            'title' => 'App Development',
            'text' => $text,
            'colors' => ['iconBg' => 'bg-tone-rose-soft'],
        ],
        [
            'icon' => 'ux-planning',
            'title' => 'UX Planning',
            'text' => $text,
            'colors' => ['iconBg' => 'bg-tone-green-soft'],
        ],
        [
            'icon' => 'cloud-storage',
            'title' => 'Cloud Storage',
            'text' => $text,
            'colors' => ['iconBg' => 'bg-tone-sandy'],
        ],
        [
            'icon' => 'customer-support',
            'title' => 'Customer Support',
            'text' => $text,
            'colors' => ['iconBg' => 'bg-tone-blue-soft'],
        ],
    ];
@endphp

<section class="flex flex-col lg:flex-row">
    <x-container class="relative flex flex-col items-center lg:items-start lg:flex-row">

        <div class="flex flex-col text-center items-center lg:items-stretch lg:text-left lg:ml-[40px]">

            <x-heading  size="title-md" class="mt-[50px] max-w-[320px] lg:mt-[196px]">Ultimate features
                that we built
            </x-heading>
            <x-sub-heading class="max-w-[392px] mt-[30px]">
                The rise of mobile devices transforms the way we
                consume information entirely.
            </x-sub-heading>


            <div class="grid grid-cols-[repeat(1,max-content)] justify-center content-center gap-y-[60px] gap-x-[25px] mt-[64px]
             md:grid-cols-[repeat(2,max-content)] xlm:gap-x-[95px]">

                @foreach ($features as $feature)
                    <x-feature-card :feature="$feature"
                                    class="flex-col text-center items-center lg:items-start lg:text-left"/>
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
                 alt="Phone screen is focusing on enhance productivity with the app" loading="lazy">

            <img class="absolute bottom-0 right-[7.638%] w-[64.03%] h-auto"
                 src="{{ Vite::asset('resources/images/ultimate-features/phone2.png') }}"
                 alt="Phone screen is showing planning ability in the app" loading="lazy">
        </div>
    </div>
</section>


