@php
    $comments = [
        [
            'mark' => 5,
            'title' => 'User friendly & Customizable',
            'text' => 'Bring to the table win-win survival strategies to ensure proactive domination.
             At the end of the day, going forward, a new normal that has evolved from generation X is on the runway heading towards a streamlined cloud solution.
             User generated content in real-time will have multiple touchpoints for offshoring.',
            'author' => [
                'image' => 'resources/images/testimonial/client8.png',
                'name' => 'Zoltan Nemeth',
                'description' => 'CEO of Pixler Lab',
            ],
        ],
        [
            'mark' => 3,
            'title' => 'User friendly & Customizable',
            'text' => 'Bring to the table win-win survival strategies to ensure proactive domination.
             At the end of the day, going forward, a new normal that has evolved from generation X is on the runway heading towards a streamlined cloud solution.
             User generated content in real-time will have multiple touchpoints for offshoring.',
            'author' => [
                'image' => 'resources/images/testimonial/client6.png',
                'name' => 'Zoltan Nemeth',
                'description' => 'CEO of Pixler Lab',
            ],
        ],
                [
            'mark' => 1,
            'title' => 'User friendly & Customizable',
            'text' => 'Bring to the table win-win survival strategies to ensure proactive domination.
             At the end of the day, going forward, a new normal that has evolved from generation X is on the runway heading towards a streamlined cloud solution.
             User generated content in real-time will have multiple touchpoints for offshoring.',
            'author' => [
                'image' => 'resources/images/testimonial/client3.png',
                'name' => 'Zoltan Nemeth',
                'description' => 'CEO of Pixler Lab',
            ],
        ],
    ];

    $activeBtn = 'bg-[#eff3f8] text-[#2500f9] cursor-pointer hover:scale-110 focus-visible:scale-110 hover:shadow-[0_0_15px_rgba(0,0,0,0.15)] focus-visible:shadow-[0_0_15px_rgba(0,0,0,0.15)]';
    $notActiveBtn = 'pointer-events-none text-[#dee1e6]';
    $maxMark = 5;
@endphp

<section>
    <x-container max-w="max-w-[1600px]" x-data="{ slideIndex: 0, totalComments: {{ count($comments) }} }"
                 class="flex items-start">
        <div class="flex mt-[290px] -mr-[20px] border-2 max-w-[823px] aspect-[823/520]">
            <div class="w-full max-w-[823px] self-end border-2">
                <img src="{{ Vite::asset('resources/images/testimonial/world-map.png') }}"
                     alt="World map"
                     class="w-full max-w-[823px] aspect-[823/502] object-contain">
            </div>
            <img src="{{ Vite::asset('resources/images/testimonial/client1.png') }}" alt="Client" class="w-[397px] h-[266px] object-contain">
            <img src="{{ Vite::asset('resources/images/testimonial/client2.png') }}" alt="Client" class="w-[161px] h-[108px] object-contain">
            <img src="{{ Vite::asset('resources/images/testimonial/client3.png') }}" alt="Client" class="w-[149px] h-[99px] object-contain">
            <img src="{{ Vite::asset('resources/images/testimonial/client4.png') }}" alt="Client" class="w-[299px] h-[199px] object-contain">
            <img src="{{ Vite::asset('resources/images/testimonial/client5.png') }}" alt="Client" class="w-[241px] h-[160px] object-contain">
            <img src="{{ Vite::asset('resources/images/testimonial/client6.png') }}" alt="Client" class="w-[286px] h-[166px] object-contain">
            <img src="{{ Vite::asset('resources/images/testimonial/client7.png') }}" alt="Client" class="w-[208px] h-[138px] object-contain">
        </div>
        <div>
            <div>
                <x-h3 class="max-w-[483px] mt-[153px]">Meet Client Satisfaction
                    by using product
                </x-h3>
                <x-sub-heading class="max-w-[474px] mt-[28px]">The rise of mobile devices transforms the way we consume.
                    elevant channels such as Facebook.
                </x-sub-heading>
            </div>

            <div class="relative max-w-[600px]">
                <div class="mt-[43px] max-w-[569px] overflow-hidden">
                    <div class="flex transition-transform duration-500 ease-out -translate-x-[calc(var(--slideIndex)*100%)]"
                         :style="{ '--slideIndex': slideIndex }">
                        @foreach($comments as $comment)
                            <div class="grow-0 shrink-0 basis-full">
                                <div class="flex gap-[9px]">
                                    @for($i = 0; $i < $comment['mark']; $i++)
                                        <x-icon name="star" view-box="0 0 22 21"
                                                class="w-[22px] h-[21px] text-[#ffcc00]"/>
                                    @endfor
                                    @for($i = 0; $i < $maxMark - $comment['mark']; $i++)
                                        <x-icon name="star" view-box="0 0 22 21"
                                                class="w-[22px] h-[21px] text-gray-700"/>
                                    @endfor
                                </div>
                                <div class="text-xl text-[#242f51] mt-[29px] font-semibold">
                                    {{ $comment['title'] }}
                                </div>
                                <div lang="en" class="max-w-[569px] hyphens-auto text-base mt-[32px] text-[#616368]">
                                    {{ $comment['text'] }}
                                </div>
                                <div class="flex gap-[30px] items-center mt-[60px] ">
                                    <div class="max-w-[91px] max-h-[91px]">
                                        <img src="{{ Vite::asset($comment['author']['image']) }}" alt="Client picture">
                                    </div>
                                    <div class="flex flex-col gap-[15px] text-lg">
                                        <div class="font-semibold text-[#242f51]">{{ $comment['author']['name'] }}</div>
                                        <div class="text-[#616368]">{{ $comment['author']['description'] }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="absolute bottom-0 right-0 z-10 bg-white rounded-[25px]">
                    <div class="flex gap-[10px] max-h-[50px] items-center">
                        <x-arrow-button ::class="slideIndex === 0 ? '{{ $notActiveBtn }}' : '{{ $activeBtn }}' "
                                        class="rotate-180" @click="slideIndex = Math.max(slideIndex - 1, 0)"/>
                        <div class="h-[25px] w-[1px] bg-[#e7e7e7]"></div>
                        <x-arrow-button
                                ::class="slideIndex + 1 === totalComments ? '{{ $notActiveBtn }}' : '{{ $activeBtn }}' "
                                @click="slideIndex = Math.min(slideIndex + 1, totalComments - 1)"/>
                    </div>
                </div>
            </div>
        </div>


    </x-container>
</section>

