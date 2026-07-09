<x-app-layout>
<x-slot name="title">Discover Cinema You'll Actually Love</x-slot>

{{-- ══════════════════════════════════════════════════
     DATA — TMDB static showcase (real titles + TMDB poster paths)
══════════════════════════════════════════════════ --}}
@php
$trending = [
  ['The Shawshank Redemption', '1994','9.3','Drama',        'https://image.tmdb.org/t/p/w500/lyQBXzOQSuE59IsHyhrp0qIiPAz.jpg'],
  ['The Godfather',            '1972','9.2','Crime',        'https://image.tmdb.org/t/p/w500/3bhkrj58Vtu7enYsLeBHka3hlhm.jpg'],
  ['The Dark Knight',          '2008','9.0','Thriller',     'https://image.tmdb.org/t/p/w500/qJ2tW6WMUDux911r6m7haRef0WH.jpg'],
  ['Schindler\'s List',        '1993','9.0','History',      'https://image.tmdb.org/t/p/w500/sF1U4EUQS8YHUYjNl3pMGNIQyr0.jpg'],
  ['Pulp Fiction',             '1994','8.9','Crime',        'https://image.tmdb.org/t/p/w500/d5iIlFn5s0ImszYzBPb8JPIfbXD.jpg'],
  ['The Lord of the Rings',    '2003','9.0','Fantasy',      'https://image.tmdb.org/t/p/w500/rCzpDGLbOoPwLjy3OAm5NUPOTrC.jpg'],
  ['Inception',                '2010','8.8','Sci-Fi',       'https://image.tmdb.org/t/p/w500/oYuLEt3zVCKq57qu2F8dT7NIa6f.jpg'],
  ['Parasite',                 '2019','8.5','Thriller',     'https://image.tmdb.org/t/p/w500/7IiTTgloJzvGI1TAYymCfbfl3vT.jpg'],
  ['Interstellar',             '2014','8.7','Sci-Fi',       'https://image.tmdb.org/t/p/w500/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg'],
  ['Oppenheimer',              '2023','8.6','History',      'https://image.tmdb.org/t/p/w500/8Gxv8gSFCU0XGDykEGv7zR1n2ua.jpg'],
  ['Spirited Away',            '2001','8.6','Animation',    'https://image.tmdb.org/t/p/w500/39wmItIWsg5sZMyRUHLkWBcuVCM.jpg'],
  ['Goodfellas',               '1990','8.7','Crime',        'https://image.tmdb.org/t/p/w500/aKuFiU82s5ISJpGZp7YkIr3kCUd.jpg'],
];

$drama = [
  ['The Shawshank Redemption','1994','9.3','https://image.tmdb.org/t/p/w500/lyQBXzOQSuE59IsHyhrp0qIiPAz.jpg'],
  ['Schindler\'s List',       '1993','9.0','https://image.tmdb.org/t/p/w500/sF1U4EUQS8YHUYjNl3pMGNIQyr0.jpg'],
  ['Forrest Gump',            '1994','8.8','https://image.tmdb.org/t/p/w500/arw2vcBveWOVZr6pxd9XTd1TdQa.jpg'],
  ['The Green Mile',          '1999','8.6','https://image.tmdb.org/t/p/w500/velWPhVN34LCYMhH7rBSJqqMPME.jpg'],
  ['Goodfellas',              '1990','8.7','https://image.tmdb.org/t/p/w500/aKuFiU82s5ISJpGZp7YkIr3kCUd.jpg'],
  ['A Beautiful Mind',        '2001','8.2','https://image.tmdb.org/t/p/w500/zwzWCmH72OSC9NA0ipoqynOwgfw.jpg'],
];

$scifi = [
  ['Inception',       '2010','8.8','https://image.tmdb.org/t/p/w500/oYuLEt3zVCKq57qu2F8dT7NIa6f.jpg'],
  ['Interstellar',    '2014','8.7','https://image.tmdb.org/t/p/w500/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg'],
  ['2001: A Space Od.','1968','8.3','https://image.tmdb.org/t/p/w500/ve72VxNqsuTwkoNjKnymYMLKsDn.jpg'],
  ['The Matrix',      '1999','8.7','https://image.tmdb.org/t/p/w500/f89U3ADr1oiB1s9GkdPOEpXUk5H.jpg'],
  ['Blade Runner 2049','2017','8.0','https://image.tmdb.org/t/p/w500/gajva2L0rPYkEWjzgFlBXCAVBE5.jpg'],
  ['Dune',            '2021','7.9','https://image.tmdb.org/t/p/w500/d5NXSklpcvkD3hp4v38R8HwaMGn.jpg'],
];
@endphp

