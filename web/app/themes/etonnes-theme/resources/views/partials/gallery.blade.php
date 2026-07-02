@if (!empty($gallery))
<section
  class="relative"
  aria-label="{{ __('Galerie photo', 'etonnes') }}"
  x-data="gallery({{ count($gallery) }})"
>
  <div class="overflow-hidden">
    <div class="flex transition-transform duration-500 ease-in-out" :style="trackStyle()">
      @foreach ($gallery as $index => $item)
        @php
          $src = wp_get_attachment_image_url($item['gallery_image'], 'gallery');
          $alt = $item['gallery_alt'] ?: $item['gallery_caption'] ?: '';
        @endphp
        <figure
          class="shrink-0 w-full"
          aria-label="{{ __('Photo', 'etonnes') }} {{ $index + 1 }} {{ __('sur', 'etonnes') }} {{ count($gallery) }}"
        >
          <img
            src="{{ $src }}"
            alt="{{ esc_attr($alt) }}"
            class="w-full aspect-video object-cover"
            loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
            width="800"
            height="450"
          >
          @if ($item['gallery_caption'])
            <figcaption class="text-center text-sm text-gray-500 py-2 px-4">
              {{ $item['gallery_caption'] }}
            </figcaption>
          @endif
        </figure>
      @endforeach
    </div>
  </div>

  @if (count($gallery) > 1)
    <button
      @click="prev()"
      class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 flex items-center justify-center bg-white border border-gray-200 rounded-full shadow-sm hover:shadow-md transition-shadow z-10 text-lg"
      aria-label="{{ __('Photo précédente', 'etonnes') }}"
    >‹</button>

    <button
      @click="next()"
      class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 flex items-center justify-center bg-white border border-gray-200 rounded-full shadow-sm hover:shadow-md transition-shadow z-10 text-lg"
      aria-label="{{ __('Photo suivante', 'etonnes') }}"
    >›</button>

    <div class="flex justify-center gap-2 pt-4" role="tablist" aria-label="{{ __('Photos', 'etonnes') }}">
      @foreach ($gallery as $index => $item)
        <button
          @click="goTo({{ $index }})"
          :class="current === {{ $index }} ? 'bg-amber-400' : 'bg-gray-300'"
          :aria-current="current === {{ $index }} ? 'true' : 'false'"
          class="w-2 h-2 rounded-full transition-colors"
          role="tab"
          aria-label="{{ __('Photo', 'etonnes') }} {{ $index + 1 }}"
        ></button>
      @endforeach
    </div>
  @endif
</section>
@endif
