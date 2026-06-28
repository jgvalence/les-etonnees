<div
  class="flash-banner"
  role="alert"
  aria-live="polite"
  style="--flash-bg: {{ $flash['bg'] }}; --flash-color: {{ $flash['color'] }};"
>
  <div class="flash-banner__inner container">
    <p class="flash-banner__text">{{ $flash['text'] }}</p>

    @if ($flash['link_url'] && $flash['link_label'])
      <a class="flash-banner__link" href="{{ $flash['link_url'] }}">
        {{ $flash['link_label'] }}
      </a>
    @endif

    <button class="flash-banner__close" aria-label="{{ __('Fermer le bandeau d\'information', 'etonnes') }}">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
</div>
