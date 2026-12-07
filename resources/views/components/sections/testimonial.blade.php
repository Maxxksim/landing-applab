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
            'mark' => 4,
            'title' => 'Simple & Powerful',
            'text' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.
             Proin finibus quam non ex rhoncus aliquam. Nam eu sem tristique, auctor ipsum venenatis, varius urna.
             Nunc viverra est at metus vulputate maximus nec at turpis. Cras lobortis mi sit amet arcu auctor fringilla. Donec porttitor fermentum ultrices.
             Phasellus condimentum justo tortor.',
            'author' => [
                'image' => 'resources/images/testimonial/client6.png',
                'name' => 'Kellan Wilkerson',
                'description' => 'Developer of Pixler Lab',
            ],
        ],
                [
            'mark' => 4,
            'title' => 'Beautiful & Practical',
            'text' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent vulputate dui id purus placerat, vitae sodales turpis porttitor.
             Nullam condimentum nibh sit amet nibh fermentum, vitae facilisis arcu maximus. Donec eget imperdiet augue.
             Etiam porta dictum odio a cursus. Suspendisse a sem ac diam maximus porta sed et tortor. Ut.',
            'author' => [
                'image' => 'resources/images/testimonial/client3.png',
                'name' => 'Brielle Travis',
                'description' => 'PM of Pixler Lab',
            ],
        ],
    ];

    $activeBtn = 'bg-[#eff3f8] text-[#2500f9] cursor-pointer hover:scale-110 focus-visible:scale-110 hover:shadow-[0_0_15px_rgba(0,0,0,0.15)] focus-visible:shadow-[0_0_15px_rgba(0,0,0,0.15)]';
    $notActiveBtn = 'pointer-events-none text-[#dee1e6]';
    $maxMark = 5;
    $clientPicture = 'object-contain absolute';
@endphp

<section>
    <x-container max-w="max-w-[1600px]" x-data="{ slideIndex: 0, totalComments: {{ count($comments) }} }"
                 class="flex flex-col items-center lg:items-start lg:flex-row">
        <div class="flex mt-[30px] w-full max-w-[823px] aspect-[823/520] relative lg:mt-[200px] lg:-mr-[20px] xlm:mt-[290px] ">
            <div class="w-full max-w-[823px] self-end">
                <img src="{{ Vite::asset('resources/images/testimonial/world-map.png') }}"
                     alt="World map"
                     class="w-full max-w-[823px] aspect-[823/502] object-contain">
            </div>
            <img src="{{ Vite::asset('resources/images/testimonial/client1.png') }}" alt="Client"
                 class="w-[7.29%] aspect-square {{ $clientPicture }} left-[4.98%] top-[20.38%]">
            <img src="{{ Vite::asset('resources/images/testimonial/client2.png') }}" alt="Client"
                 class="w-[8.63%] aspect-square {{ $clientPicture }} left-[31.71%] top-0">
            <img src="{{ Vite::asset('resources/images/testimonial/client3.png') }}" alt="Client"
                 class="w-[7.05%] aspect-square {{ $clientPicture }} left-[74.24%] top-[8.85%]">
            <img src="{{ Vite::asset('resources/images/testimonial/client4.png') }}" alt="Client"
                 class="w-[12.39%] aspect-square {{ $clientPicture }} left-[7.9%] top-[46.35%]">
            <img src="{{ Vite::asset('resources/images/testimonial/client5.png') }}" alt="Client"
                 class="w-[12.64%] aspect-square {{ $clientPicture }} left-[30.13%] top-[36.54%]">
            <img src="{{ Vite::asset('resources/images/testimonial/client6.png') }}" alt="Client"
                 class="w-[10.09%] aspect-square {{ $clientPicture }} left-[58.57%] top-[52.88%]">
            <img src="{{ Vite::asset('resources/images/testimonial/client7.png') }}" alt="Client"
                 class="w-[15.92%] aspect-square {{ $clientPicture }} left-[28.43%] bottom-0">
        </div>
        <div class="min-w-0 w-full mt-[30px] xlm:mr-[100px] lxm:mt-[153px] flex flex-col items-center text-center lg:mt-[76px] lg:items-start lg:text-left lg:mr-[50px]">
            <x-h4 class="max-w-[483px]">Meet Client Satisfaction
                by using product
            </x-h4>
            <x-sub-heading class="max-w-[474px] mt-[14px] xlm:mt-[28px]">The rise of mobile devices transforms the way
                we consume.
                elevant channels such as Facebook.
            </x-sub-heading>


            <div class="relative w-full max-w-[600px] flex flex-col items-center">
                <div class="w-full mt-[21px] max-w-[569px] overflow-hidden lxm:mt-[43px]">
                    <div class="flex transition-transform duration-500 ease-out -translate-x-[calc(var(--slideIndex)*100%)]"
                         :style="{ '--slideIndex': slideIndex }">
                        @foreach($comments as $comment)
                            <div class="grow-0 shrink-0 basis-full flex flex-col items-center">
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
                                <div class="text-xl text-[#242f51] font-semibold mt-[15px] xlm:mt-[29px] ">
                                    {{ $comment['title'] }}
                                </div>
                                <div lang="en"
                                     class="max-w-[569px] hyphens-auto text-base text-[#616368] mt-[16px] xlm:mt-[32px]">
                                    {{ $comment['text'] }}
                                </div>
                                <div class="flex gap-[30px] items-center mt-[30px] md:self-start xlm:mt-[60px] ">
                                    <div class="max-w-[91px] max-h-[91px]">
                                        <img src="{{ Vite::asset($comment['author']['image']) }}" alt="Client picture">
                                    </div>
                                    <div class="flex flex-col text-lg gap-[7px] lxm:gap-[15px]">
                                        <div class="font-semibold text-[#242f51]">{{ $comment['author']['name'] }}</div>
                                        <div class="text-[#616368]">{{ $comment['author']['description'] }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="bottom-0 right-0 z-10 bg-white rounded-[25px] mt-[30px] md:mt-0 md:absolute">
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

