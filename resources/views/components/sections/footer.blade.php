@php
    $socials = [
        ['icon' => 'facebook', 'label' => 'AppLab on Facebook', 'link' => 'https://www.facebook.com'],
        ['icon' => 'twitter',  'label' => 'AppLab on Twitter',  'link' => 'https://twitter.com'],
        ['icon' => 'slack',    'label' => 'AppLab on Slack',    'link' => 'https://slack.com'],
        ['icon' => 'github',   'label' => 'AppLab on GitHub',   'link' => 'https://github.com'],
    ];
@endphp

<footer x-data class="bg-footer lg:-mt-[60px]">
    <x-container class="flex flex-col items-center">
        <x-logo variant="footer" class="mt-[23px] xs:mt-[57px] lg:mt-[115px]"/>
        <x-nav :is-header="false" class="text-white mt-[26px] md:mt-[40px] flex flex-col md:flex-row"/>
        <div class="text-white/60 flex gap-[5px] mt-[25px] md:mt-[35px]">
            @foreach($socials as $social)
                <x-link variant="social" :href="$social['link']" target="_blank" rel="noopener noreferrer"
                        :aria-label="$social['label']" class="w-[44px] h-[44px]">
                    <x-icon :name="$social['icon']" icon-size="w-[31px] h-[31px]"/>
                </x-link>
            @endforeach
        </div>
        <div class="text-center text-xs text-white/60 mt-[23px] mb-[32px] xs:mt-[40px] xs:mb-[64px] md:text-sm md:mt-[80px] lg:mb-[127px]">
            Copyright© Arifur Rahman Tushar 2019. All rights reserved
        </div>
    </x-container>
</footer>