{{-- ══════════════════════════════════════════════════
     HERO
══════════════════════════════════════════════════ --}}
<section class="hero-section" aria-labelledby="hero-heading">

  {{-- Cinematic backdrop — mosaic of movie posters blurred --}}
  <div class="absolute inset-0 overflow-hidden" style="z-index:0;">
    <div class="grid grid-cols-4 sm:grid-cols-6 h-full opacity-40" aria-hidden="true">
      @foreach(array_slice($trending,0,12) as $m)
      <div class="overflow-hidden">
        <img src="{{ $m[4] }}" alt="" class="w-full h-full object-cover" loading="eager" style="filter: saturate(0.6);">
      </div>
      @endforeach
    </div>
  </div>

  {{-- Gradient overlay --}}
  <div class="hero-bg" aria-hidden="true"></div>

  {{-- Content --}}
  <div class="hero-content max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 pb-24 pt-36">
    <div class="max-w-3xl">

      {{-- Eyebrow --}}
      <div class="mb-6" style="opacity:0; animation: wordReveal 0.6s cubic-bezier(0.16,1,0.3,1) 0.2s forwards;">
        <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.15em] px-3 py-1.5 rounded-full" style="background: rgba(139,0,0,0.2); color: #F0E6E7; border: 1px solid rgba(139,0,0,0.3);">
          <span style="display:inline-block; width:6px; height:6px; border-radius:50%; background:#8B0000;"></span>
          Your cinematic universe
        </span>
      </div>

      {{-- Headline --}}
      <h1 id="hero-heading" class="font-serif mb-6 leading-none" style="font-size: clamp(2.8rem, 7vw, 6rem); color: #F0E6E7;">
        <span class="hero-word">Every</span>
        <span class="hero-word"> film </span>
        <span class="hero-word">you'll</span>
        <br>
        <span class="hero-word" style="color:#8B0000;">ever</span>
        <span class="hero-word"> want </span>
        <span class="hero-word">to</span>
        <span class="hero-word"> watch.</span>
      </h1>

      {{-- Sub --}}
      <p class="mb-10 text-base sm:text-lg leading-relaxed max-w-xl" style="color: #9A8082; opacity:0; animation: wordReveal 0.7s cubic-bezier(0.16,1,0.3,1) 1.1s forwards;">
        Track, discover, and get mood-aware recommendations for half a million films. Built for people who take cinema seriously.
      </p>

      {{-- CTAs --}}
      <div class="flex flex-wrap gap-4" style="opacity:0; animation: wordReveal 0.7s cubic-bezier(0.16,1,0.3,1) 1.3s forwards;">
        @guest
          <a href="{{ route('register') }}" class="btn-cta">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"/></svg>
            Start watching
          </a>
          <a href="#movies" class="btn-ghost-cta">
            Browse films
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
        @else
          <a href="{{ route('dashboard') }}" class="btn-cta">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            Go to dashboard
          </a>
        @endguest
      </div>

      {{-- Meta --}}
      <div class="flex items-center gap-6 mt-10" style="opacity:0; animation: wordReveal 0.7s cubic-bezier(0.16,1,0.3,1) 1.5s forwards;">
        <div>
          <p class="text-xl font-semibold" style="color:#F0E6E7;">500K+</p>
          <p class="text-xs" style="color:#5C4547;">Films in DB</p>
        </div>
        <div style="width:1px; height:32px; background:rgba(255,255,255,0.08);"></div>
        <div>
          <p class="text-xl font-semibold" style="color:#F0E6E7;">Free</p>
          <p class="text-xs" style="color:#5C4547;">Always</p>
        </div>
        <div style="width:1px; height:32px; background:rgba(255,255,255,0.08);"></div>
        <div>
          <p class="text-xl font-semibold" style="color:#F0E6E7;">TMDB</p>
          <p class="text-xs" style="color:#5C4547;">Powered</p>
        </div>
      </div>

    </div>
  </div>

  {{-- Scroll hint --}}
  <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 hero-content" aria-hidden="true" style="opacity:0; animation: wordReveal 0.6s ease 2s forwards;">
    <span class="text-xs uppercase tracking-widest" style="color:#5C4547;">Scroll</span>
    <div style="width:1px; height:32px; background:linear-gradient(to bottom, #5C4547, transparent);"></div>
  </div>

