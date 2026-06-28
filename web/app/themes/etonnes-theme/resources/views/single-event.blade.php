@extends('layouts.app')

@section('content')
@while(have_posts()) @php(the_post())

@php
  $start      = carbon_get_post_meta(get_the_ID(), 'event_start');
  $end        = carbon_get_post_meta(get_the_ID(), 'event_end');
  $location   = carbon_get_post_meta(get_the_ID(), 'event_location');
  $address    = carbon_get_post_meta(get_the_ID(), 'event_address');
  $price      = carbon_get_post_meta(get_the_ID(), 'event_price');
  $booking    = carbon_get_post_meta(get_the_ID(), 'event_booking_url');
@endphp

<article class="single-event" aria-labelledby="event-title">
  <div class="container">
    <header class="single-event__header">
      @if (has_post_thumbnail())
        {!! get_the_post_thumbnail(null, 'hero', ['class' => 'single-event__hero']) !!}
      @endif
      <h1 id="event-title">{!! the_title() !!}</h1>
    </header>

    <div class="single-event__layout">

      <div class="single-event__content">
        {!! the_content() !!}
      </div>

      <aside class="single-event__meta" aria-label="{{ __('Informations pratiques', 'etonnes') }}">
        <dl class="info-list">
          @if ($start)
            <dt>{{ __('Date et heure', 'etonnes') }}</dt>
            <dd>
              <time datetime="{{ date('Y-m-d\TH:i', strtotime($start)) }}">
                {{ date_i18n(get_option('date_format') . ' à ' . get_option('time_format'), strtotime($start)) }}
              </time>
              @if ($end)
                — <time datetime="{{ date('Y-m-d\TH:i', strtotime($end)) }}">
                  {{ date_i18n(get_option('time_format'), strtotime($end)) }}
                </time>
              @endif
            </dd>
          @endif

          @if ($location)
            <dt>{{ __('Lieu', 'etonnes') }}</dt>
            <dd>{{ $location }}@if ($address)<br>{{ $address }}@endif</dd>
          @endif

          @if ($price)
            <dt>{{ __('Tarif', 'etonnes') }}</dt>
            <dd>{{ $price }}</dd>
          @endif
        </dl>

        @if ($booking)
          <a class="btn btn--primary" href="{{ $booking }}" target="_blank" rel="noopener noreferrer">
            {{ __('Réserver ma place', 'etonnes') }}
            <span class="sr-only">{{ __('(nouvel onglet)', 'etonnes') }}</span>
          </a>
        @endif
      </aside>

    </div>
  </div>
</article>

@endwhile
@endsection
