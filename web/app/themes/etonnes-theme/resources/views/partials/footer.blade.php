<footer class="site-footer" role="contentinfo">
  <div class="site-footer__inner container">

    <div class="site-footer__contact">
      <h2 class="site-footer__heading">{{ __('Contact', 'etonnes') }}</h2>
      @if ($contact_phone)
        <p>
          <a href="tel:{{ preg_replace('/\s+/', '', $contact_phone) }}" aria-label="{{ __('Téléphone', 'etonnes') }}">
            {{ $contact_phone }}
          </a>
        </p>
      @endif
      @if ($contact_email)
        <p>
          <a href="mailto:{{ $contact_email }}">{{ $contact_email }}</a>
        </p>
      @endif
      @if ($contact_addr)
        <address>{{ $contact_addr }}</address>
      @endif
    </div>

    <div class="site-footer__links">
      <h2 class="site-footer__heading">{{ __('Suivez-nous', 'etonnes') }}</h2>
      @if ($instagram)
        <a class="site-footer__social" href="{{ $instagram }}" target="_blank" rel="noopener noreferrer" aria-label="{{ __('Notre page Instagram (nouvel onglet)', 'etonnes') }}">
          Instagram
        </a>
      @endif
      @if ($helloasso)
        <a class="site-footer__cta btn btn--primary" href="{{ $helloasso }}" target="_blank" rel="noopener noreferrer">
          {{ __('Nous soutenir — HelloAsso', 'etonnes') }}
          <span class="sr-only">{{ __('(nouvel onglet)', 'etonnes') }}</span>
        </a>
      @endif
    </div>

    <nav class="site-footer__sitemap" aria-label="{{ __('Plan du site', 'etonnes') }}">
      <h2 class="site-footer__heading">{{ __('Plan du site', 'etonnes') }}</h2>
      {!! wp_nav_menu([
        'theme_location' => 'sitemap',
        'container'      => false,
        'menu_class'     => 'site-footer__sitemap-list',
        'echo'           => false,
        'fallback_cb'    => false,
      ]) !!}
    </nav>

  </div>

  <div class="site-footer__legal container">
    <p>&copy; {{ date('Y') }} Les Étonné.e.s</p>
    <a href="{{ get_privacy_policy_url() }}">{{ __('Politique de confidentialité', 'etonnes') }}</a>
  </div>

</footer>
