@extends('layouts.app')

@section('content')
@while(have_posts())
@php the_post() @endphp

<section class="py-16 px-4">
  <div class="container mx-auto max-w-2xl">

    <h1 class="text-4xl font-bold text-gray-900 mb-6">{!! the_title() !!}</h1>

    <div class="prose prose-gray max-w-none mb-12">
      {!! the_content() !!}
    </div>

    @if ($helloasso)
      <div class="bg-amber-50 border border-amber-100 rounded-xl p-8 text-center">
        <a
          href="{{ $helloasso }}"
          target="_blank"
          rel="noopener noreferrer"
          class="inline-flex items-center gap-2 px-8 py-4 bg-amber-400 text-gray-900 font-semibold rounded-md hover:bg-amber-500 transition-colors no-underline text-lg"
        >
          {{ __('Faire un don via HelloAsso', 'etonnes') }}
          <span class="sr-only">{{ __('(nouvel onglet)', 'etonnes') }}</span>
        </a>
        <p class="mt-4 text-sm text-gray-500">
          {{ __('HelloAsso est une plateforme solidaire — 100% de votre don nous revient.', 'etonnes') }}
        </p>
      </div>
    @endif

  </div>
</section>

@endwhile
@endsection
