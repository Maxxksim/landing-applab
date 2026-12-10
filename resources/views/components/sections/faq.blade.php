@php
    $questions = [
        [
            'question' => 'How to contact with riders emergency?',
            'answer' => 'Leverage agile frameworks to provide a robust synopsis for high level overviews.
            Iterative approaches to corporate strategy foster collaborative thinking to further the overall value proposition.
            Organically grow the holistic world view of disruptive innovation via workplace diversity and empowerment.',
        ],
        [
            'question' => 'App installation failed, how to update system information?',
            'answer' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam sit amet cursus mi. Cras dignissim consectetur lorem vitae vestibulum. In non dui magna. Sed congue nunc nec euismod dapibus. Sed aliquam tortor sed justo sodales elementum. Vivamus id lectus magna.',
        ],
        [
            'question' => 'Website response taking time, how to improve?',
            'answer' => 'Pellentesque ac auctor lectus. Suspendisse sit amet eleifend dolor. Nulla facilisi. Proin dui magna, dictum ac turpis in, consectetur varius magna. Cras condimentum ac turpis eget elementum. Maecenas ac vestibulum augue. Praesent dignissim vitae neque ut finibus.',
        ],
        [
            'question' => 'New update fixed all bug and issues',
            'answer' => 'Praesent auctor semper nisl, sed iaculis nisl iaculis faucibus. Quisque aliquet tellus eget neque lacinia varius. Fusce velit sapien, euismod aliquam mauris non, finibus interdum lectus. Etiam non tortor ante. Suspendisse facilisis felis lectus, nec sollicitudin risus vehicula porttitor.',
        ],
        [
            'question' => 'How to contact with riders emergency?',
            'answer' => 'Leverage agile frameworks to provide a robust synopsis for high level overviews.
            Iterative approaches to corporate strategy foster collaborative thinking to further the overall value proposition.
            Organically grow the holistic world view of disruptive innovation via workplace diversity and empowerment.',
        ],
    ];
@endphp

<section>
    <x-container class="flex flex-col items-center text-center">
        <x-heading id="faq" size="title-lg" class="mt-[47px] md:mt-[95px] lg:mt-[190px]">
            Frequently asked questions
        </x-heading>
        <x-sub-heading class="max-w-[635px] mt-[30px]">The rise of mobile devices transforms the way we consume
            information entirely
            and the world's most relevant channels such as Facebook.
        </x-sub-heading>
        <div x-data="{ activeCard: 0 }"
             class="flex flex-col gap-[10px] max-w-[945px] mt-[30px] w-full lg:mt-[60px] lg:px-[58px] xlm:px-0">
            @foreach($questions as $cardIndex => $question)
                <x-faq-card :question="$question" :card-index="$cardIndex"/>
            @endforeach
        </div>
    </x-container>
    <x-section-line class="mt-[25px] md:mt-[50px] lg:mt-[112px]"/>
</section>