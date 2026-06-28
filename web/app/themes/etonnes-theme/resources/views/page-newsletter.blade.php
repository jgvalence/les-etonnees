@extends('layouts.app')

@section('content')
@while(have_posts()) @php(the_post())

<section class="page-newsletter">
  <div class="container">
    <h1>{!! the_title() !!}</h1>
    {!! the_content() !!}

    @php $mailchimp = carbon_get_theme_option('mailchimp_form_url') @endphp
    @if ($mailchimp)
      {{-- MailChimp embedded form — replace with your actual embed code --}}
      <div class="newsletter-form">
        <p>{{ __('Inscrivez-vous à notre infolettre pour recevoir nos actualités.', 'etonnes') }}</p>
        <a class="btn btn--primary" href="{{ $mailchimp }}" target="_blank" rel="noopener noreferrer">
          {{ __('S\'inscrire à l\'infolettre', 'etonnes') }}
          <span class="sr-only">{{ __('(nouvel onglet — MailChimp)', 'etonnes') }}</span>
        </a>
      </div>
    @endif
  </div>
</section>

@endwhile
@endsection
