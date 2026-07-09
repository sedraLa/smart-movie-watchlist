@props(['type' => 'button', 'href' => null])

@if($href)
<a
    href="{{ $href }}"
    {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 px-6 py-2.5 text-sm font-semibold rounded-md transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2']) }}
    style="color: #5A0001; border: 1.5px solid #D4B8BB; letter-spacing: 0.01em;"
    onmouseover="this.style.borderColor='#5A0001'; this.style.backgroundColor='rgba(90,0,1,0.04)';"
    onmouseout="this.style.borderColor='#D4B8BB'; this.style.backgroundColor='transparent';"
>
    {{ $slot }}
</a>
@else
<button
    type="{{ $type }}"
    {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 px-6 py-2.5 text-sm font-semibold rounded-md transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:opacity-50']) }}
    style="color: #5A0001; border: 1.5px solid #D4B8BB; background: transparent; letter-spacing: 0.01em;"
    onmouseover="this.style.borderColor='#5A0001'; this.style.backgroundColor='rgba(90,0,1,0.04)';"
    onmouseout="this.style.borderColor='#D4B8BB'; this.style.backgroundColor='transparent';"
>
    {{ $slot }}
</button>
@endif
