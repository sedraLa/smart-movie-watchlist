<footer style="background: #060304; border-top: 1px solid rgba(255,255,255,0.05);" role="contentinfo">
  <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 py-16">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12" style="border-bottom: 1px solid rgba(255,255,255,0.05);">

      {{-- Brand --}}
      <div class="md:col-span-2 space-y-4">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
          <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background: #8B0000;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <polygon points="5 3 19 12 5 21 5 3"/>
            </svg>
          </div>
          <span class="font-serif text-[15px]" style="color: #F0E6E7;">Smart<span style="color: #8B0000;">Movie</span></span>
        </a>
        <p class="text-sm leading-relaxed max-w-xs" style="color: #5C4547;">
          A personal watchlist built for people who take film seriously. Powered by TMDB.
        </p>
        <div class="flex items-center gap-3 pt-2">
          <a href="https://github.com" target="_blank" rel="noopener noreferrer" aria-label="GitHub" class="footer-link flex items-center gap-1.5 hover:text-white transition-colors">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
            GitHub
          </a>
        </div>
      </div>

      {{-- Navigation --}}
      <div>
        <h3 class="text-xs font-semibold uppercase tracking-widest mb-5" style="color: #F0E6E7;">Navigate</h3>
        <ul class="space-y-3">
          <li><a href="{{ route('home') }}" class="footer-link">Home</a></li>
          <li><a href="{{ route('login') }}" class="footer-link">Sign in</a></li>
          <li><a href="{{ route('register') }}" class="footer-link">Create account</a></li>
        </ul>
      </div>

      {{-- Coming soon --}}
      <div>
        <h3 class="text-xs font-semibold uppercase tracking-widest mb-5" style="color: #F0E6E7;">Coming Soon</h3>
        <ul class="space-y-3">
          <li class="footer-link">Mood Picks</li>
          <li class="footer-link">Scene Guide</li>
          <li class="footer-link">Dashboard</li>
          <li class="footer-link">Social Lists</li>
        </ul>
      </div>
    </div>

    <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
      <p class="text-xs" style="color: #2E1F21;">&copy; {{ date('Y') }} SmartMovie. All rights reserved.</p>
      <p class="text-xs" style="color: #2E1F21;">Movie data provided by <span style="color: #5C4547;">TMDB</span></p>
    </div>
  </div>
</footer>
