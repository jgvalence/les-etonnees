@extends('layouts.app')

@section('content')
@while(have_posts()) @php(the_post())

<article class="canteen" aria-labelledby="canteen-title">
  <div class="container">

    <header class="canteen__header">
      @if (has_post_thumbnail())
        <div class="canteen__hero-image">
          {!! get_the_post_thumbnail(null, 'hero') !!}
        </div>
      @endif
      <h1 id="canteen-title" class="canteen__title">{!! the_title() !!}</h1>
    </header>

    <div class="canteen__layout">

      <div class="canteen__content">
        {!! the_content() !!}

        @php $menu = carbon_get_post_meta(get_the_ID(), 'canteen_menu') @endphp
        @if ($menu)
          <section class="canteen__menu" aria-labelledby="menu-heading">
            <h2 id="menu-heading">{{ __('Menus', 'etonnes') }}</h2>
            {!! $menu !!}
          </section>
        @endif

        @php $solidarity = carbon_get_post_meta(get_the_ID(), 'canteen_solidarity') @endphp
        @if ($solidarity)
          <section class="canteen__solidarity" aria-labelledby="solidarity-heading">
            <h2 id="solidarity-heading">{{ __('Actions solidaires', 'etonnes') }}</h2>
            <p>{{ $solidarity }}</p>
          </section>
        @endif
      </div>

      <aside class="canteen__info" aria-label="{{ __('Informations pratiques', 'etonnes') }}">
        @php
          $address  = carbon_get_post_meta(get_the_ID(), 'canteen_address');
          $city     = carbon_get_post_meta(get_the_ID(), 'canteen_city');
          $phone    = carbon_get_post_meta(get_the_ID(), 'canteen_phone');
          $email    = carbon_get_post_meta(get_the_ID(), 'canteen_email');
          $hours    = carbon_get_post_meta(get_the_ID(), 'canteen_hours');
          $map_url  = carbon_get_post_meta(get_the_ID(), 'canteen_map_url');
        @endphp

        <dl class="info-list">
          @if ($address || $city)
            <dt>{{ __('Adresse', 'etonnes') }}</dt>
            <dd>
              <address>{{ $address }}@if ($city), {{ $city }}@endif</address>
              @if ($map_url)
                <a href="{{ $map_url }}" target="_blank" rel="noopener noreferrer">
                  {{ __('Voir sur la carte', 'etonnes') }}
                  <span class="sr-only">{{ __('(nouvel onglet)', 'etonnes') }}</span>
                </a>
              @endif
            </dd>
          @endif

          @if ($hours)
            <dt>{{ __('Horaires', 'etonnes') }}</dt>
            <dd><pre>{{ $hours }}</pre></dd>
          @endif

          @if ($phone)
            <dt>{{ __('Téléphone', 'etonnes') }}</dt>
            <dd><a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a></dd>
          @endif

          @if ($email)
            <dt>{{ __('Email', 'etonnes') }}</dt>
            <dd><a href="mailto:{{ $email }}">{{ $email }}</a></dd>
          @endif
        </dl>
      </aside>

    </div>
  </div>
</article>

@endwhile
@endsection
