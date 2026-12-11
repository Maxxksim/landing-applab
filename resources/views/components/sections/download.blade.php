@php
    $resources = [
        ['alt' => 'Get it on Google Play', 'image' => 'google-play.png', 'link' => 'https://play.google.com/store/'],
        ['alt' => 'Download it on App Store', 'image' => 'app-store.png', 'link' => 'https://www.apple.com/app-store/'],
    ];
@endphp

<section class="overflow-x-clip">
    <x-container class="max-w-[1600px] relative flex flex-col lg:flex-row">
        <div class="relative z-10 mt-[25px] md:mt-[50px] lg:ml-[15px] text-center flex flex-col items-center
         lg:items-stretch lg:text-left xlm:ml-[195px] lg:mt-[7.0138%] lg:pb-[7.0138%] xlm:pb-[105px] xlm:mt-[101px]">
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
        <div class="relative lg:absolute bottom-0 -right-[9px] w-full max-w-[844px]
        lg:w-[min(844px,calc(100%_-_570px))] xlm:w-[min(844px,calc(100%_-_750px))]">
            <div class="aspect-[844/472] -mb-[7.11%]
                bg-[url('../images/download/background.svg')] bg-contain bg-center bg-no-repeat">
            </div>
        </div>
    </x-container>
</section>