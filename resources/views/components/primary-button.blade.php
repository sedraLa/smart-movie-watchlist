@props(['type' => 'submit', 'size' => 'md'])

@php
    $sizeClasses = match($size) {
        'sm'  => 'px-4 py-2 text-xs',
        'lg'  => 'px-8 py-3 text-base',
        default => 'px-6 py-2.5 text-sm',
    };
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->merge(['class' => "inline-flex items-center justify-center gap-2 {$sizeClasses} font-semibold text-white rounded-md transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"]) }}
    style="background-color: #5A0001; letter-spacing: 0.01em;"
    onmouseover="this.style.backgroundColor='#7A0002'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(90,0,1,0.25)';"
    onmouseout="this.style.backgroundColor='#5A0001'; this.style.transform='translateY(0)'; this.style.boxShadow='none';"
    onmousedown="this.style.transform='translateY(0)';"
>
    {{ $slot }}
</button>
