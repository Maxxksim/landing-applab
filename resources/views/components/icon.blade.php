@props(['name', 'iconSize' => 'w-10 h-10', 'viewBox' => '0 0 10 10'])

<svg viewBox="{{ $viewBox }}" {{ $attributes->merge(['class' => $iconSize]) }}>
    <use href="#{{ $name }}"></use>
</svg>

