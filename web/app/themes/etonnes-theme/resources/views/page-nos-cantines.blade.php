@extends('layouts.app')

@section('content')
@while(have_posts())
@php
  the_post();
  // Split content at <!--nextpage--> to allow text before AND after the canteen cards.
  // If no page break is used, everything goes in the intro.
  $parts = array_map(
      fn($p) => apply_filters('the_content', $p),
      explode('<!--nextpage-->', get_post_field('post_content', get_the_ID()))
  );
  $intro = $parts[0] ?? '';
  $outro = $parts[1] ?? '';
@endphp

{{-- Intro --}}
<section class="py-20 px-4 bg-amber-50 border-b border-amber-100 text-center">
  <div class="container mx-auto max-w-2xl">
    <h1 class="text-4xl font-bold text-gray-900 mb-6">{!! the_title() !!}</h1>
    @if ($intro)
      <div class="prose prose-gray mx-auto text-left">{!! $intro !!}</div>
    @endif
  </div>
</section>

@endwhile

{{-- Fiches cantines --}}
@if (!empty($cantines))
<section class="py-16 px-4" aria-labelledby="canteens-heading">
  <div class="container mx-auto">
    <h2 id="canteens-heading" class="text-2xl font-bold text-gray-900 mb-10">
      {{ __('Nos cantines', 'etonnes') }}
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      @foreach ($cantines as $canteen)
        @php
          $address = carbon_get_post_meta($canteen->ID, 'canteen_address');
          $city    = carbon_get_post_meta($canteen->ID, 'canteen_city');
          $phone   = carbon_get_post_meta($canteen->ID, 'canteen_phone');
          $hours   = carbon_get_post_meta($canteen->ID, 'canteen_hours');
        @endphp
        <article
          class="bg-white border border-gray-200 rounded-xl overflow-hidden hover:shadow-md transition-shadow"
          aria-labelledby="canteen-{{ $canteen->ID }}-title"
        >
          @if (has_post_thumbnail($canteen->ID))
            <div class="aspect-video overflow-hidden">
              {!! get_the_post_thumbnail($canteen->ID, 'card', ['class' => 'w-full h-full object-cover']) !!}
            </div>
          @endif
          <div class="p-6">
            <h3 id="canteen-{{ $canteen->ID }}-title" class="text-xl font-semibold text-gray-900 mb-2">
              <a href="{{ get_permalink($canteen->ID) }}" class="hover:text-amber-600 transition-colors no-underline">
                {{ $canteen->post_title }}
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

            <p class="text-sm text-gray-600 leading-relaxed">{!! get_the_excerpt($canteen->ID) !!}</p>

            <a
              href="{{ get_permalink($canteen->ID) }}"
              class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-amber-600 hover:text-amber-700 transition-colors no-underline"
              aria-label="{{ __('Voir la fiche de', 'etonnes') }} {{ $canteen->post_title }}"
            >
              {{ __('Voir la fiche', 'etonnes') }} →
            </a>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- Outro (optionnel) : texte après les fiches, séparé par un "Saut de page" dans l'éditeur WP --}}
@if ($outro)
<section class="py-16 px-4 bg-amber-50 border-t border-amber-100">
  <div class="container mx-auto max-w-3xl prose prose-gray">
    {!! $outro !!}
  </div>
</section>
@endif

@endsection