</section>

{{-- ══════════════════════════════════════════════════
     MARQUEE FILM STRIP
══════════════════════════════════════════════════ --}}
<div id="movies" class="overflow-hidden py-16" style="background:#060304; border-top: 1px solid rgba(255,255,255,0.04);" aria-label="Featured films">
  <div style="overflow:hidden; position:relative;">
    {{-- Fade edges --}}
    <div class="absolute left-0 top-0 bottom-0 w-24 z-10 pointer-events-none" style="background:linear-gradient(to right,#060304,transparent);"></div>
    <div class="absolute right-0 top-0 bottom-0 w-24 z-10 pointer-events-none" style="background:linear-gradient(to left,#060304,transparent);"></div>
    <div class="marquee-track" aria-hidden="true">
      @foreach(array_merge($trending,$trending) as $m)
      <div class="movie-card" style="width:160px; height:240px;">
        <img src="{{ $m[4] }}" alt="{{ $m[0] }}" loading="lazy">
        <div class="movie-card-overlay">
          <p class="text-xs font-semibold leading-tight" style="color:#F0E6E7;">{{ $m[0] }}</p>
          <div class="flex items-center gap-1 mt-1">
            <svg width="9" height="9" viewBox="0 0 24 24" fill="#F59E0B" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            <span class="text-xs" style="color:#9A8082;">{{ $m[2] }}</span>
            <span class="text-xs ml-1" style="color:#5C4547;">{{ $m[3] }}</span>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>

{{-- ══════════════════════════════════════════════════
     MOVIES — TRENDING ROW
══════════════════════════════════════════════════ --}}
<section class="py-20" style="background: #0A0608;" aria-labelledby="trending-heading">
  <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">

    <div class="flex items-end justify-between mb-8 reveal">
      <div>
        <span class="section-rule"></span>
        <h2 id="trending-heading" class="font-serif text-2xl sm:text-3xl" style="color:#F0E6E7;">Trending right now</h2>
        <p class="text-sm mt-2" style="color:#5C4547;">The most-watched films this week</p>
      </div>
      <span class="text-xs uppercase tracking-widest hidden sm:block" style="color:#5C4547;">TMDB data</span>
    </div>

    <div class="movie-row">
      @foreach($trending as $i => $m)
      <div class="movie-card reveal reveal-delay-{{ min($i+1,5) }}" style="width: 180px; height: 270px; flex-shrink:0;">
        <img src="{{ $m[4] }}" alt="{{ $m[0] }}" loading="lazy" style="width:100%; height:100%; object-fit:cover;">
        <div class="movie-card-overlay">
          <div class="flex items-center gap-1 mb-1">
            <svg width="10" height="10" viewBox="0 0 24 24" fill="#F59E0B" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            <span class="text-xs font-semibold" style="color:#F59E0B;">{{ $m[2] }}</span>
          </div>
          <p class="text-xs font-semibold leading-snug" style="color:#F0E6E7;">{{ $m[0] }}</p>
          <p class="text-xs mt-0.5" style="color:#9A8082;">{{ $m[1] }} · {{ $m[3] }}</p>
        </div>
        {{-- Position number --}}
        <div class="absolute top-3 left-3 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold" style="background:rgba(139,0,0,0.8); color:#F0E6E7;">{{ $i+1 }}</div>
      </div>
      @endforeach
    </div>

  </div>
</section>

