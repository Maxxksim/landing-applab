@props(['name', 'iconSize' => 'w-10 h-10'])

<svg  {{ $attributes->merge(['class' => $iconSize]) }}>
    <use href="#{{ $name }}"></use>
</svg>

