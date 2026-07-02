@extends('layouts.app')

@section('content')
@while(have_posts())
@php the_post() @endphp

<section class="py-16 px-4">
  <div class="container mx-auto max-w-2xl">

    <h1 class="text-4xl font-bold text-gray-900 mb-6">{!! the_title() !!}</h1>

    <div class="prose prose-gray max-w-none mb-10">
      {!! the_content() !!}
    </div>

    @if ($mailchimp)
      <div class="bg-amber-50 border border-amber-100 rounded-xl p-8">
        <p class="text-gray-700 mb-6">
          {{ __('Inscrivez-vous à notre infolettre pour recevoir nos actualités.', 'etonnes') }}
        </p>
        <a
          href="{{ $mailchimp }}"
          target="_blank"
          rel="noopener noreferrer"
          class="inline-flex items-center gap-2 px-6 py-3 bg-amber-400 text-gray-900 font-semibold rounded-md hover:bg-amber-500 transition-colors no-underline"
        >
          {{ __('S\'inscrire à l\'infolettre', 'etonnes') }}
          <span class="sr-only">{{ __('(nouvel onglet — MailChimp)', 'etonnes') }}</span>
        </a>
      </div>
    @endif

  </div>
</section>

@endwhile
@endsection
