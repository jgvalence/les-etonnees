@extends('layouts.app')

@section('content')
@while(have_posts())
@php the_post() @endphp

<section class="py-16 px-4">
  <div class="container mx-auto">

    <h1 class="text-4xl font-bold text-gray-900 mb-10">{!! the_title() !!}</h1>

    <div
      id="etonnes-calendar"
      class="rounded-xl border border-gray-200 overflow-hidden min-h-96"
      role="application"
      aria-label="{{ __('Calendrier des événements et ateliers', 'etonnes') }}"
      data-events="{{ $calendarEvents }}"
    ></div>


    <noscript>
      <p class="mt-6 text-gray-600">
        {{ __('Le calendrier interactif nécessite JavaScript.', 'etonnes') }}
        <a href="{{ get_post_type_archive_link('event') }}" class="text-amber-600 hover:text-amber-700">
          {{ __('Voir la liste des événements', 'etonnes') }}
        </a>
      </p>
    </noscript>

  </div>
</section>

@endwhile
@endsection
