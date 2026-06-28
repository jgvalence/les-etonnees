@if (!empty($partners))
<section class="partners" aria-labelledby="partners-heading">
  <div class="container">
    <h2 id="partners-heading" class="partners__heading">{{ __('Ils nous font confiance', 'etonnes') }}</h2>

    <div class="partners__carousel" role="list">
      @foreach ($partners as $partner)
        @php
          $url  = carbon_get_post_meta($partner->ID, 'partner_url');
          $logo = get_the_post_thumbnail_url($partner->ID, 'partner-logo');
        @endphp
        <div class="partners__item" role="listitem">
          @if ($url)
            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $partner->post_title }} {{ __('(site partenaire, nouvel onglet)', 'etonnes') }}">
          @endif
            @if ($logo)
              <img
                src="{{ $logo }}"
                alt="{{ esc_attr($partner->post_title) }}"
                loading="lazy"
                width="300"
                height="150"
              >
            @else
              <span class="partners__name">{{ $partner->post_title }}</span>
            @endif
          @if ($url)
            </a>
          @endif
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif
