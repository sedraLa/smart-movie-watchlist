{{-- Smart Movie Watchlist Logo Component --}}
<a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 group" aria-label="Smart Movie Watchlist">
    {{-- Film reel icon --}}
    <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-all duration-200 group-hover:scale-105" style="background-color: #5A0001;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"/>
            <circle cx="12" cy="12" r="3"/>
            <circle cx="12" cy="5" r="1" fill="white" stroke="none"/>
            <circle cx="12" cy="19" r="1" fill="white" stroke="none"/>
            <circle cx="5" cy="12" r="1" fill="white" stroke="none"/>
            <circle cx="19" cy="12" r="1" fill="white" stroke="none"/>
        </svg>
    </div>
    <span class="font-bold text-base tracking-tight leading-none" style="color: #1A0A0B;">
        Smart<span style="color: #5A0001;">Movie</span>
    </span>
</a>
