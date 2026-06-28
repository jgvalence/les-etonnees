<header class="site-header" role="banner">
  <div class="site-header__inner container">

    <a class="site-header__logo" href="{{ home_url('/') }}" aria-label="{{ get_bloginfo('name') }} — {{ __('Retour à l\'accueil', 'etonnes') }}">
      @if (has_custom_logo())
        {!! get_custom_logo() !!}
      @else
        <span class="site-header__name">{{ get_bloginfo('name') }}</span>
      @endif
    </a>

    <button
      class="site-header__burger"
      aria-controls="primary-navigation"
      aria-expanded="false"
      aria-label="{{ __('Ouvrir le menu', 'etonnes') }}"
    >
      <span aria-hidden="true"></span>
      <span aria-hidden="true"></span>
      <span aria-hidden="true"></span>
    </button>

    <nav id="primary-navigation" class="site-nav" aria-label="{{ __('Navigation principale', 'etonnes') }}">
      {!! wp_nav_menu([
        'theme_location' => 'primary',
        'container'      => false,
        'menu_class'     => 'site-nav__list',
        'echo'           => false,
        'fallback_cb'    => false,
      ]) !!}
    </nav>

  </div>
</header>
