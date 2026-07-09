@props(['value', 'for' => null])

<label
    {{ $for ? "for={$for}" : '' }}
    {{ $attributes->merge(['class' => 'block text-sm font-medium mb-1.5']) }}
    style="color: #1A0A0B;"
>
    {{ $value ?? $slot }}
</label>
