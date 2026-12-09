@php
    $resources = [
        ['alt' => 'Download it on Google Play', 'image' => 'google-play.png'],
        ['alt' => 'Download it on App Store', 'image' => 'app-store.png'],
    ];
@endphp

<section class="overflow-x-clip">
    <x-container class="max-w-[1600px] relative flex flex-col lg:flex-row">
        <div class="relative z-10 mt-[40px] lg:ml-[50px] lg:pb-[300px] text-center flex flex-col items-center
         lg:items-stretch lg:text-left xlm:ml-[200px] xlm:mt-[96px] xlm:pb-[165px]">
            <x-heading  size="title-xl" class="text-balance">
               Download our App now !
            </x-heading>
            <x-sub-heading class="mt-[30px] max-w-[634px]">
                The rise of mobile devices transforms the way we consume information entirely
                and the world's most relevant channels such as Facebook.
            </x-sub-heading>
            <div class="flex gap-[38px] mt-[25px] md:mt-[51px] w-fit">
                @foreach($resources as $resource)
                    <button class="cursor-pointer max-w-[185px] max-h-[55px] hover:scale-110 focus-visible:scale-[1.1]">
                        <img class="w-full h-auto"
                             src="{{ Vite::asset('resources/images/download/' . $resource['image']) }}"
                             alt="{{ $resource['alt'] }}" loading="lazy">
                    </button>
                @endforeach
            </div>
        </div>
        <div class="-mb-[min(60px,7.11%)] lg:mb-0 lg:absolute bg-[url('../images/download/background.svg')] max-w-[844px] aspect-[844/472] -right-[9px]
         bottom-0 w-full bg-contain bg-center bg-no-repeat">
        </div>
    </x-container>
</section>