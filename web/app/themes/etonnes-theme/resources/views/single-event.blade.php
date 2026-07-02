@extends('layouts.app')

@section('content')
@while(have_posts())
@php the_post() @endphp

@php
  $start   = carbon_get_post_meta(get_the_ID(), 'event_start');
  $end     = carbon_get_post_meta(get_the_ID(), 'event_end');
  $location = carbon_get_post_meta(get_the_ID(), 'event_location');
  $address = carbon_get_post_meta(get_the_ID(), 'event_address');
  $price   = carbon_get_post_meta(get_the_ID(), 'event_price');
  $booking = carbon_get_post_meta(get_the_ID(), 'event_booking_url');
@endphp

<article class="py-16 px-4" aria-labelledby="event-title">
  <div class="container mx-auto">

    <header class="mb-12">
      @if (has_post_thumbnail())
        <div class="rounded-2xl overflow-hidden mb-8 aspect-21/9">
          {!! get_the_post_thumbnail(null, 'hero', ['class' => 'w-full h-full object-cover']) !!}
        </div>
      @endif
      <h1 id="event-title" class="text-4xl font-bold text-gray-900">{!! the_title() !!}</h1>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

      <div class="lg:col-span-2 prose prose-gray max-w-none">
        {!! the_content() !!}
      </div>

      <aside class="lg:col-span-1" aria-label="{{ __('Informations pratiques', 'etonnes') }}">
        <div class="bg-amber-50 border border-amber-100 rounded-xl p-6 sticky top-24">
          <h2 class="text-lg font-bold text-gray-900 mb-4">{{ __('Infos pratiques', 'etonnes') }}</h2>

          <dl class="flex flex-col gap-4 text-sm">
            @if ($start)
              <div>
                <dt class="font-semibold text-gray-700 mb-1">{{ __('Date et heure', 'etonnes') }}</dt>
                <dd class="text-gray-600">
                  <time datetime="{{ date('Y-m-d\TH:i', strtotime($start)) }}">
                    {{ date_i18n(get_option('date_format') . ' à ' . get_option('time_format'), strtotime($start)) }}
                  </time>
                  @if ($end)
                    — <time datetime="{{ date('Y-m-d\TH:i', strtotime($end)) }}">
                      {{ date_i18n(get_option('time_format'), strtotime($end)) }}
                    </time>
                  @endif
                </dd>
              </div>
            @endif

            @if ($location)
              <div>
                <dt class="font-semibold text-gray-700 mb-1">{{ __('Lieu', 'etonnes') }}</dt>
                <dd class="text-gray-600">
                  {{ $location }}
                  @if ($address)<br><span class="text-gray-400">{{ $address }}</span>@endif
                </dd>
              </div>
            @endif

            @if ($price)
              <div>
                <dt class="font-semibold text-gray-700 mb-1">{{ __('Tarif', 'etonnes') }}</dt>
                <dd class="text-gray-600">{{ $price }}</dd>
              </div>
            @endif
          </dl>

          @if ($booking)
            <a
              href="{{ $booking }}"
              target="_blank"
              rel="noopener noreferrer"
              class="mt-6 flex justify-center px-6 py-3 bg-amber-400 text-gray-900 font-semibold rounded-md hover:bg-amber-500 transition-colors no-underline text-sm"
            >
              {{ __('Réserver ma place', 'etonnes') }}
              <span class="sr-only">{{ __('(nouvel onglet)', 'etonnes') }}</span>
            </a>
          @endif
        </div>
      </aside>

    </div>
  </div>
</article>

@endwhile
@endsection
