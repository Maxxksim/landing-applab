<section>
    <x-container class="flex flex-col items-center lg:flex-row lg:gap-[18px] lg:items-stretch">
        <div class="order-2 lg:order-none self-center lg:self-start w-full max-w-[608px] px-[10%] lg:px-0 lg:ml-[40px] xlm:-ml-[40px] lg:mt-[168px]">
            <x-features-phone />
        </div>
        <div class="flex flex-col items-center order-1 text-center mt-[50px] lg:order-none lg:mt-[220px] lg:mr-[40px] lg:text-left lg:items-stretch md:mt-[115px]">
            <h4 class="text-[#242f51] text-4xl font-semibold max-w-[300px]">Awesome apps
                features</h4>
            <div class="text-[#616368] text-base max-w-[450px] mt-[25px] lg:w-[450px]">
                Increase productivity with a simple to-do app. app for
                managing your personal budgets.
            </div>
            <div class="flex flex-col gap-[52px] md:mt-[80px] mt-[46px] items-center lg:items-stretch">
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