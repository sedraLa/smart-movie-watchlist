@props(['status'])
@if ($status)
  <div {{ $attributes->merge(['class' => 'flex items-center gap-2 px-4 py-3 rounded-lg text-sm']) }}
       style="background:rgba(139,0,0,0.12); color:#F0E6E7; border:1px solid rgba(139,0,0,0.25);"
       role="alert">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
    {{ $status }}
  </div>
@endif
