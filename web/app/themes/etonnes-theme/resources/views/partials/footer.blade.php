<footer class="bg-gray-900 text-gray-100 pt-16 pb-8 mt-20" role="contentinfo">
  <div class="container mx-auto px-4">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-12">

      <div>
        <h2 class="text-amber-400 font-bold text-lg mb-4">{{ get_bloginfo('name') }}</h2>
        <p class="text-gray-400 text-sm mb-6 leading-relaxed">{{ get_bloginfo('description') }}</p>
        @if ($instagram)
          <a
            href="{{ $instagram }}"
            target="_blank"
            rel="noopener noreferrer"
            class="text-gray-400 hover:text-white transition-colors text-sm"
            aria-label="{{ __('Notre page Instagram (nouvel onglet)', 'etonnes') }}"
          >
            Instagram ↗
          </a>
        @endif
      </div>

      <div>
        <h2 class="text-amber-400 font-bold text-lg mb-4">{{ __('Plan du site', 'etonnes') }}</h2>
        <nav aria-label="{{ __('Plan du site', 'etonnes') }}">
          {!! wp_nav_menu([
            'theme_location' => 'footer',
            'container'      => false,
            'menu_class'     => 'flex flex-col gap-2 list-none m-0 p-0',
            'echo'           => false,
            'fallback_cb'    => false,
            'link_before'    => '<span class="text-sm text-gray-400 hover:text-white transition-colors no-underline">',
            'link_after'     => '</span>',
          ]) !!}
        </nav>
      </div>

      <div>
        <h2 class="text-amber-400 font-bold text-lg mb-4">{{ __('Contact', 'etonnes') }}</h2>
        <ul class="flex flex-col gap-2 text-sm text-gray-400 list-none p-0 m-0 mb-6">
          @if ($contact_phone)
            <li>
              <a href="tel:{{ preg_replace('/\s+/', '', $contact_phone) }}" class="hover:text-white transition-colors no-underline">
                {{ $contact_phone }}
              </a>
            </li>
          @endif
          @if ($contact_email)
            <li>
              <a href="mailto:{{ $contact_email }}" class="hover:text-white transition-colors no-underline">
                {{ $contact_email }}
              </a>
            </li>
          @endif
          @if ($contact_addr)
            <li><address class="not-italic">{{ $contact_addr }}</address></li>
          @endif
        </ul>

        @if ($helloasso)
          <a
            href="{{ $helloasso }}"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-400 text-gray-900 font-semibold rounded-md hover:bg-amber-500 transition-colors text-sm no-underline"
          >
            {{ __('Nous soutenir — HelloAsso', 'etonnes') }}
            <span class="sr-only">{{ __('(nouvel onglet)', 'etonnes') }}</span>
          </a>
        @endif
      </div>

    </div>

    <div class="border-t border-gray-700 pt-6 flex flex-wrap justify-between items-center gap-4 text-sm text-gray-500">
      <p>&copy; {{ date('Y') }} Les Étonné.e.s</p>
      <a href="{{ get_privacy_policy_url() }}" class="hover:text-gray-300 transition-colors no-underline">
        {{ __('Politique de confidentialité', 'etonnes') }}
      </a>
    </div>

  </div>
</footer>