{{-- ══════════════════════════════════════════════════
     MOVIES — GENRE ROWS
══════════════════════════════════════════════════ --}}
<section class="py-20" style="background:#0D080A;" aria-labelledby="genre-heading">
  <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 space-y-16">

    {{-- Drama --}}
    <div>
      <div class="flex items-center gap-3 mb-7 reveal">
        <div class="w-1 h-6 rounded-full" style="background:#8B0000;"></div>
        <h2 id="genre-heading" class="text-lg font-semibold" style="color:#F0E6E7;">Drama</h2>
        <span class="text-xs px-2 py-0.5 rounded-full ml-auto" style="background:rgba(139,0,0,0.15); color:#8B0000; border:1px solid rgba(139,0,0,0.2);">{{ count($drama) }} films</span>
      </div>
      <div class="movie-row">
        @foreach($drama as $i => $m)
        <div class="movie-card reveal reveal-delay-{{ min($i+1,5) }}" style="width:170px; height:255px; flex-shrink:0;">
          <img src="{{ $m[3] }}" alt="{{ $m[0] }}" loading="lazy" style="width:100%;height:100%;object-fit:cover;">
          <div class="movie-card-overlay">
            <div class="flex items-center gap-1 mb-1">
              <svg width="10" height="10" viewBox="0 0 24 24" fill="#F59E0B" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
              <span class="text-xs font-semibold" style="color:#F59E0B;">{{ $m[2] }}</span>
            </div>
            <p class="text-xs font-semibold leading-snug" style="color:#F0E6E7;">{{ $m[0] }}</p>
            <p class="text-xs mt-0.5" style="color:#9A8082;">{{ $m[1] }}</p>
          </div>
        </div>
        @endforeach
      </div>
    </div>

    {{-- Sci-Fi --}}
    <div>
      <div class="flex items-center gap-3 mb-7 reveal">
        <div class="w-1 h-6 rounded-full" style="background:#1E3A5F;"></div>
        <h2 class="text-lg font-semibold" style="color:#F0E6E7;">Science Fiction</h2>
        <span class="text-xs px-2 py-0.5 rounded-full ml-auto" style="background:rgba(30,58,95,0.2); color:#6B9EDB; border:1px solid rgba(30,58,95,0.3);">{{ count($scifi) }} films</span>
      </div>
      <div class="movie-row">
        @foreach($scifi as $i => $m)
        <div class="movie-card reveal reveal-delay-{{ min($i+1,5) }}" style="width:170px; height:255px; flex-shrink:0;">
          <img src="{{ $m[3] }}" alt="{{ $m[0] }}" loading="lazy" style="width:100%;height:100%;object-fit:cover;">
          <div class="movie-card-overlay">
            <div class="flex items-center gap-1 mb-1">
              <svg width="10" height="10" viewBox="0 0 24 24" fill="#F59E0B" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
              <span class="text-xs font-semibold" style="color:#F59E0B;">{{ $m[2] }}</span>
            </div>
            <p class="text-xs font-semibold leading-snug" style="color:#F0E6E7;">{{ $m[0] }}</p>
            <p class="text-xs mt-0.5" style="color:#9A8082;">{{ $m[1] }}</p>
          </div>
        </div>
        @endforeach
      </div>
    </div>

  </div>
</section>

