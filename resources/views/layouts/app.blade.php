<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="description" content="{{ $description ?? 'SmartMovie — your cinematic watchlist, powered by intelligent discovery.' }}">
  <title>{{ isset($title) ? $title . ' — SmartMovie' : 'SmartMovie Watchlist' }}</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">

  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grain antialiased min-h-screen flex flex-col">

  <div class="cursor-glow" aria-hidden="true"></div>

  @include('partials.navbar')

  <main id="main-content" class="flex-1">
    {{ $slot }}
  </main>

  @include('partials.footer')

</body>
</html>
