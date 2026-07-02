@extends('layouts.app')

@section('content')
@while(have_posts())
@php the_post() @endphp

<article class="py-16 px-4" aria-labelledby="canteen-title">
  <div class="container mx-auto">

    <header class="mb-12">
      @if (has_post_thumbnail())
        <div class="rounded-2xl overflow-hidden mb-8 aspect-21/9">
          {!! get_the_post_thumbnail(null, 'hero', ['class' => 'w-full h-full object-cover']) !!}
        </div>
      @endif
      <h1 id="canteen-title" class="text-4xl font-bold text-gray-900">{!! the_title() !!}</h1>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

      <div class="lg:col-span-2">
        <div class="prose prose-gray max-w-none mb-10">
          {!! the_content() !!}
        </div>

        @php $menu = carbon_get_post_meta(get_the_ID(), 'canteen_menu') @endphp
        @if ($menu)
          <section class="mb-10" aria-labelledby="menu-heading">
            <h2 id="menu-heading" class="text-2xl font-bold text-gray-900 mb-4">{{ __('Menus', 'etonnes') }}</h2>
            <div class="prose prose-gray max-w-none">{!! $menu !!}</div>
          </section>
        @endif

        @php $solidarity = carbon_get_post_meta(get_the_ID(), 'canteen_solidarity') @endphp
        @if ($solidarity)
          <section class="bg-amber-50 border border-amber-100 rounded-xl p-6" aria-labelledby="solidarity-heading">
            <h2 id="solidarity-heading" class="text-xl font-bold text-gray-900 mb-3">{{ __('Actions solidaires', 'etonnes') }}</h2>
            <p class="text-gray-700 leading-relaxed">{{ $solidarity }}</p>
          </section>
        @endif
      </div>

      <aside class="lg:col-span-1" aria-label="{{ __('Informations pratiques', 'etonnes') }}">
        @php
          $address = carbon_get_post_meta(get_the_ID(), 'canteen_address');
          $city    = carbon_get_post_meta(get_the_ID(), 'canteen_city');
          $phone   = carbon_get_post_meta(get_the_ID(), 'canteen_phone');
          $email   = carbon_get_post_meta(get_the_ID(), 'canteen_email');
          $hours   = carbon_get_post_meta(get_the_ID(), 'canteen_hours');
          $map_url = carbon_get_post_meta(get_the_ID(), 'canteen_map_url');
        @endphp

        <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 sticky top-24">
          <h2 class="text-lg font-bold text-gray-900 mb-4">{{ __('Infos pratiques', 'etonnes') }}</h2>

          <dl class="flex flex-col gap-4 text-sm">
            @if ($address || $city)
              <div>
                <dt class="font-semibold text-gray-700 mb-1">{{ __('Adresse', 'etonnes') }}</dt>
                <dd class="text-gray-600">
                  <address class="not-italic">{{ $address }}@if ($city), {{ $city }}@endif</address>
                  @if ($map_url)
                    <a href="{{ $map_url }}" target="_blank" rel="noopener noreferrer" class="text-amber-600 hover:text-amber-700 transition-colors text-xs mt-1 inline-block">
                      {{ __('Voir sur la carte', 'etonnes') }}
                      <span class="sr-only">{{ __('(nouvel onglet)', 'etonnes') }}</span>
                    </a>
                  @endif
                </dd>
              </div>
            @endif

            @if ($hours)
              <div>
                <dt class="font-semibold text-gray-700 mb-1">{{ __('Horaires', 'etonnes') }}</dt>
                <dd class="text-gray-600"><pre class="font-sans text-xs leading-relaxed whitespace-pre-wrap">{{ $hours }}</pre></dd>
              </div>
            @endif

            @if ($phone)
              <div>
                <dt class="font-semibold text-gray-700 mb-1">{{ __('Téléphone', 'etonnes') }}</dt>
                <dd><a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="text-amber-600 hover:text-amber-700 transition-colors">{{ $phone }}</a></dd>
              </div>
            @endif

            @if ($email)
              <div>
                <dt class="font-semibold text-gray-700 mb-1">{{ __('Email', 'etonnes') }}</dt>
                <dd><a href="mailto:{{ $email }}" class="text-amber-600 hover:text-amber-700 transition-colors">{{ $email }}</a></dd>
              </div>
            @endif
          </dl>
        </div>
      </aside>

    </div>
  </div>
</article>

@endwhile
@endsection
