<nav id="main-nav" x-data="{ open: false }" role="banner" aria-label="Main navigation">
  <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
    <div class="flex items-center justify-between h-[68px]">

      {{-- Logo --}}
      <a href="{{ route('home') }}" class="flex items-center gap-3 group" aria-label="SmartMovie home">
        <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-transform duration-300 group-hover:scale-110" style="background: #8B0000;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polygon points="5 3 19 12 5 21 5 3"/>
          </svg>
        </div>
        <span class="font-serif text-[15px] tracking-tight" style="color: #F0E6E7;">
          Smart<span style="color: #8B0000;">Movie</span>
        </span>
      </a>

      {{-- Desktop links --}}
      <div class="hidden md:flex items-center gap-8">
        <a href="{{ route('home') }}" class="nav-link-item {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
        @auth
          <a href="{{ route('dashboard') }}" class="nav-link-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
        @endauth
      </div>

      {{-- Desktop auth --}}
      <div class="hidden md:flex items-center gap-4">
        @auth
          <span class="text-xs" style="color: #5C4547;">{{ Auth::user()->name }}</span>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link-item text-xs">Sign out</button>
          </form>
        @else
          <a href="{{ route('login') }}" class="nav-link-item">Sign in</a>
          <a href="{{ route('register') }}" class="btn-cta" style="padding: 9px 20px; font-size: 0.8125rem;">
            Get started
          </a>
        @endauth
      </div>

      {{-- Mobile hamburger --}}
      <button @click="open = !open" type="button" class="md:hidden p-2 rounded-md transition-colors" style="color: #9A8082;" aria-label="Toggle menu" :aria-expanded="open.toString()">
        <svg x-show="!open" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="3" y1="7" x2="21" y2="7"/><line x1="3" y1="13" x2="21" y2="13"/><line x1="3" y1="19" x2="15" y2="19"/>
        </svg>
        <svg x-show="open" x-cloak width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>
    </div>
  </div>

  {{-- Mobile menu --}}
  <div
    x-show="open" x-cloak
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 -translate-y-3"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 -translate-y-3"
    style="background: rgba(10,6,8,0.97); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(255,255,255,0.06);"
  >
    <div class="max-w-7xl mx-auto px-5 py-5 space-y-1">
      <a href="{{ route('home') }}" class="block px-3 py-2.5 text-sm rounded-lg transition-colors" style="color: #9A8082;" onmouseover="this.style.color='#F0E6E7'; this.style.background='rgba(255,255,255,0.04)'" onmouseout="this.style.color='#9A8082'; this.style.background='transparent'">Home</a>
      @auth
        <a href="{{ route('dashboard') }}" class="block px-3 py-2.5 text-sm rounded-lg transition-colors" style="color: #9A8082;">Dashboard</a>
        <div style="border-top: 1px solid rgba(255,255,255,0.06); padding-top: 16px; margin-top: 12px;">
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm" style="color: #5C4547;">Sign out of {{ Auth::user()->name }}</button>
          </form>
        </div>
      @else
        <div style="border-top: 1px solid rgba(255,255,255,0.06); padding-top: 16px; margin-top: 12px;" class="flex flex-col gap-3">
          <a href="{{ route('login') }}" class="block px-3 py-2.5 text-sm rounded-lg" style="color: #9A8082;">Sign in</a>
          <a href="{{ route('register') }}" class="btn-cta justify-center">Get started</a>
        </div>
      @endauth
    </div>
  </div>
</nav>
