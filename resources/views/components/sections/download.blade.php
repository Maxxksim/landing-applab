<section>
    <x-container class="max-w-[1600px] relative flex flex-col lg:flex-row">
        <div class="relative z-10 mt-[40px] lg:ml-[50px] lg:pb-[300px] text-center flex flex-col items-center
         lg:items-stretch lg:text-left xlm:ml-[200px] xlm:mt-[96px] xlm:pb-[165px]">
            <x-heading>
                <h2 class="text-[30px] md:text-[36px] lg:text-[42px] xlm:text-5xl ">Download our App now !</h2>
            </x-heading>
            <x-sub-heading class="mt-[30px] max-w-[634px]">
                The rise of mobile devices transforms the way we consume information entirely
                and the world's most relevant channels such as Facebook.
            </x-sub-heading>
            <div class="flex gap-[38px] mt-[25px] md:mt-[51px] w-fit">
                <button class="cursor-pointer max-w-[185px] max-h-[55px]">
                    <img class="w-full h-auto"
                         src="{{ Vite::asset('resources/images/download/google-play.png') }}"
                         alt="Google Play">
                </button>
                <button class="cursor-pointer max-w-[185px] max-h-[55px]">
                    <img class="w-full h-auto"
                         src="{{ Vite::asset('resources/images/download/app-store.png') }}" alt="App Store">
                </button>
            </div>
        </div>
        <div class="-mb-[min(60px,7.11%)] lg:mb-0 lg:absolute bg-[url('../images/download/background.svg')] max-w-[844px] aspect-[844/472] -right-[9px]
         bottom-0 w-full bg-contain bg-center bg-no-repeat">
        </div>
    </x-container>
</section>