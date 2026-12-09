<section x-data class="relative overflow-clip" id="home">
    <div class="absolute inset-x-0 bottom-0 h-[245px]
                bg-[url('../images/hero/background/city.png')]
                bg-[length:1600px_auto] bg-[position:center_bottom] bg-repeat-x"></div>

    <div class="absolute right-[105px] -bottom-[2px] w-[1600px] h-[865px]
                bg-[url('../images/hero/background/figures1.svg')]
                bg-[length:100%_100%]"></div>

    <div class="absolute bottom-[160px] w-[788px] h-[630px]
                bg-[url('../images/hero/background/figures2.png')]
                bg-[length:100%_100%]"></div>
    <x-container class="relative flex flex-col items-center md:flex-row">
        <div class="relative z-10 flex flex-col text-center items-center mt-[150px]
        md:ml-[30px] md:mr-[55px] md:text-left md:block
         lg:ml-[70px]  xlm:mt-[396px] xlm:max-w-[550px] xlm:self-start xlm:mr-[110px]">

            <div class="flex items-center max-w-[280px] h-[35px] w-full rounded-[18px] bg-badge
            gap-[9px] md:min-w-[335px] lg:max-w-[362px]">
                <div class="w-[39px] h-[35px] bg-gold rounded-[17px] flex justify-center items-center">
                    <x-icon name="check" class="w-[19px] h-[19px]"/>
                </div>
                <div class="md:text-lg text-sm">
                    #1 Editiors Choice App of 2020
                </div>
            </div>

            <x-heading level="1" size="hero" class="mt-[24px]">
                Best app for your modern lifestyle
            </x-heading>
            <x-sub-heading class="max-w-[450px] leading-[155%] mt-[12px]">
                Increase productivity with a simple to-do app. app for
                managing your personal budgets.
            </x-sub-heading>
            <div class="flex items-center md:gap-[27px] gap-[13px] mt-[40px]">
                <x-button>Try for free</x-button>
                <x-link href="#" class="text-accent text-base text-center">Watch demo video</x-link>
            </div>
        </div>
        <div class="flex justify-center items-center w-full max-w-[363px] aspect-[363/730] mb-[10px] mr-0 mt-[30px] lg:mt-[206px]
         lg:mr-[50px] md:mt-[103px]  md:mr-[30px]  md:self-start md:mb-[66px]  drop-shadow-phone">
            <img class="h-full w-full object-contain"
                 src="{{ Vite::asset('resources/images/hero/phone.svg') }}"
                 alt="App screen is showing statistics">
        </div>
    </x-container>
</section>


