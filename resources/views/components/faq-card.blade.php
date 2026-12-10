@props(['question', 'cardIndex'])

<div {{ $attributes->merge(['class' => 'text-left flex flex-col bg-surface w-full']) }}>
    <div class="mr-[38px] ml-[46px]">
        <div class="flex items-center min-h-[124px] md:min-h-[62px]">
            <x-heading level="3" size="card" class="font-medium" ::class="activeCard === {{ $cardIndex }} ? 'mt-[51px]' : 'mt-0'">{{ $question['question'] }}</x-heading>
            <button type="button"
                    @click="activeCard = {{ $cardIndex }}"
                    :aria-expanded="activeCard === {{ $cardIndex }}"
                    aria-label="Show answer"
                    class="flex items-center justify-center w-[44px] h-[44px] ml-auto pl-[20px] shrink-0 cursor-pointer
                    hover:scale-[1.2] focus-visible:scale-[1.2] text-primary hover:text-brand focus-visible:text-brand"
                    :class="activeCard === {{ $cardIndex }} ? 'hidden' : 'flex'">
                <x-icon name="plus" icon-size="w-[21px] h-[21px]"/>
            </button>
        </div>

        <div class="grid transition-[grid-template-rows] duration-300 ease-out"
             :class="activeCard === {{ $cardIndex }} ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]'">
            <div class="overflow-hidden">
                <x-sub-heading class="mt-[30px] mb-[78px] max-w-[849px]">{{ $question['answer'] }}</x-sub-heading>
            </div>
        </div>
    </div>
</div>

