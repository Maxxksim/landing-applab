<section class="relative overflow-hidden">
    <div class="absolute inset-x-0 bottom-0 h-[245px]
                bg-[url('../images/hero/background/city.png')]
                bg-[length:1600px_auto] bg-[position:center_bottom] bg-repeat-x"></div>
    <x-container class="relative flex flex-col items-center md:flex-row">
        <div class="absolute inset-0">
            <img src="{{ Vite::asset('resources/images/hero/background/figures1.svg') }}"
                 class="absolute -right-[89px] -bottom-[2px] w-[1600px] h-[865px] max-w-none">
            <img src="{{ Vite::asset('resources/images/hero/background/figures2.png') }}"
                 class="absolute -left-[191px] bottom-[160px]  w-[788px] h-[630px] max-w-none">
        </div>
        <div id="home" class="max-w-[550px] relative z-10 flex flex-col text-center items-center mt-[110px]
        xlm:self-start xlm:mt-[396px] lg:mr-[110px] lg:ml-[70px] md:ml-[30px] md:mr-[55px] md:text-left md:block">
            <div class="flex items-center max-w-[362px] h-[35px] w-full rounded-[18px] bg-[#e2eaed] gap-[9px]">
                <div class="w-[39px] h-[35px] bg-[#feaa25] rounded-[17px] flex justify-center items-center">
                    <x-icon name="check" class="w-[19px] h-[19px]"/>
                </div>
                <div class="md:text-lg text-sm">
                    #1 Editiors Choice App of 2020
                </div>
            </div>
            <h1 class="lg:text-6xl md:text-5xl text-4xl leading-[125%] text-[#242f51] font-semibold mt-[24px]">Best
                app for
                your
                modern lifestyle</h1>
            <div class="lg:text-lg text-sm max-w-[450px] leading-[155%] text-[#616368] mt-[12px]">
                Increase productivity with a simple to-do app. app for
                managing your personal budgets.
            </div>
            <div class="flex items-center md:gap-[27px] gap-[13px] mt-[40px]">
                <x-button>Try for free</x-button>
                <x-link class="text-[#2500f9] text-base text-center">Watch demo video</x-link>
            </div>
        </div>
        <div class="flex justify-center items-center w-full max-w-[363px] aspect-[363/730] mb-[10px] mr-0 mt-[30px] lg:mt-[206px]
         lg:mr-[50px] md:mt-[103px]  md:mr-[30px]  md:self-start md:mb-[66px]  drop-shadow-[0_20px_30px_rgba(36,47,81,0.25)]">
            <img class="h-full w-full object-contain"
                 src="{{ Vite::asset('resources/images/hero/phone.svg') }}"
                 alt="Manage Statistics">
        </div>
    </x-container>
</section>


