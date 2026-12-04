@php
    $colors = [
        'performance' => ['iconBg' => 'bg-[#ffecef]', 'icon' => 'text-[#f55767]', 'title' => 'text-[#f55767]'],
        'prototyping' => ['iconBg' => 'bg-[#f4f4ff]', 'icon' => 'text-[#2563ff]', 'title' => 'text-[#2563ff]'],
        'vector' => ['iconBg' => 'bg-[#e4ffee]', 'icon' => 'text-[#40975f]', 'title' => 'text-[#40975f]'],
];
@endphp


<section>
    <x-container class="flex flex-col items-center lg:flex-row lg:gap-[18px] lg:items-stretch">
        <div class="order-2 lg:order-none self-center lg:self-start w-full max-w-[608px] px-[10%] lg:px-0 lg:ml-[40px] xlm:-ml-[40px] lg:mt-[168px]">
            <div {{ $attributes->merge(['class' => 'relative w-full aspect-[672/839]']) }}>
                <div class="absolute top-[23.84%] -left-[3.29%] w-full aspect-[608/576] bg-no-repeat bg-contain
                bg-[url('/resources/images/features/ellipse1.svg')]"></div>

                <div class="absolute bottom-[6.56%] left-[1.64%] w-[59.87%] aspect-[364/362] bg-no-repeat bg-contain
                bg-[url('/resources/images/features/ellipse2.svg')]"></div>

                <div class="absolute top-[20.26%] -left-[9.87%] w-[110.53%] aspect-[672/715] bg-no-repeat bg-contain
                bg-[url('/resources/images/features/curved-line.svg')]"></div>

                <img class="relative w-[94.736%] aspect-[576/839] object-contain"
                     src="{{ Vite::asset('resources/images/features/phone.png') }}"
                     alt="Smart Search">
            </div>
        </div>
        <div class="flex flex-col items-center order-1 text-center mt-[50px] lg:order-none lg:mt-[220px] lg:mr-[40px] lg:text-left lg:items-stretch md:mt-[115px]">
            <h4 class="text-[#242f51] text-4xl font-semibold max-w-[300px]">Awesome apps
                features</h4>
            <div class="text-[#616368] text-base max-w-[450px] mt-[25px] lg:w-[450px]">
                Increase productivity with a simple to-do app. app for
                managing your personal budgets.
            </div>
            <div class="flex flex-col gap-[52px] md:mt-[80px] mt-[46px] items-center lg:items-stretch">
                <x-feature-card icon-name="speed" :colors="$colors['performance']" class="md:flex-row flex-col">
                    <x-slot:title>
                        Fast Performance
                    </x-slot:title>
                    Get your blood tests delivered at
                    home collect a sample from the
                    news your blood tests.
                </x-feature-card>
                <x-feature-card icon-name="prototyping" :colors="$colors['prototyping']" class="md:flex-row flex-col">
                    <x-slot:title>
                        Prototyping
                    </x-slot:title>
                    Get your blood tests delivered at
                    home collect a sample from the
                    news your blood tests.
                </x-feature-card>
                <x-feature-card icon-name="vector" :colors="$colors['vector']" class="md:flex-row flex-col">
                    <x-slot:title>
                        Vector Editing
                    </x-slot:title>
                    Get your blood tests delivered at
                    home collect a sample from the
                    news your blood tests.
                </x-feature-card>
            </div>
        </div>
    </x-container>
</section>

