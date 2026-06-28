@extends('layouts.app')

@section('content')

{{-- Hero section --}}
<section class="hero" aria-labelledby="hero-heading">
  <div class="hero__inner container">
    <div class="hero__content">
      <h1 id="hero-heading" class="hero__title">{{ get_the_title() }}</h1>
      <div class="hero__intro">
        {!! apply_filters('the_content', get_the_content()) !!}
      </div>
    </div>
  </div>
</section>

{{-- Gallery carousel --}}
@include('partials.gallery', ['gallery' => $gallery])

{{-- Latest news --}}
@if (!empty($news))
<section class="news-preview" aria-labelledby="news-heading">
  <div class="container">
    <h2 id="news-heading" class="section-heading">{{ __('Dernières actualités', 'etonnes') }}</h2>
    <div class="news-preview__grid">
      @foreach ($news as $post)
        @php setup_postdata($post) @endphp
        <article class="card">
          @if (has_post_thumbnail($post))
            <div class="card__image">
              {!! get_the_post_thumbnail($post, 'card') !!}
            </div>
          @endif
          <div class="card__body">
            <p class="card__date">
              <time datetime="{{ get_the_date('Y-m-d', $post) }}">{{ get_the_date('', $post) }}</time>
            </p>
            <h3 class="card__title">
              <a href="{{ get_permalink($post) }}">{{ get_the_title($post) }}</a>
            </h3>
            <p class="card__excerpt">{{ get_the_excerpt($post) }}</p>
          </div>
        </article>
      @endforeach
    </div>
    <a class="btn btn--secondary" href="{{ get_permalink(get_option('page_for_posts')) }}">
      {{ __('Toutes les actualités', 'etonnes') }}
    </a>
  </div>
</section>
@php wp_reset_postdata() @endphp
@endif

{{-- Upcoming events --}}
@if (!empty($events))
<section class="events-preview" aria-labelledby="events-heading">
  <div class="container">
    <h2 id="events-heading" class="section-heading">{{ __('Prochains événements & ateliers', 'etonnes') }}</h2>
    <div class="events-preview__grid">
      @foreach ($events as $event)
        @php
          $start = carbon_get_post_meta($event->ID, 'event_start');
          $location = carbon_get_post_meta($event->ID, 'event_location');
        @endphp
        <article class="card card--event">
          @if (has_post_thumbnail($event))
            <div class="card__image">
              {!! get_the_post_thumbnail($event, 'card') !!}
            </div>
          @endif
          <div class="card__body">
            @if ($start)
              <p class="card__date">
                <time datetime="{{ date('Y-m-d', strtotime($start)) }}">{{ date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($start)) }}</time>
              </p>
            @endif
            <h3 class="card__title">
              <a href="{{ get_permalink($event) }}">{{ get_the_title($event) }}</a>
            </h3>
            @if ($location)
              <p class="card__location">{{ $location }}</p>
            @endif
          </div>
        </article>
      @endforeach
    </div>
    <a class="btn btn--secondary" href="{{ get_post_type_archive_link('event') }}">
      {{ __('Voir tous les événements', 'etonnes') }}
    </a>
  </div>
</section>
@endif

{{-- Partners --}}
@include('partials.partners', ['partners' => $partners])

@endsection
