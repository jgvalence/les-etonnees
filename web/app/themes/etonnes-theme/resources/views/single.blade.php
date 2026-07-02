@extends('layouts.app')

@section('content')
@while(have_posts())
@php the_post() @endphp

<article class="py-16 px-4" aria-labelledby="post-title">
  <div class="container mx-auto max-w-3xl">

    <header class="mb-10">
      @if (has_post_thumbnail())
        <div class="rounded-2xl overflow-hidden mb-8 aspect-video">
          {!! get_the_post_thumbnail(null, 'hero', ['class' => 'w-full h-full object-cover']) !!}
        </div>
      @endif
      <h1 id="post-title" class="text-4xl font-bold text-gray-900 mb-4">{!! the_title() !!}</h1>
      <p class="text-sm text-gray-500">
        <time datetime="{{ get_the_date('Y-m-d') }}">{{ get_the_date() }}</time>
      </p>
    </header>

    <div class="prose prose-gray max-w-none">
      {!! the_content() !!}
    </div>

    <footer class="mt-12 pt-8 border-t border-gray-200">
      <a href="{{ get_post_type_archive_link(get_post_type()) ?: get_bloginfo('url') }}"
         class="text-sm text-amber-600 hover:text-amber-700 transition-colors">
        ← {{ __('Retour', 'etonnes') }}
      </a>
    </footer>

  </div>
</article>

@endwhile
@endsection
