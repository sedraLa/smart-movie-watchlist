<x-guest-layout>
<x-slot name="title">Create account</x-slot>

<div class="auth-page">

  {{-- ── LEFT PANEL ─────────────────────────────── --}}
  <div class="auth-panel-left">
    <div class="auth-panel-left-bg"></div>

    {{-- Poster collage --}}
    <div class="absolute inset-0 opacity-20 pointer-events-none" aria-hidden="true">
      <div class="grid grid-cols-3 h-full gap-0.5">
        @foreach([
          'https://image.tmdb.org/t/p/w500/sF1U4EUQS8YHUYjNl3pMGNIQyr0.jpg',
          'https://image.tmdb.org/t/p/w500/d5iIlFn5s0ImszYzBPb8JPIfbXD.jpg',
          'https://image.tmdb.org/t/p/w500/rCzpDGLbOoPwLjy3OAm5NUPOTrC.jpg',
          'https://image.tmdb.org/t/p/w500/7IiTTgloJzvGI1TAYymCfbfl3vT.jpg',
          'https://image.tmdb.org/t/p/w500/8Gxv8gSFCU0XGDykEGv7zR1n2ua.jpg',
          'https://image.tmdb.org/t/p/w500/39wmItIWsg5sZMyRUHLkWBcuVCM.jpg',
        ] as $poster)
        <div class="overflow-hidden"><img src="{{ $poster }}" alt="" class="w-full h-full object-cover" style="filter:saturate(0.4);"></div>
        @endforeach
      </div>
    </div>

    <div class="absolute inset-0 pointer-events-none" style="background:linear-gradient(135deg,rgba(10,6,8,0.88) 0%,rgba(10,6,8,0.65) 100%);"></div>

    <div class="relative z-10 flex flex-col justify-between h-full p-12">
      <a href="{{ route('home') }}" class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:#8B0000;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"/></svg>
        </div>
        <span class="font-serif text-base" style="color:#F0E6E7;">Smart<span style="color:#8B0000;">Movie</span></span>
      </a>

      <div>
        <p class="text-xs uppercase tracking-widest mb-4" style="color:#5C4547;">Join today</p>
        <h2 class="font-serif text-4xl leading-snug mb-6" style="color:#F0E6E7;">
          Your personal<br>cinema, curated<br>to your taste.
        </h2>
        <div class="flex flex-col gap-3">
          @foreach([
            ['500K+ films to discover'],
            ['Mood-aware recommendations'],
            ['Personal watchlist'],
            ['No ads. Free forever.'],
          ] as [$pt])
          <div class="flex items-center gap-3">
            <div class="w-5 h-5 rounded-full flex items-center justify-center shrink-0" style="background:rgba(139,0,0,0.3); border:1px solid rgba(139,0,0,0.4);">
              <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="#8B0000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <span class="text-sm" style="color:#9A8082;">{{ $pt }}</span>
          </div>
          @endforeach
        </div>
      </div>

      <p class="text-xs" style="color:#2E1F21;">Movie data by <span style="color:#5C4547;">TMDB</span></p>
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
        <h1 class="font-serif text-3xl mb-2" style="color:#F0E6E7;">Create your account.</h1>
        <p class="text-sm" style="color:#5C4547;">
          Already have one?
          <a href="{{ route('login') }}" class="transition-colors hover:underline" style="color:#8B0000;">Sign in</a>
        </p>
      </div>

      <form method="POST" action="{{ route('register') }}" class="space-y-5" novalidate>
        @csrf

        <div>
          <label for="name" class="auth-label">Full name</label>
          <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Jane Smith" class="auth-input {{ $errors->has('name') ? 'has-error' : '' }}">
          @error('name')
            <p class="mt-1.5 text-xs" style="color:#ef4444;">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="email" class="auth-label">Email address</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="jane@example.com" class="auth-input {{ $errors->has('email') ? 'has-error' : '' }}">
          @error('email')
            <p class="mt-1.5 text-xs" style="color:#ef4444;">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="password" class="auth-label">Password</label>
          <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Min. 8 characters" class="auth-input {{ $errors->has('password') ? 'has-error' : '' }}">
          @error('password')
            <p class="mt-1.5 text-xs" style="color:#ef4444;">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="password_confirmation" class="auth-label">Confirm password</label>
          <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repeat password" class="auth-input {{ $errors->has('password_confirmation') ? 'has-error' : '' }}">
          @error('password_confirmation')
            <p class="mt-1.5 text-xs" style="color:#ef4444;">{{ $message }}</p>
          @enderror
        </div>

        <button
          type="submit"
          class="btn-cta w-full justify-center mt-2"
          style="padding:13px;"
        >
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          Create account
        </button>

        <p class="text-xs text-center pt-1" style="color:#3A2325;">
          By creating an account you agree to our
          <span style="color:#5C4547;">Terms</span> &
          <span style="color:#5C4547;">Privacy Policy</span>.
        </p>
      </form>

    </div>
  </div>

</div>
</x-guest-layout>
