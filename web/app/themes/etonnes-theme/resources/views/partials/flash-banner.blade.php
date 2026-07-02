<div
  role="alert"
  aria-live="polite"
  class="w-full"
  style="background-color: {{ $flash['bg'] }}; color: {{ $flash['color'] }};"
>
  <div class="container mx-auto px-4 flex items-center justify-between gap-4 py-3 text-sm font-medium">
    <p>{{ $flash['text'] }}</p>

    @if ($flash['link_url'] && $flash['link_label'])
      <a href="{{ $flash['link_url'] }}" class="underline underline-offset-2 hover:no-underline shrink-0">
        {{ $flash['link_label'] }}
      </a>
    @endif
  </div>
</div>
