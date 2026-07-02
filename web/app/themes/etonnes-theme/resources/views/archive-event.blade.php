@extends('layouts.app')

@section('content')
<section class="py-16 px-4">
  <div class="container mx-auto">

    <header class="mb-12">
      <h1 class="text-4xl font-bold text-gray-900">
        {{ is_post_type_archive('event') ? __('Événements', 'etonnes') : __('Ateliers', 'etonnes') }}
      </h1>
    </header>

    @if (have_posts())
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        @while (have_posts())
          @php
            the_post();
            $start    = carbon_get_post_meta(get_the_ID(), 'event_start');
            $location = carbon_get_post_meta(get_the_ID(), 'event_location');
            $price    = carbon_get_post_meta(get_the_ID(), 'event_price');
          @endphp
          <article
            class="bg-white border border-gray-200 rounded-xl overflow-hidden hover:shadow-md transition-shadow"
            aria-labelledby="event-{{ get_the_ID() }}-title"
          >
            @if (has_post_thumbnail())
              <div class="aspect-video overflow-hidden">
                {!! get_the_post_thumbnail(null, 'card', ['class' => 'w-full h-full object-cover']) !!}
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
              <h2 id="event-{{ get_the_ID() }}-title" class="text-lg font-semibold text-gray-900 mb-2">
                <a href="{{ get_the_permalink() }}" class="hover:text-amber-600 transition-colors no-underline">
                  {{ get_the_title() }}
                </a>
              </h2>
              @if ($location)
                <p class="text-sm text-gray-500 mb-1">{{ $location }}</p>
              @endif
              @if ($price)
                <p class="text-sm font-medium text-gray-700 mb-3">{{ $price }}</p>
              @endif
              <p class="text-sm text-gray-500 leading-relaxed">{!! get_the_excerpt() !!}</p>
            </div>
          </article>
        @endwhile
      </div>

      <nav class="flex justify-center gap-2" aria-label="{{ __('Navigation entre les pages', 'etonnes') }}">
        {!! paginate_links(['type' => 'list']) !!}
      </nav>
    @else
      <p class="text-gray-500 text-lg">{{ __('Aucun événement à venir pour l\'instant.', 'etonnes') }}</p>
    @endif

  </div>
</section>
@endsection
