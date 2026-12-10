@php
    $text = 'Get your blood tests delivered at home collect a sample from the news your blood tests.';
    $colors = [
        'performance' => ['iconBg' => 'bg-tone-rose-soft', 'icon' => 'text-tone-rose', 'title' => 'text-tone-rose'],
        'prototyping' => ['iconBg' => 'bg-tone-blue-soft', 'icon' => 'text-tone-blue', 'title' => 'text-tone-blue'],
        'vector' => ['iconBg' => 'bg-tone-green-soft', 'icon' => 'text-tone-green', 'title' => 'text-tone-green'],
    ];

    $features = [
        [
            'icon' => 'speed',
            'title' => 'Fast Performance',
            'text' => $text,
            'colors' => $colors['performance'],
        ],
        [
            'icon' => 'prototyping',
            'title' => 'Prototyping',
            'text' => $text,
            'colors' => $colors['prototyping'],
        ],
        [
            'icon' => 'vector',
            'title' => 'Vector Editing',
            'text' => $text,
            'colors' => $colors['vector'],
        ],
    ];

@endphp


<section>
    <x-container max-w="max-w-[1330px]" class="flex flex-col items-center lg:flex-row lg:items-stretch lg:gap-[37px]">
        <div class="max-w-fit w-full mt-[20px] lg:ml-[25px] lg:mx-0 lg:mt-[168px] lg:self-start xlm:ml-0">
            <div class="relative w-full max-w-[608px] aspect-[672/839]">
                <div class="absolute top-[23.84%] -left-[0.658%] w-full aspect-[608/576] bg-no-repeat bg-contain
                bg-[url('/resources/images/features/ellipse1.svg')]"></div>

                <div class="absolute bottom-[6.56%] left-[4.272%] w-[59.87%] aspect-[364/362] bg-no-repeat bg-contain
                bg-[url('/resources/images/features/ellipse2.svg')]"></div>

                <div class="absolute top-[20.26%] -left-[7.238%] w-[110.53%] aspect-[672/715] bg-no-repeat bg-contain
                bg-[url('/resources/images/features/curved-line.svg')]"></div>

                <img class="relative block mx-auto w-[94.736%] aspect-[576/839] object-contain"
                     src="{{ Vite::asset('resources/images/features/phone.png') }}"
                     alt="Phone is showing the app's smart searching" loading="lazy">
            </div>
        </div>
        <div class="flex flex-col items-center text-center
             lg:mt-[220px] lg:mr-[25px] lg:text-left lg:items-stretch xlm:mr-[40px]">
            <x-heading id="key-features" size="title-md" class="max-w-[300px]">
                Awesome apps features
            </x-heading>
            <x-sub-heading class="max-w-[450px] mt-[25px] lg:w-[450px]">
                Increase productivity with a simple to-do app. app for
                managing your personal budgets.
            </x-sub-heading>
            <div class="flex flex-col items-center  gap-[52px] md:mt-[80px] mt-[46px] lg:items-stretch">
                @foreach($features as $feature)
                    <x-feature-card :feature="$feature" class="md:flex-row flex-col gap-[35px]"/>
                @endforeach
            </div>
        </div>
    </x-container>
</section>

