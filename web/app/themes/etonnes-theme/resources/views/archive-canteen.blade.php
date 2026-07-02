@extends('layouts.app')

@section('content')

{{-- Intro --}}
<section class="py-16 px-4 border-b border-gray-100">
  <div class="container mx-auto max-w-3xl text-center">
    <h1 class="text-4xl font-bold text-gray-900 mb-6">{{ __('Nos cantines', 'etonnes') }}</h1>
    @if ($canteen_intro)
      <div class="prose prose-gray mx-auto">{!! $canteen_intro !!}</div>
    @endif
  </div>
</section>

{{-- Fiches cantines --}}
<section class="py-16 px-4" aria-labelledby="canteens-heading">
  <div class="container mx-auto">
    <h2 id="canteens-heading" class="sr-only">{{ __('Fiches cantines', 'etonnes') }}</h2>

    @if (have_posts())
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        @while (have_posts())
          @php
            the_post();
            $address = carbon_get_post_meta(get_the_ID(), 'canteen_address');
            $city    = carbon_get_post_meta(get_the_ID(), 'canteen_city');
            $phone   = carbon_get_post_meta(get_the_ID(), 'canteen_phone');
            $hours   = carbon_get_post_meta(get_the_ID(), 'canteen_hours');
          @endphp
          <article
            class="bg-white border border-gray-200 rounded-xl overflow-hidden hover:shadow-md transition-shadow"
            aria-labelledby="canteen-{{ get_the_ID() }}-title"
          >
            @if (has_post_thumbnail())
              <div class="aspect-video overflow-hidden">
                {!! get_the_post_thumbnail(null, 'card', ['class' => 'w-full h-full object-cover']) !!}
              </div>
            @endif
            <div class="p-6">
              <h3 id="canteen-{{ get_the_ID() }}-title" class="text-xl font-semibold text-gray-900 mb-2">
                <a href="{{ get_the_permalink() }}" class="hover:text-amber-600 transition-colors no-underline">
                  {{ get_the_title() }}
                </a>
              </h3>

              @if ($address || $city)
                <p class="text-sm text-gray-500 mb-2">
                  {{ implode(', ', array_filter([$address, $city])) }}
                </p>
              @endif

              @if ($phone)
                <p class="text-sm text-gray-500 mb-2">
                  <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="hover:text-amber-600 transition-colors">
                    {{ $phone }}
                  </a>
                </p>
              @endif

              @if ($hours)
                <p class="text-xs text-gray-400 mb-3 leading-relaxed whitespace-pre-line">{{ $hours }}</p>
              @endif

              <p class="text-sm text-gray-600 leading-relaxed">{!! get_the_excerpt() !!}</p>

              <a
                href="{{ get_the_permalink() }}"
                class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-amber-600 hover:text-amber-700 transition-colors no-underline"
                aria-label="{{ __('Voir la fiche de', 'etonnes') }} {{ get_the_title() }}"
              >
                {{ __('Voir la fiche', 'etonnes') }} →
              </a>
            </div>
          </article>
        @endwhile
      </div>
    @else
      <p class="text-gray-500 text-lg text-center">{{ __('Aucune cantine pour le moment.', 'etonnes') }}</p>
    @endif

  </div>
</section>

{{-- Actions solidaires --}}
@if ($solidarity_url)
<section class="py-16 px-4 bg-amber-50 border-t border-amber-100" aria-labelledby="solidarity-heading">
  <div class="container mx-auto max-w-2xl text-center">
    <h2 id="solidarity-heading" class="text-2xl font-bold text-gray-900 mb-4">
      {{ $solidarity_title ?: __('Actions solidaires', 'etonnes') }}
    </h2>
    @if ($solidarity_text)
      <p class="text-gray-700 leading-relaxed mb-8">{{ $solidarity_text }}</p>
    @endif
    <a
      href="{{ $solidarity_url }}"
      target="_blank"
      rel="noopener noreferrer"
      class="inline-flex items-center gap-2 px-8 py-4 bg-amber-400 text-gray-900 font-semibold rounded-md hover:bg-amber-500 transition-colors no-underline"
    >
      {{ $solidarity_label ?: __('Découvrir la boutique', 'etonnes') }}
      <span class="sr-only">{{ __('(nouvel onglet)', 'etonnes') }}</span>
    </a>
  </div>
</section>
@endif

@endsection
