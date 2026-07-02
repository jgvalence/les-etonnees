@extends('layouts.app')

@section('content')
@while(have_posts())
@php
  the_post();
  $frequency = carbon_get_post_meta(get_the_ID(), 'workshop_frequency');
  $schedule  = carbon_get_post_meta(get_the_ID(), 'workshop_schedule');
  $location  = carbon_get_post_meta(get_the_ID(), 'workshop_location');
  $price     = carbon_get_post_meta(get_the_ID(), 'workshop_price');
  $contact   = carbon_get_post_meta(get_the_ID(), 'workshop_contact');
  $required  = carbon_get_post_meta(get_the_ID(), 'workshop_registration_required');
  $booking   = carbon_get_post_meta(get_the_ID(), 'workshop_booking_url');
  $freqLabel = match ($frequency) {
    'weekly'   => __('Hebdomadaire', 'etonnes'),
    'biweekly' => __('Bi-mensuel', 'etonnes'),
    'monthly'  => __('Mensuel', 'etonnes'),
    'punctual' => __('Ponctuel', 'etonnes'),
    default    => null,
  };
@endphp

<article class="py-16 px-4" aria-labelledby="workshop-title">
  <div class="container mx-auto">

    <header class="mb-12">
      @if (has_post_thumbnail())
        <div class="rounded-2xl overflow-hidden mb-8 aspect-21/9">
          {!! get_the_post_thumbnail(null, 'hero', ['class' => 'w-full h-full object-cover']) !!}
        </div>
      @endif
      <h1 id="workshop-title" class="text-4xl font-bold text-gray-900">{!! the_title() !!}</h1>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

      <div class="lg:col-span-2 prose prose-gray max-w-none">
        {!! the_content() !!}
      </div>

      <aside class="lg:col-span-1" aria-label="{{ __('Informations pratiques', 'etonnes') }}">
        <div class="bg-amber-50 border border-amber-100 rounded-xl p-6 sticky top-24">
          <h2 class="text-lg font-bold text-gray-900 mb-4">{{ __('Infos pratiques', 'etonnes') }}</h2>

          <dl class="flex flex-col gap-4 text-sm">
            @if ($freqLabel)
              <div>
                <dt class="font-semibold text-gray-700 mb-1">{{ __('Fréquence', 'etonnes') }}</dt>
                <dd class="text-gray-600">{{ $freqLabel }}</dd>
              </div>
            @endif

            @if ($schedule)
              <div>
                <dt class="font-semibold text-gray-700 mb-1">{{ __('Créneau', 'etonnes') }}</dt>
                <dd class="text-gray-600">{{ $schedule }}</dd>
              </div>
            @endif

            @if ($location)
              <div>
                <dt class="font-semibold text-gray-700 mb-1">{{ __('Lieu', 'etonnes') }}</dt>
                <dd class="text-gray-600">{{ $location }}</dd>
              </div>
            @endif

            @if ($price)
              <div>
                <dt class="font-semibold text-gray-700 mb-1">{{ __('Tarif', 'etonnes') }}</dt>
                <dd class="text-gray-600">{{ $price }}</dd>
              </div>
            @endif

            @if ($contact)
              <div>
                <dt class="font-semibold text-gray-700 mb-1">{{ __('Contact', 'etonnes') }}</dt>
                <dd class="text-gray-600">{{ $contact }}</dd>
              </div>
            @endif

            <div>
              <dt class="font-semibold text-gray-700 mb-1">{{ __('Inscription', 'etonnes') }}</dt>
              <dd class="text-gray-600">
                {{ $required ? __('Obligatoire', 'etonnes') : __('Non requise', 'etonnes') }}
              </dd>
            </div>
          </dl>

          @if ($booking)
            <a
              href="{{ $booking }}"
              target="_blank"
              rel="noopener noreferrer"
              class="mt-6 flex justify-center px-6 py-3 bg-amber-400 text-gray-900 font-semibold rounded-md hover:bg-amber-500 transition-colors no-underline text-sm"
            >
              {{ __("S'inscrire", 'etonnes') }}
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
