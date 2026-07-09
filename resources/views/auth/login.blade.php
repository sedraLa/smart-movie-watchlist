<x-guest-layout>
<x-slot name="title">Sign in</x-slot>

<div class="auth-page">

  {{-- ── LEFT PANEL ─────────────────────────────── --}}
  <div class="auth-panel-left">
    <div class="auth-panel-left-bg"></div>

    {{-- Poster collage --}}
    <div class="absolute inset-0 opacity-20 pointer-events-none" aria-hidden="true">
      <div class="grid grid-cols-3 h-full gap-0.5">
        @foreach([
          'https://image.tmdb.org/t/p/w500/lyQBXzOQSuE59IsHyhrp0qIiPAz.jpg',
          'https://image.tmdb.org/t/p/w500/qJ2tW6WMUDux911r6m7haRef0WH.jpg',
          'https://image.tmdb.org/t/p/w500/3bhkrj58Vtu7enYsLeBHka3hlhm.jpg',
          'https://image.tmdb.org/t/p/w500/oYuLEt3zVCKq57qu2F8dT7NIa6f.jpg',
          'https://image.tmdb.org/t/p/w500/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg',
          'https://image.tmdb.org/t/p/w500/d5NXSklpcvkD3hp4v38R8HwaMGn.jpg',
        ] as $poster)
        <div class="overflow-hidden"><img src="{{ $poster }}" alt="" class="w-full h-full object-cover" style="filter:saturate(0.4);"></div>
        @endforeach
      </div>
    </div>

    {{-- Gradient over posters --}}
    <div class="absolute inset-0 pointer-events-none" style="background:linear-gradient(135deg,rgba(10,6,8,0.85) 0%,rgba(10,6,8,0.6) 100%);"></div>

    {{-- Content --}}
    <div class="relative z-10 flex flex-col justify-between h-full p-12">
      <a href="{{ route('home') }}" class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:#8B0000;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"/></svg>
        </div>
        <span class="font-serif text-base" style="color:#F0E6E7;">Smart<span style="color:#8B0000;">Movie</span></span>
      </a>

      <div>
        <blockquote class="font-serif text-4xl leading-snug mb-6" style="color:#F0E6E7;">
          "The cinema is not a slice of life,<br>but a piece of cake."
        </blockquote>
        <cite class="text-sm not-italic" style="color:#5C4547;">— Alfred Hitchcock</cite>

        <div class="mt-10 flex flex-col gap-3">
          @foreach(['Track 500K+ films','Mood-aware picks','No ads, no noise'] as $pt)
          <div class="flex items-center gap-3">
            <div class="w-5 h-5 rounded-full flex items-center justify-center shrink-0" style="background:rgba(139,0,0,0.3); border:1px solid rgba(139,0,0,0.4);">
              <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="#8B0000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <span class="text-sm" style="color:#9A8082;">{{ $pt }}</span>
          </div>
          @endforeach
        </div>
      </div>

      <p class="text-xs" style="color:#2E1F21;">Free forever · No credit card needed</p>
    </div>
  </div>

  {{-- ── RIGHT PANEL ─────────────────────────────── --}}
  <div class="auth-panel-right">
    <div class="w-full max-w-sm mx-auto">

      {{-- Mobile logo --}}
      <div class="lg:hidden mb-10">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
          <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:#8B0000;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"/></svg>
          </div>
          <span class="font-serif text-sm" style="color:#F0E6E7;">Smart<span style="color:#8B0000;">Movie</span></span>
        </a>
      </div>

      <div class="mb-9">
        <h1 class="font-serif text-3xl mb-2" style="color:#F0E6E7;">Welcome back.</h1>
        <p class="text-sm" style="color:#5C4547;">
          No account?
          <a href="{{ route('register') }}" class="transition-colors hover:underline" style="color:#8B0000;">Create one free</a>
        </p>
      </div>

      <x-auth-session-status class="mb-6" :status="session('status')" />

      <form method="POST" action="{{ route('login') }}" class="space-y-5" novalidate>
        @csrf

        <div>
          <label for="email" class="auth-label">Email</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="you@example.com" class="auth-input {{ $errors->has('email') ? 'has-error' : '' }}">
          @error('email')
            <p class="mt-1.5 text-xs" style="color:#ef4444;">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <div class="flex items-center justify-between mb-2">
            <label for="password" class="auth-label" style="margin-bottom:0;">Password</label>
            @if(Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="text-xs transition-colors hover:underline" style="color:#8B0000;">Forgot?</a>
            @endif
          </div>
          <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Your password" class="auth-input {{ $errors->has('password') ? 'has-error' : '' }}">
          @error('password')
            <p class="mt-1.5 text-xs" style="color:#ef4444;">{{ $message }}</p>
          @enderror
        </div>

        <div class="flex items-center gap-2.5">
          <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded" style="accent-color:#8B0000;">
          <label for="remember_me" class="text-xs cursor-pointer" style="color:#5C4547;">Keep me signed in</label>
        </div>

        <button
          type="submit"
          class="btn-cta w-full justify-center mt-2"
          style="padding:13px;"
        >
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
          Sign in
        </button>
      </form>

    </div>
  </div>

</div>
</x-guest-layout>
