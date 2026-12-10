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

    $activeBtn = 'bg-surface-muted text-accent cursor-pointer hover:scale-110 focus-visible:scale-110 hover:shadow-glow focus-visible:shadow-glow';
    $notActiveBtn = 'pointer-events-none text-disabled';
    $maxMark = 5;
    $clientPicture = 'aspect-square object-contain absolute';
@endphp

<section>
    <x-container max-w="max-w-[1600px]" x-data="{ slideIndex: 0, totalComments: {{ count($comments) }} }"
                 class="flex flex-col items-center lg:items-start lg:flex-row">
        <div class="flex mt-[30px] w-full max-w-[823px] aspect-[823/520] relative lg:mt-[200px] lg:-mr-[20px] xlm:mt-[231px] ">
            <div class="w-full max-w-[823px] self-end">
                <img src="{{ Vite::asset('resources/images/testimonial/world-map.png') }}"
                     alt="Map of the world"
                     class="w-full max-w-[823px] aspect-[823/502] object-contain" loading="lazy">
            </div>
            <img src="{{ Vite::asset('resources/images/testimonial/client1.png') }}" alt="Client"
                 class="w-[7.29%] {{ $clientPicture }} left-[4.98%] top-[20.38%]" loading="lazy">

            <img src="{{ Vite::asset('resources/images/testimonial/client2.png') }}" alt="Client"
                 class="w-[8.63%]  {{ $clientPicture }} left-[31.71%] top-0" loading="lazy">

            <img src="{{ Vite::asset('resources/images/testimonial/client3.png') }}" alt="Client"
                 class="w-[7.05%]  {{ $clientPicture }} left-[74.24%] top-[8.85%]" loading="lazy">

            <img src="{{ Vite::asset('resources/images/testimonial/client4.png') }}" alt="Client"
                 class="w-[12.39%]  {{ $clientPicture }} left-[7.9%] top-[46.35%]" loading="lazy">

            <img src="{{ Vite::asset('resources/images/testimonial/client5.png') }}" alt="Client"
                 class="w-[12.64%]  {{ $clientPicture }} left-[34.629%] top-[36.54%]" loading="lazy">

            <img src="{{ Vite::asset('resources/images/testimonial/client6.png') }}" alt="Client"
                 class="w-[10.09%]  {{ $clientPicture }} left-[58.57%] top-[52.88%]" loading="lazy">

            <img src="{{ Vite::asset('resources/images/testimonial/client7.png') }}" alt="Client"
                 class="w-[15.92%]  {{ $clientPicture }} left-[28.43%] bottom-0">
        </div>
        <div class="relative w-full min-w-0 max-w-[569px] mt-[30px] flex flex-col items-center text-center lg:mt-[75px]
         lg:items-start lg:text-left lg:mr-[50px] xlm:mr-[100px] xlm:mt-[145px]">
            <x-heading id="testimonial" size="title-lg" class="max-w-[483px]">Meet Client Satisfaction
                by using product
            </x-heading>
            <x-sub-heading class="max-w-[490px] mt-[14px] xlm:mt-[24px]">The rise of mobile devices transforms the way
                we consume.
                elevant channels such as Facebook.
            </x-sub-heading>


            <div class="w-full mt-[21px] max-w-[569px] overflow-hidden xlm:mt-[38px] ">
                <div class="flex transition-transform duration-500 ease-out -translate-x-[calc(var(--slideIndex)*100%)]"
                     :style="{ '--slideIndex': slideIndex }">
                    @foreach($comments as $comment)
                        <div class="grow-0 shrink-0 basis-full flex flex-col items-center lg:items-stretch">
                            <div class="flex gap-[9px]" role="img" aria-label="Rated {{ $comment['mark'] }} out of {{ $maxMark }}">
                                @for($i = 0; $i < $comment['mark']; $i++)
                                    <x-icon name="star" view-box="0 0 22 21"
                                            class="w-[22px] h-[21px] text-star"/>
                                @endfor
                                @for($i = 0; $i < $maxMark - $comment['mark']; $i++)
                                    <x-icon name="star" view-box="0 0 22 21"
                                            class="w-[22px] h-[21px] text-gray-700"/>
                                @endfor
                            </div>
                            <x-heading level="3" size="card" class="mt-[15px] xlm:mt-[25px]">
                                {{ $comment['title'] }}
                            </x-heading>
                            <x-sub-heading
                                    class="max-w-[569px] hyphens-auto mb-[30px] mt-[16px] xlm:mt-[25px] xlm:mb-[65px]">
                                {{ $comment['text'] }}
                            </x-sub-heading>
                            <div class="flex gap-[30px] items-center  md:self-start mt-auto">
                                <div class="max-w-[91px] max-h-[91px]">
                                    <img src="{{ Vite::asset($comment['author']['image']) }}" alt="Commenter" loading="lazy">
                                </div>
                                <div class="flex flex-col text-lg gap-[7px] xlm:gap-[3px]">
                                    <div class="font-semibold text-primary text-base lg:text-lg">{{ $comment['author']['name'] }}</div>
                                    <div class="text-body text-base lg:text-lg">{{ $comment['author']['description'] }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="bottom-[10px] -right-[20px] z-10 bg-white rounded-[25px] mt-[30px] self-center md:mt-0 md:absolute">
                <div class="flex gap-[10px] max-h-[50px] items-center">
                    <x-arrow-button aria-label="Previous testimonial" ::disabled="slideIndex === 0"
                                    ::class="slideIndex === 0 ? '{{ $notActiveBtn }}' : '{{ $activeBtn }}'"
                                    class="rotate-180" @click="slideIndex = Math.max(slideIndex - 1, 0)"/>
                    <div class="h-[25px] w-[1px] bg-divider"></div>
                    <x-arrow-button aria-label="Next testimonial" ::disabled="slideIndex + 1 === totalComments"
                                    ::class="slideIndex + 1 === totalComments ? '{{ $notActiveBtn }}' : '{{ $activeBtn }}'"
                                    @click="slideIndex = Math.min(slideIndex + 1, totalComments - 1)"/>
                </div>
            </div>
        </div>


    </x-container>
</section>