{{-- ══════════════════════════════════════════════════
     FEATURES — THREE CARDS
══════════════════════════════════════════════════ --}}
<section class="py-24" style="background:#060304; border-top:1px solid rgba(255,255,255,0.04);" aria-labelledby="features-heading">
  <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">

    <div class="max-w-xl mb-16 reveal">
      <span class="section-rule"></span>
      <h2 id="features-heading" class="font-serif text-3xl sm:text-4xl mb-4" style="color:#F0E6E7;">Everything your<br>watchlist needs</h2>
      <p class="text-sm leading-relaxed" style="color:#5C4547;">Built around how people actually watch films — not spreadsheets, not social feeds.</p>
    </div>

    <div class="grid md:grid-cols-3 gap-5">

      <div class="feature-card reveal reveal-delay-1">
        <div class="w-10 h-10 rounded-lg flex items-center justify-center mb-6" style="background:rgba(139,0,0,0.15); border:1px solid rgba(139,0,0,0.2);">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8B0000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </div>
        <h3 class="font-semibold text-base mb-3" style="color:#F0E6E7;">Discover Films</h3>
        <p class="text-sm leading-relaxed" style="color:#5C4547;">Browse 500K+ titles powered by TMDB. Filter by genre, mood, era, or cast to find exactly what fits the night.</p>
        <div class="mt-6 pt-6" style="border-top:1px solid rgba(255,255,255,0.06);">
          <span class="text-xs uppercase tracking-widest" style="color:#8B0000;">Coming in Phase 2</span>
        </div>
      </div>

      <div class="feature-card reveal reveal-delay-2">
        <div class="w-10 h-10 rounded-lg flex items-center justify-center mb-6" style="background:rgba(139,0,0,0.15); border:1px solid rgba(139,0,0,0.2);">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8B0000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
        </div>
        <h3 class="font-semibold text-base mb-3" style="color:#F0E6E7;">Personal Watchlist</h3>
        <p class="text-sm leading-relaxed" style="color:#5C4547;">Track what you want to watch, what you've seen, and what moved you. Filterable. Synced. Always yours.</p>
        <div class="mt-6 pt-6" style="border-top:1px solid rgba(255,255,255,0.06);">
          <span class="text-xs uppercase tracking-widest" style="color:#8B0000;">Coming in Phase 2</span>
        </div>
      </div>

      <div class="feature-card reveal reveal-delay-3">
        <div class="w-10 h-10 rounded-lg flex items-center justify-center mb-6" style="background:rgba(139,0,0,0.15); border:1px solid rgba(139,0,0,0.2);">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8B0000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M8 13s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
        </div>
        <h3 class="font-semibold text-base mb-3" style="color:#F0E6E7;">Mood Recommendations</h3>
        <p class="text-sm leading-relaxed" style="color:#5C4547;">Tell the platform how you feel. Get film picks tuned to your headspace — not what's trending for clicks.</p>
        <div class="mt-6 pt-6" style="border-top:1px solid rgba(255,255,255,0.06);">
          <span class="text-xs uppercase tracking-widest" style="color:#8B0000;">Coming in Phase 3</span>
        </div>
      </div>

    </div>
  </div>
</section>

{{-- ══════════════════════════════════════════════════
     STATS BAR
══════════════════════════════════════════════════ --}}
<div class="py-14" style="background:#0A0608; border-top:1px solid rgba(255,255,255,0.04); border-bottom:1px solid rgba(255,255,255,0.04);">
  <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
      @foreach([
        ['500,000+','Films in database','1'],
        ['100+','Genres & categories','1'],
        ['0','Ads, ever','0'],
        ['Free','Forever, no catch','0'],
      ] as [$val,$label,$count])
      <div class="text-center reveal">
        <p class="font-serif text-3xl sm:text-4xl mb-1" style="color:#F0E6E7;">{{ $val }}</p>
        <p class="text-xs uppercase tracking-widest" style="color:#5C4547;">{{ $label }}</p>
      </div>
      @endforeach
    </div>
  </div>
</div>

{{-- ══════════════════════════════════════════════════
     CTA
══════════════════════════════════════════════════ --}}
<section class="py-32 relative overflow-hidden" style="background:#0A0608;" aria-labelledby="cta-heading">

  {{-- bg texture --}}
  <div class="absolute inset-0 pointer-events-none" aria-hidden="true" style="background: radial-gradient(ellipse 60% 50% at 50% 100%, rgba(139,0,0,0.12), transparent);"></div>

  <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 relative z-10">
    <div class="max-w-2xl mx-auto text-center">

      <div class="reveal">
        <span class="section-rule mx-auto"></span>
        <h2 id="cta-heading" class="font-serif text-4xl sm:text-5xl mb-6 leading-tight" style="color:#F0E6E7;">
          Start your<br>watchlist today.
        </h2>
        <p class="text-base leading-relaxed mb-10" style="color:#5C4547;">
          Free. No credit card. No ads. Just a beautiful space for your film life.
        </p>
      </div>

      <div class="flex flex-wrap gap-4 justify-center reveal reveal-delay-2">
        @guest
          <a href="{{ route('register') }}" class="btn-cta" style="padding:14px 36px; font-size:0.9375rem;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"/></svg>
            Create free account
          </a>
          <a href="{{ route('login') }}" class="btn-ghost-cta" style="padding:13px 36px; font-size:0.9375rem;">
            Sign in
          </a>
        @else
          <a href="{{ route('dashboard') }}" class="btn-cta" style="padding:14px 36px;">Go to dashboard</a>
        @endguest
      </div>

    </div>
  </div>
</section>

</x-app-layout>
