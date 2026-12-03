<sectoin>
    <x-container class="flex flex-col items-center text-center">
        <x-h4 class="max-w-[571px] mt-[50px] lg:mt-[174px]">Get awesome features, without
            extra charges
        </x-h4>
        <x-sub-heading class="max-w-[634px] mt-[33px]">
            The rise of mobile devices transforms the way we consume information entirely
            and the world's most elevant channels such as Facebook.
        </x-sub-heading>

        <div class="max-w-[283px] w-full flex border-2 border-[#ebebeb] text-white rounded-[29px] mt-[41px] mb-[19px] lg:mt-[82px] lg:mb-[39px]">
            <x-button variant="switcher" class="m-[3px_0px_3px_3px]">
                Monthly
            </x-button>
            <x-button variant='switcher' class="m-[3px_0px_3px_3px] bg-white text-[#616368]/[0.749]">
                Annually
            </x-button>
        </div>

        <div class="mt-[43px] flex w-full flex-col items-center gap-[40px] lg:flex-row lg:justify-center">
            <x-plan-card/>
            <x-plan-card selected-plan="pro" />
        </div>
    </x-container>
</sectoin>

