@if (!empty($gallery))
<section class="gallery-carousel" aria-label="{{ __('Galerie photo', 'etonnes') }}">
  <div class="gallery-carousel__track" role="list">
    @foreach ($gallery as $index => $item)
      <div
        class="gallery-carousel__slide"
        role="listitem"
        aria-label="{{ __('Photo', 'etonnes') }} {{ $index + 1 }} {{ __('sur', 'etonnes') }} {{ count($gallery) }}"
      >
        @php
          $src = wp_get_attachment_image_url($item['gallery_image'], 'gallery');
          $alt = $item['gallery_alt'] ?: $item['gallery_caption'] ?: '';
        @endphp
        <figure class="gallery-carousel__figure">
          <img
            src="{{ $src }}"
            alt="{{ esc_attr($alt) }}"
            loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
            width="800"
            height="600"
          >
          @if ($item['gallery_caption'])
            <figcaption class="gallery-carousel__caption">{{ $item['gallery_caption'] }}</figcaption>
          @endif
        </figure>
      </div>
    @endforeach
  </div>

  {{-- Controls --}}
  <div class="gallery-carousel__controls" aria-label="{{ __('Contrôles du carousel', 'etonnes') }}">
    <button class="gallery-carousel__prev" aria-label="{{ __('Photo précédente', 'etonnes') }}">
      ‹
    </button>
    <div class="gallery-carousel__dots" role="tablist" aria-label="{{ __('Photos', 'etonnes') }}">
      @foreach ($gallery as $index => $item)
        <button
          class="gallery-carousel__dot"
          role="tab"
          aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
          aria-label="{{ __('Photo', 'etonnes') }} {{ $index + 1 }}"
          tabindex="{{ $index === 0 ? '0' : '-1' }}"
        ></button>
      @endforeach
    </div>
    <button class="gallery-carousel__next" aria-label="{{ __('Photo suivante', 'etonnes') }}">
      ›
    </button>
  </div>
</section>
@endif
