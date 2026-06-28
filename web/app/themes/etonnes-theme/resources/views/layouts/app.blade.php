<!DOCTYPE html>
<html {!! get_language_attributes() !!} class="no-js">
<head>
  <meta charset="{{ get_bloginfo('charset') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  {!! wp_head() !!}
</head>

<body @php(body_class())>
  @php(wp_body_open())

  {{-- Flash info banner --}}
  @if ($flash)
    @include('partials.flash-banner')
  @endif

  <a class="skip-link sr-only" href="#main-content">
    {{ __('Aller au contenu principal', 'etonnes') }}
  </a>

  @include('partials.header')

  <main id="main-content" tabindex="-1">
    @yield('content')
  </main>

  @include('partials.footer')

  {!! wp_footer() !!}
</body>
</html>
