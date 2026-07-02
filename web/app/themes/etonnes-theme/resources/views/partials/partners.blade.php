@if (!empty($partners))
<section class="py-16 bg-gray-50" aria-labelledby="partners-heading">
  <div class="container mx-auto px-4">
    <h2 id="partners-heading" class="text-center text-2xl font-bold text-gray-900 mb-10">
      {{ __('Ils nous font confiance', 'etonnes') }}
    </h2>

    <div
      x-data="partners({{ count($partners) }})"
      class="relative"
    >
      <div class="overflow-hidden">
        <div
          class="flex transition-transform duration-300 ease-in-out"
          :style="trackStyle()"
        >
          @foreach ($partners as $partner)
            @php
              $url  = carbon_get_post_meta($partner->ID, 'partner_url');
              $logo = get_the_post_thumbnail_url($partner->ID, 'partner-logo');
            @endphp

            <div class="w-1/4 shrink-0 px-2">
              <div class="group flex flex-col items-center gap-2">

                @if ($url)
                  <a
                    href="{{ $url }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="{{ $partner->post_title }} {{ __('(site partenaire, nouvel onglet)', 'etonnes') }}"
                    class="w-full"
                  >
                @endif

                  <div class="h-20 flex items-center justify-center">
                    @if ($logo)
                      <img
                        src="{{ $logo }}"
                        alt="{{ esc_attr($partner->post_title) }}"
                        loading="lazy"
                        width="300"
                        height="150"
                        class="max-h-full max-w-full object-contain grayscale opacity-60 group-hover:grayscale-0 group-hover:opacity-100 transition-all duration-200"
                      >
                    @else
                      <span class="text-gray-400 font-medium text-sm text-center">{{ $partner->post_title }}</span>
                    @endif
                  </div>

                  <p class="text-xs text-gray-500 text-center opacity-0 group-hover:opacity-100 transition-opacity duration-200 h-4 leading-none">
                    {{ $partner->post_title }}
                  </p>

                @if ($url)
                  </a>
                @endif

              </div>
            </div>
          @endforeach
        </div>
      </div>

      <button
        @click="prev()"
        x-show="canPrev"
        class="absolute left-0 top-10 -translate-x-4 bg-white rounded-full shadow-md p-2 hover:bg-amber-50 transition-colors"
        aria-label="{{ __('Partenaires précédents', 'etonnes') }}"
      >
        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
      </button>

      <button
        @click="next()"
        x-show="canNext"
        class="absolute right-0 top-10 translate-x-4 bg-white rounded-full shadow-md p-2 hover:bg-amber-50 transition-colors"
        aria-label="{{ __('Partenaires suivants', 'etonnes') }}"
      >
        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
      </button>
    </div>
  </div>
</section>
@endif
