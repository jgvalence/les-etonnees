@extends('layouts.app')

@section('content')
@while(have_posts())
@php the_post() @endphp

<section class="py-16 px-4">
  <div class="container mx-auto max-w-3xl">
    <h1 class="text-4xl font-bold text-gray-900 mb-8">{!! the_title() !!}</h1>
    <div class="prose prose-gray max-w-none">
      {!! the_content() !!}
    </div>
  </div>
</section>

@endwhile

@if (!empty($partners))
<section class="py-16 px-4 bg-gray-50" aria-labelledby="partners-heading">
  <div class="container mx-auto">
    <h2 id="partners-heading" class="text-2xl font-bold text-gray-900 mb-10">
      {{ __('Nos partenaires', 'etonnes') }}
    </h2>
    <ul class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6" role="list">
      @foreach ($partners as $partner)
        @php
          $url  = carbon_get_post_meta($partner->ID, 'partner_url');
          $logo = get_the_post_thumbnail_url($partner->ID, 'partner-logo');
        @endphp
        <li class="flex items-center justify-center">
          @if ($url)
            <a
              href="{{ $url }}"
              target="_blank"
              rel="noopener noreferrer"
              aria-label="{{ $partner->post_title }} {{ __('(site partenaire, nouvel onglet)', 'etonnes') }}"
              class="flex items-center justify-center h-20"
            >
          @else
            <div class="flex items-center justify-center h-20">
          @endif
            @if ($logo)
              <img
                src="{{ $logo }}"
                alt="{{ esc_attr($partner->post_title) }}"
                loading="lazy"
                width="300"
                height="150"
                class="max-h-full max-w-full object-contain"
              >
            @else
              <span class="text-gray-600 font-medium text-sm text-center">{{ $partner->post_title }}</span>
            @endif
          @if ($url)
            </a>
          @else
            </div>
          @endif
        </li>
      @endforeach
    </ul>
  </div>
</section>
@endif

@if (!empty($funders))
<section class="py-16 px-4" aria-labelledby="funders-heading">
  <div class="container mx-auto">
    <h2 id="funders-heading" class="text-2xl font-bold text-gray-900 mb-10">
      {{ __('Nos subventionneurs', 'etonnes') }}
    </h2>
    <ul class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6" role="list">
      @foreach ($funders as $funder)
        @php
          $url  = carbon_get_post_meta($funder->ID, 'partner_url');
          $logo = get_the_post_thumbnail_url($funder->ID, 'partner-logo');
        @endphp
        <li class="flex items-center justify-center">
          @if ($url)
            <a
              href="{{ $url }}"
              target="_blank"
              rel="noopener noreferrer"
              aria-label="{{ $funder->post_title }} {{ __('(site du subventionneur, nouvel onglet)', 'etonnes') }}"
              class="flex items-center justify-center h-20"
            >
          @else
            <div class="flex items-center justify-center h-20">
          @endif
            @if ($logo)
              <img
                src="{{ $logo }}"
                alt="{{ esc_attr($funder->post_title) }}"
                loading="lazy"
                width="300"
                height="150"
                class="max-h-full max-w-full object-contain"
              >
            @else
              <span class="text-gray-600 font-medium text-sm text-center">{{ $funder->post_title }}</span>
            @endif
          @if ($url)
            </a>
          @else
            </div>
          @endif
        </li>
      @endforeach
    </ul>
  </div>
</section>
@endif
@endsection
