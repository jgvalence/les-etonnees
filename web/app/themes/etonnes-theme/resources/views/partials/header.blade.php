<header
  class="sticky top-0 z-50 bg-white border-b border-gray-200 shadow-sm"
  x-data="nav()"
  role="banner"
>
  <div class="container mx-auto px-4">
    <div class="flex items-center justify-between h-16">

      <a
        href="{{ home_url('/') }}"
        class="font-bold text-xl text-gray-900 no-underline hover:text-amber-500 transition-colors"
        aria-label="{{ get_bloginfo('name') }} — {{ __('Retour à l\'accueil', 'etonnes') }}"
      >
        @if (has_custom_logo())
          {!! get_custom_logo() !!}
        @else
          {{ get_bloginfo('name') }}
        @endif
      </a>

      <nav class="hidden lg:flex items-center" aria-label="{{ __('Navigation principale', 'etonnes') }}" id="primary-navigation">
        {!! wp_nav_menu([
          'theme_location' => 'primary',
          'container'      => false,
          'menu_class'     => 'flex gap-8 list-none m-0 p-0',
          'echo'           => false,
          'fallback_cb'    => false,
          'link_before'    => '<span class="text-sm font-medium text-gray-700 hover:text-amber-500 transition-colors no-underline">',
          'link_after'     => '</span>',
        ]) !!}
      </nav>

      <button
        class="lg:hidden p-2 text-gray-700 hover:text-amber-500 transition-colors"
        @click="toggle()"
        :aria-expanded="open.toString()"
        aria-controls="mobile-nav"
        aria-label="{{ __('Ouvrir le menu', 'etonnes') }}"
      >
        <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
        <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>

    </div>
  </div>

  <div
    id="mobile-nav"
    x-show="open"
    @click.away="close()"
    x-transition
    class="lg:hidden border-t border-gray-200 bg-white"
    :aria-hidden="(!open).toString()"
  >
    <nav class="container mx-auto px-4 py-6" aria-label="{{ __('Navigation mobile', 'etonnes') }}">
      {!! wp_nav_menu([
        'theme_location' => 'primary',
        'container'      => false,
        'menu_class'     => 'flex flex-col gap-5 list-none m-0 p-0',
        'echo'           => false,
        'fallback_cb'    => false,
        'link_before'    => '<span class="text-lg font-medium text-gray-800 hover:text-amber-500 transition-colors no-underline">',
        'link_after'     => '</span>',
      ]) !!}
    </nav>
  </div>
</header>
