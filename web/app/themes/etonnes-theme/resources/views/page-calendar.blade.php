@extends('layouts.app')

@section('content')
@while(have_posts()) @php(the_post())

<section class="page-calendar">
  <div class="container">
    <h1 class="page-calendar__title">{!! the_title() !!}</h1>

    {{--
      Calendar is rendered via JS (Fullcalendar or similar).
      Events and workshops are fed via the REST API at /wp-json/wp/v2/event and /wp/v2/workshop.
      Make sure `show_in_rest: true` is set on both CPTs (already done).
    --}}
    <div
      id="etonnes-calendar"
      class="calendar"
      role="application"
      aria-label="{{ __('Calendrier des événements et ateliers', 'etonnes') }}"
      data-events-url="{{ rest_url('wp/v2/event?per_page=100&_fields=id,title,link,meta') }}"
      data-workshops-url="{{ rest_url('wp/v2/workshop?per_page=100&_fields=id,title,link,meta') }}"
    ></div>

    {{-- Static fallback for screen readers and no-JS --}}
    <noscript>
      <p>{{ __('Le calendrier interactif nécessite JavaScript. Vous pouvez consulter la liste des événements sur la page Événements.', 'etonnes') }}</p>
      <a href="{{ get_post_type_archive_link('event') }}">{{ __('Voir les événements', 'etonnes') }}</a>
    </noscript>
  </div>
</section>

@endwhile
@endsection
