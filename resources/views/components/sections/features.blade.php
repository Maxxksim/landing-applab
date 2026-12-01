<section>
    <x-container class="flex gap-[20px] flex-col items-center lg:flex-row lg:gap-[40px] lg:items-stretch">
        <x-features-phone class="order-2 mx-[15px] max-w-[608px] min-[1440px]:-ml-[40px] lg:ml-[40px] lg:mt-[168px] self-start lg:order-1" />
        <div class="flex flex-col items-center order-1 text-center mt-[50px] lg:mt-[231px] lg:order-2 lg:mr-[40px] lg:text-left lg:items-stretch md:mt-[115px]">
            <h4 class="text-[#242f51] text-4xl font-semibold max-w-[300px]">Awesome apps
                features</h4>
            <div class="text-[#616368] text-base max-w-[500px] mt-[30px]">
                Increase productivity with a simple to-do app. app for
                managing your personal budgets.
            </div>
            <div class="flex flex-col gap-[62px] md:mt-[92px] mt-[46px] items-center lg:items-stretch">
                <x-feature-card icon-name="speed" card-color="red" class="md:flex-row flex-col">
                    <x-slot:title>
                        Fast Performance
                    </x-slot:title>
                    Get your blood tests delivered at
                    home collect a sample from the
                    news your blood tests.
                </x-feature-card>
                <x-feature-card icon-name="prototyping" card-color="blue" class="md:flex-row flex-col">
                    <x-slot:title>
                        Prototyping
                    </x-slot:title>
                    Get your blood tests delivered at
                    home collect a sample from the
                    news your blood tests.
                </x-feature-card>
                <x-feature-card icon-name="vector" card-color="green" class="md:flex-row flex-col">
                    <x-slot:title>
                        Vector Editing
                    </x-slot:title>
                    Get your blood tests delivered at
                    home collect a sample from the
                    news your blood tests.
                </x-feature-card>
            </div>
        </div>
    </x-container>
</section>