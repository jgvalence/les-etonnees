<!DOCTYPE html>
<html @php(language_attributes())>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  @php(wp_head())
  @vite(['resources/styles/app.css', 'resources/scripts/app.js'])
</head>

<body @php(body_class())>
  @php(wp_body_open())

  <div id="app" class="flex flex-col min-h-screen">
    <a class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-amber-400 focus:text-gray-900 focus:rounded-md focus:font-semibold focus:shadow-lg" href="#main-content">
      {{ __('Aller au contenu principal', 'etonnes') }}
    </a>

    @if ($flash)
      @include('partials.flash-banner')
    @endif

    @include('partials.header')

    <main id="main-content" tabindex="-1" class="flex-1">
      @yield('content')
    </main>

    @include('partials.footer')
  </div>

  @php(wp_footer())
</body>
</html>
