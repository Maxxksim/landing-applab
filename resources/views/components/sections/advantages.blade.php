@php
    $text = 'Get your blood tests delivered at home collect a sample from the news your blood tests.';

    $features = [
        ['icon' => 'app',              'title' => 'App Development', 'text' => $text, 'colors' => ['iconBg' => 'bg-tone-rose-soft']],
        ['icon' => 'trophy',           'title' => '10 Times Award',  'text' => $text, 'colors' => ['iconBg' => 'bg-tone-sky']],
        ['icon' => 'cloud-storage',    'title' => 'Cloud Storage',   'text' => $text, 'colors' => ['iconBg' => 'bg-tone-sandy']],
        ['icon' => 'customization',    'title' => 'Customization',   'text' => $text, 'colors' => ['iconBg' => 'bg-tone-green-soft']],
        ['icon' => 'ux-planning',      'title' => 'UX Planning',     'text' => $text, 'colors' => ['iconBg' => 'bg-tone-blue-soft']],
        ['icon' => 'customer-support', 'title' => 'Customer Support','text' => $text, 'colors' => ['iconBg' => 'bg-tone-peach']],
    ];
@endphp

<section>
    <x-section-line class="mb-[35px] mt-[35px] md:mb-[70px] lg:mt-[73px] lg:mb-[141px]"/>
    <x-container>
        <div class="flex flex-col items-center gap-[35px] text-center mb-[94px]">
            <x-heading size="title-md" class="max-w-[450px]">
                Why you should choose
                our app
            </x-heading>
            <x-sub-heading class="max-w-[640px]">The rise of mobile devices transforms the way
                we consume
                information entirely
                and the world's most elevant channels such as Facebook.
            </x-sub-heading>
        </div>
        <div class="grid gap-x-[47px] grid-cols-1 gap-y-[70px] xlm:gap-x-[85px] justify-center
        md:grid-cols-[repeat(2,max-content)] lg:grid-cols-[repeat(3,max-content)]">
            @foreach ($features as $feature)
                <x-feature-card :feature="$feature" class="flex-col text-center gap-[28px]"/>
            @endforeach
        </div>
    </x-container>
</section>


