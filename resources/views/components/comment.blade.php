@props(['comment' => [], 'maxMark' => 5])

<div class="grow-0 shrink-0 basis-full flex flex-col items-center lg:items-stretch">
    <div class="flex gap-[9px]" role="img" aria-label="Rated {{ $comment['mark'] ?? $maxMark }} out of {{ $maxMark }}">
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
        {{ $comment['title'] ?? 'title' }}
    </x-heading>
    <x-sub-heading
            class="max-w-[569px] hyphens-auto mb-[30px] mt-[16px] xlm:mt-[25px] xlm:mb-[65px]">
        {{ $comment['text'] ?? 'text' }}
    </x-sub-heading>
    <div class="flex gap-[30px] items-center  md:self-start mt-auto">
        <div class="max-w-[91px] max-h-[91px]">
            <img src="{{ Vite::asset($comment['author']['image']) }}" alt="{{ $comment['author']['name'] ?? 'Full Name of author' }}" loading="lazy">
        </div>
        <div class="flex flex-col text-lg gap-[7px] xlm:gap-[3px]">
            <div class="font-semibold text-primary text-base lg:text-lg">{{ $comment['author']['name'] ?? 'Full Name of author' }}</div>
            <div class="text-body text-base lg:text-lg">{{ $comment['author']['description'] ?? 'description' }}</div>
        </div>
    </div>
</div>