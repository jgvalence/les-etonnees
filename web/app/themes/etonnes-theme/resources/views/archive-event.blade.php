@extends('layouts.app')

@section('content')
<section class="archive-events">
  <div class="container">
    <header class="archive-events__header">
      <h1 class="archive-events__title">
        {{ is_post_type_archive('event') ? __('Événements', 'etonnes') : __('Ateliers', 'etonnes') }}
      </h1>
    </header>

    @if (have_posts())
      <div class="cards-grid">
        @while (have_posts())
          @php(the_post())
          @php
            $start    = carbon_get_post_meta(get_the_ID(), 'event_start');
            $location = carbon_get_post_meta(get_the_ID(), 'event_location');
            $price    = carbon_get_post_meta(get_the_ID(), 'event_price');
          @endphp
          <article class="card" aria-labelledby="event-{{ get_the_ID() }}-title">
            @if (has_post_thumbnail())
              <div class="card__image">
                {!! get_the_post_thumbnail(null, 'card') !!}
              </div>
            @endif
            <div class="card__body">
              @if ($start)
                <p class="card__date">
                  <time datetime="{{ date('Y-m-d', strtotime($start)) }}">
                    {{ date_i18n(get_option('date_format') . ' · ' . get_option('time_format'), strtotime($start)) }}
                  </time>
                </p>
              @endif
              <h2 id="event-{{ get_the_ID() }}-title" class="card__title">
                <a href="{{ get_the_permalink() }}">{{ get_the_title() }}</a>
              </h2>
              @if ($location)
                <p class="card__location">{{ $location }}</p>
              @endif
              @if ($price)
                <p class="card__price">{{ $price }}</p>
              @endif
              <p class="card__excerpt">{{ get_the_excerpt() }}</p>
            </div>
          </article>
        @endwhile
      </div>

      <nav class="pagination" aria-label="{{ __('Navigation entre les pages', 'etonnes') }}">
        {!! paginate_links() !!}
      </nav>
    @else
      <p>{{ __('Aucun événement à venir pour l\'instant.', 'etonnes') }}</p>
    @endif
  </div>
</section>
@endsection
