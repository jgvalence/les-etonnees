@extends('layouts.app')

@section('content')

{{-- Hero --}}
<section class="bg-amber-50 py-24 px-4" aria-labelledby="hero-heading">
  <div class="container mx-auto max-w-3xl text-center">
    <h1 id="hero-heading" class="text-5xl font-bold text-gray-900 leading-tight mb-6">
      {{ get_the_title() }}
    </h1>
    <div class="text-xl text-gray-600 leading-relaxed mb-10">
      {!! apply_filters('the_content', get_the_content()) !!}
    </div>
    <a
      href="{{ get_post_type_archive_link('event') }}"
      class="inline-flex items-center gap-2 px-8 py-4 bg-amber-400 text-gray-900 font-semibold rounded-md hover:bg-amber-500 transition-colors text-lg no-underline"
    >
      {{ __('Voir les événements', 'etonnes') }}
    </a>
  </div>
</section>

{{-- Gallery --}}
@include('partials.gallery', ['gallery' => $gallery])

{{-- Upcoming events --}}
@if (!empty($events))
<section class="py-20 px-4" aria-labelledby="events-heading">
  <div class="container mx-auto">
    <h2 id="events-heading" class="text-3xl font-bold text-gray-900 mb-10">
      {{ __('Prochains événements & ateliers', 'etonnes') }}
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
      @foreach ($events as $event)
        @php
          $start    = carbon_get_post_meta($event->ID, 'event_start');
          $location = carbon_get_post_meta($event->ID, 'event_location');
        @endphp
        <article class="bg-white border border-gray-200 rounded-xl overflow-hidden hover:shadow-md transition-shadow" aria-labelledby="event-home-{{ $event->ID }}">
          @if (has_post_thumbnail($event))
            <div class="aspect-video overflow-hidden">
              {!! get_the_post_thumbnail($event, 'card', ['class' => 'w-full h-full object-cover']) !!}
            </div>
          @endif
          <div class="p-6">
            @if ($start)
              <p class="text-sm text-amber-600 font-medium mb-2">
                <time datetime="{{ date('Y-m-d', strtotime($start)) }}">
                  {{ date_i18n(get_option('date_format') . ' · ' . get_option('time_format'), strtotime($start)) }}
                </time>
              </p>
            @endif
            <h3 id="event-home-{{ $event->ID }}" class="text-lg font-semibold text-gray-900 mb-2">
              <a href="{{ get_permalink($event) }}" class="hover:text-amber-600 transition-colors no-underline">
                {{ get_the_title($event) }}
              </a>
            </h3>
            @if ($location)
              <p class="text-sm text-gray-500">{{ $location }}</p>
            @endif
          </div>
        </article>
      @endforeach
    </div>

    <a
      href="{{ get_post_type_archive_link('event') }}"
      class="inline-flex items-center gap-2 px-6 py-3 border-2 border-gray-900 text-gray-900 font-semibold rounded-md hover:bg-gray-900 hover:text-white transition-colors no-underline"
    >
      {{ __('Voir tous les événements', 'etonnes') }}
    </a>
  </div>
</section>
@endif

{{-- Latest news --}}
@if (!empty($news))
<section class="py-20 px-4 bg-gray-50" aria-labelledby="news-heading">
  <div class="container mx-auto">
    <h2 id="news-heading" class="text-3xl font-bold text-gray-900 mb-10">
      {{ __('Dernières actualités', 'etonnes') }}
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
      @foreach ($news as $post)
        @php setup_postdata($post) @endphp
        <article class="bg-white border border-gray-200 rounded-xl overflow-hidden hover:shadow-md transition-shadow">
          @if (has_post_thumbnail($post))
            <div class="aspect-video overflow-hidden">
              {!! get_the_post_thumbnail($post, 'card', ['class' => 'w-full h-full object-cover']) !!}
            </div>
          @endif
          <div class="p-6">
            <p class="text-sm text-gray-400 mb-2">
              <time datetime="{{ get_the_date('Y-m-d', $post) }}">{{ get_the_date('', $post) }}</time>
            </p>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">
              <a href="{{ get_permalink($post) }}" class="hover:text-amber-600 transition-colors no-underline">
                {{ get_the_title($post) }}
              </a>
            </h3>
            <p class="text-sm text-gray-500 leading-relaxed">{!! get_the_excerpt($post) !!}</p>
          </div>
        </article>
      @endforeach
    </div>
    @php wp_reset_postdata() @endphp

    <a
      href="{{ get_permalink(get_option('page_for_posts')) }}"
      class="inline-flex items-center gap-2 px-6 py-3 border-2 border-gray-900 text-gray-900 font-semibold rounded-md hover:bg-gray-900 hover:text-white transition-colors no-underline"
    >
      {{ __('Toutes les actualités', 'etonnes') }}
    </a>
  </div>
</section>
@endif

{{-- Partners --}}
@include('partials.partners', ['partners' => $partners])

@endsection
