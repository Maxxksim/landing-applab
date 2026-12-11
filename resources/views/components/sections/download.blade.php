@php
    $resources = [
        ['alt' => 'Get it on Google Play', 'image' => 'google-play.png', 'link' => 'https://play.google.com/store/'],
        ['alt' => 'Download it on App Store', 'image' => 'app-store.png', 'link' => 'https://www.apple.com/app-store/'],
    ];
@endphp

<section class="overflow-x-clip">
    <x-container class="max-w-[1600px] relative flex flex-col lg:flex-row">
        <div class="relative z-10 mt-[25px] md:mt-[50px] lg:ml-[50px] lg:pb-[320px] text-center flex flex-col items-center
         lg:items-stretch lg:text-left xlm:ml-[195px] xlm:mt-[100px] xlm:pb-[161px]">
            <x-heading size="title-xl">
               Download our App now !
            </x-heading>
            <x-sub-heading class="mt-[30px] max-w-[634px]">
                The rise of mobile devices transforms the way we consume information entirely
                and the world's most relevant channels such as Facebook.
            </x-sub-heading>
            <div class="flex gap-[30px] w-fit mt-[25px] md:mt-[45px] md:ml-[5px]">
                @foreach($resources as $resource)
                    <x-link href="{{ $resource['link'] }}" class="max-w-[185px] max-h-[55px] hover:scale-110 focus-visible:scale-[1.1]">
                        <img class="w-full h-auto"
                             src="{{ Vite::asset('resources/images/download/' . $resource['image']) }}"
                             alt="{{ $resource['alt'] }}" loading="lazy">
                    </x-link>
                @endforeach
            </div>
        </div>
        <div class="-mb-[min(60px,7.11%)] lg:mb-0 lg:absolute bg-[url('../images/download/background.svg')] max-w-[844px] aspect-[844/472] -right-[9px]
         bottom-0 w-full bg-contain bg-center bg-no-repeat">
        </div>
    </x-container>
</section>