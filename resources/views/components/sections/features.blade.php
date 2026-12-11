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
        <div class="w-full max-w-[672px] lg:relative mt-[20px] lg:h-[885px] lg:-ml-[19px] lg:-mr-[20px] lg:mt-[126px] xlm:mt-[168px] lg:self-start xlm:-ml-[44px]">
            <div class="relative w-full aspect-[672/885] lg:absolute lg:bottom-0 lg:left-0">
                <div class="absolute top-[22.6%] left-[5.952%] w-[90.476%] aspect-[608/576] bg-no-repeat bg-contain
        bg-[url('/resources/images/features/ellipse1.svg')]"></div>

                <div class="absolute bottom-[11.41%] left-[10.417%] w-[54.167%] aspect-[364/362] bg-no-repeat bg-contain
        bg-[url('/resources/images/features/ellipse2.svg')]"></div>

                <div class="absolute bottom-0 left-0 w-full aspect-[672/715] bg-no-repeat bg-contain
        bg-[url('/resources/images/features/curved-line.svg')]"></div>

                <img class="absolute top-0 left-[8.929%] w-[85.714%] aspect-[576/839] object-contain"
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

