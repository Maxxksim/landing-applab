<header x-data="{ isOpened: false }" @menu-closing="isOpened = false" class="absolute top-0 left-0 z-50 w-full">
    <div
            x-show="isOpened"
            x-transition.opacity.duration.300ms
            @click="isOpened = false"
            class="fixed inset-0 -z-10 bg-[#242f51]/40  backdrop-blur-sm md:hidden"></div>
    <x-container class="flex items-center lg:h-[244px] h-[122px] justify-between">
        <x-logo/>
        <div>
            <button
                    type="button"
                    @click="isOpened = !isOpened"
                    class="flex flex-col gap-3 min-h-[45px] justify-center md:hidden"
                    :class="isOpened && 'relative'"
                    :aria-expanded="isOpened"
                    :aria-label="isOpened ? 'Close menu' : 'Open menu'">
                <x-burger-line ::class="isOpened && 'rotate-45 absolute'"/>
                <x-burger-line ::class="isOpened && 'opacity-0'"/>
                <x-burger-line ::class="isOpened && '-rotate-45 absolute'"/>
            </button>
        </div>
        <x-nav  x-cloak
                class="md:ml-auto md:border-0 md:flex"
                ::class="isOpened
            ? 'flex flex-col absolute z-50 top-[150px] inset-x-4 rounded-md border border-[#242f51] bg-[#fcae61] p-6 md:static md:flex-row md:w-auto md:bg-transparent md:p-0'
            : 'hidden'"/>
        <x-button class="hidden ml-[26px] lg:ml-[53px] md:ml-[26px] md:block">
            Try for free
        </x-button>

    </x-container>
</header>



