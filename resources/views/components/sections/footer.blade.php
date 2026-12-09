@php
    $socials = [
        ['icon' => 'facebook', 'label' => 'AppLab on Facebook'],
        ['icon' => 'twitter',  'label' => 'AppLab on Twitter'],
        ['icon' => 'slack',    'label' => 'AppLab on Slack'],
        ['icon' => 'github',   'label' => 'AppLab on GitHub'],
    ];
@endphp

<footer x-data class="bg-footer lg:-mt-[60px]">
    <x-container class="flex flex-col items-center">
        <x-logo variant="footer" class="mt-[23px] xs:mt-[57px] md:mt-[115px]"/>
        <x-nav :is-header="false" class="text-white mt-[26px] md:mt-[52px] flex flex-col md:flex-row"/>
        <div class="text-white/20 flex gap-[10px] mt-[25px] md:mt-[52px]">
            @foreach($socials as $social)
                <x-link variant="social" href="#" :aria-label="$social['label']" class="w-[44px] h-[44px]">
                    <x-icon :name="$social['icon']" icon-size="w-[31px] h-[31px]"/>
                </x-link>
            @endforeach
        </div>
        <div class="text-center text-xs text-white/20 mt-[23px] mb-[32px] xs:mt-[46px] xs:mb-[64px] md:text-sm md:mt-[91px] md:mb-[127px]">
            Copyright© Arifur Rahman Tushar 2019. All rights reserved
        </div>
    </x-container>
</footer>


