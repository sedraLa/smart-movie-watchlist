@props(['disabled' => false, 'hasError' => false])

<input
    {{ $disabled ? 'disabled' : '' }}
    {!! $attributes->merge([
        'class' => 'block w-full px-4 py-2.5 text-sm rounded-md border transition-all duration-200 focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed ' . ($hasError ? 'border-red-400 focus:border-red-500' : 'border-[#E8D5D8] focus:border-[#5A0001]')
    ]) !!}
    style="{{ $hasError ? 'box-shadow: 0 0 0 3px rgba(220,38,38,0.1);' : '' }} background-color: #FFFFFF; color: #1A0A0B;"
    onfocus="if(!this.classList.contains('error')) { this.style.boxShadow='0 0 0 3px rgba(90,0,1,0.1)'; this.style.borderColor='#5A0001'; }"
    onblur="if(!this.classList.contains('error')) { this.style.boxShadow='none'; this.style.borderColor='#E8D5D8'; }"
/>
