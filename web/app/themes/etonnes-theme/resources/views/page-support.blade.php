@extends('layouts.app')

@section('content')
@while(have_posts()) @php(the_post())

<section class="page-support">
  <div class="container">
    <h1>{!! the_title() !!}</h1>
    {!! the_content() !!}

    @if ($helloasso)
      <div class="support-cta">
        <a
          class="btn btn--primary btn--large"
          href="{{ $helloasso }}"
          target="_blank"
          rel="noopener noreferrer"
        >
          {{ __('Faire un don via HelloAsso', 'etonnes') }}
          <span class="sr-only">{{ __('(nouvel onglet)', 'etonnes') }}</span>
        </a>
        <p class="support-cta__note">
          {{ __('HelloAsso est une plateforme solidaire — 100% de votre don nous revient.', 'etonnes') }}
        </p>
      </div>
    @endif
  </div>
</section>

@endwhile
@endsection
