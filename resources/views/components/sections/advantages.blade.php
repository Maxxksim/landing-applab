@php
    $text = 'Get your blood tests delivered at home collect a sample from the news your blood tests.';

    $features = [
        ['icon' => 'app',              'title' => 'App Development', 'text' => $text, 'colors' => ['iconBg' => 'bg-[#ffecef]']],
        ['icon' => 'trophy',           'title' => '10 Times Award',  'text' => $text, 'colors' => ['iconBg' => 'bg-[#eaf9ff]']],
        ['icon' => 'cloud-storage',    'title' => 'Cloud Storage',   'text' => $text, 'colors' => ['iconBg' => 'bg-[#fff6d3]']],
        ['icon' => 'customization',    'title' => 'Customization',   'text' => $text, 'colors' => ['iconBg' => 'bg-[#e4ffee]']],
        ['icon' => 'ux-planning',      'title' => 'UX Planning',     'text' => $text, 'colors' => ['iconBg' => 'bg-[#f4f4ff]']],
        ['icon' => 'customer-support', 'title' => 'Customer Support','text' => $text, 'colors' => ['iconBg' => 'bg-[#fdeee4]']],
    ];
@endphp

<section>
    <x-section-line class="mb-[35px] mt-[35px] md:mb-[70px] lg:mt-[73px] lg:mb-[141px]"/>
    <x-container>
        <div class="flex flex-col items-center gap-[35px] text-center mb-[94px]">
            <h4 class="text-[#242f51] text-[24px] max-w-[450px] font-semibold
            md:text-[27px] lg:text-[30px] xlm:text-4xl">
                Why you should choose
                our app
            </h4>
            <div class="text-[#616368] md:text-base text-sm max-w-[640px]">The rise of mobile devices transforms the way
                we consume
                information entirely
                and the world's most elevant channels such as Facebook.
            </div>
        </div>
        <div class="grid gap-x-[47px] grid-cols-1 gap-y-[70px] xlm:gap-x-[95px] justify-center
        md:grid-cols-[repeat(2,max-content)] lg:grid-cols-[repeat(3,max-content)]">
            @foreach ($features as $feature)
                <x-feature-card :feature="$feature" class="flex-col text-center"/>
            @endforeach
        </div>
    </x-container>
</section>


