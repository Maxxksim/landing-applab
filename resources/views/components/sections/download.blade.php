@php
    $resources = [
        ['name' => 'Google Play', 'image' => 'google-play.png'],
        ['name' => 'App Store', 'image' => 'app-store.png'],
    ];
@endphp

<section>
    <x-container class="max-w-[1600px] relative flex flex-col lg:flex-row">
        <div class="relative z-10 mt-[40px] lg:ml-[50px] lg:pb-[300px] text-center flex flex-col items-center
         lg:items-stretch lg:text-left xlm:ml-[200px] xlm:mt-[96px] xlm:pb-[165px]">
            <x-heading>
                <h2 class="text-[30px] md:text-[36px] lg:text-[42px] xlm:text-5xl leading-[120.83%]">Download our App now !</h2>
            </x-heading>
            <x-sub-heading class="mt-[30px] max-w-[634px]">
                The rise of mobile devices transforms the way we consume information entirely
                and the world's most relevant channels such as Facebook.
            </x-sub-heading>
            <div class="flex gap-[38px] mt-[25px] md:mt-[51px] w-fit">
                @foreach($resources as $resource)
                    <button class="cursor-pointer max-w-[185px] max-h-[55px] hover:scale-[1.1] focus-visible:scale-[1.1]">
                        <img class="w-full h-auto"
                             src="{{ Vite::asset('resources/images/download/' . $resource['image']) }}"
                             alt="{{ $resource['name'] }}">
                    </button>
                @endforeach
            </div>
        </div>
        <div class="-mb-[min(60px,7.11%)] lg:mb-0 lg:absolute bg-[url('../images/download/background.svg')] max-w-[844px] aspect-[844/472] -right-[9px]
         bottom-0 w-full bg-contain bg-center bg-no-repeat">
        </div>
    </x-container>
</section>