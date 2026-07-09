<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="max-w-lg">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold mb-6" style="background-color: rgba(90,0,1,0.08); color: #5A0001;">
                <svg width="8" height="8" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="12" r="10"/></svg>
                Phase 2 — Coming soon
            </div>

            <h1 class="font-display text-3xl font-bold tracking-tight mb-3" style="color: #1A0A0B; font-family: 'Playfair Display', Georgia, serif;">
                Welcome back, {{ Auth::user()->name }}
            </h1>
            <p class="text-base leading-relaxed mb-8" style="color: #6B4B4E;">
                Your dashboard is being built. In the next phase you'll be able to browse movies, manage your watchlist, and get personalised recommendations.
            </p>

            <div class="grid sm:grid-cols-2 gap-4">
                @foreach([
                    ['Watchlist', 'Your personal film queue', '<path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>'],
                    ['Recommendations', 'Picks based on your taste', '<path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>'],
                ] as [$label, $desc, $icon])
                <div class="rounded-xl p-5 border" style="background-color: #FFFFFF; border-color: #E8D5D8; opacity: 0.7;">
                    <div class="w-9 h-9 rounded-lg flex items-center justify-center mb-3" style="background-color: rgba(90,0,1,0.06);">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#8B4A4D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            {!! $icon !!}
                        </svg>
                    </div>
                    <p class="text-sm font-semibold mb-0.5" style="color: #3D1A1C;">{{ $label }}</p>
                    <p class="text-xs" style="color: #9E7478;">{{ $desc }}</p>
                </div>
                @endforeach
            </div>

            <div class="mt-8">
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-sm font-medium transition-colors duration-200 hover:underline" style="color: #5A0001;">
                        Sign out
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
