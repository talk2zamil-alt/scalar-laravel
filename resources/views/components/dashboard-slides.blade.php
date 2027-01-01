@php
  // The dashboards we built. To add one: a wide picture (1600 x 1000)
  // and a phone picture (780 x 980) in public/images, then a new block here.
  $slides = [
    [
      'name' => 'Scalar',
      'picture' => 'scalar-dashboard',
      'alt' => "Scalar's dashboard, with the starting price, the services, the website prices side by side and the latest work",
      'title' => 'Our own website.',
      'text' => 'Change services and prices, and write work posts.',
    ],
    [
      'name' => 'Clothing store',
      'picture' => 'westlux-dashboard',
      'alt' => 'The Westlux dashboard, with sample orders by day, the latest orders and the sizes that are running low',
      'title' => 'Westlux Originals, opening soon.',
      'text' => 'Follow orders, count stock, and change products and delivery fees. The orders in this picture are samples.',
    ],
    [
      'name' => 'Restaurant',
      'picture' => 'spice-route-owner',
      'alt' => 'The Spice Route Kitchen dashboard, with guests expected today, requests waiting for an answer and sample bookings',
      'title' => 'Spice Route Kitchen, our demo.',
      'text' => 'Confirm bookings, and change the menu, opening hours and page words. The bookings in this picture are samples.',
    ],
  ];
@endphp

{{-- Without JavaScript the buttons stay hidden and swiping still works. --}}
<div class="slides" data-slides>
  <div class="chips" role="group" aria-label="Choose a dashboard" hidden>
    @foreach ($slides as $slide)
      <button type="button" data-slide="{{ $loop->index }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $slide['name'] }}</button>
    @endforeach
  </div>

  <div class="slides-row" tabindex="0" role="region" aria-label="Dashboards we built">
    @foreach ($slides as $slide)
      <figure class="slide">
        
          <picture>
            <source media="(max-width: 640px)" srcset="/images/{{ $slide['picture'] }}-phone.jpg" width="780" height="980">
            <img src="/images/{{ $slide['picture'] }}.jpg" width="1600" height="1000" loading="lazy" alt="{{ $slide['alt'] }}">
          </picture>
        
        <figcaption><strong>{{ $slide['title'] }}</strong> {{ $slide['text'] }}</figcaption>
      </figure>
    @endforeach
  </div>

  <div class="slides-move" hidden>
    <button type="button" data-move="-1" aria-label="Previous dashboard">
      <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M15 5l-7 7 7 7" /></svg>
    </button>
    <span role="status"><span data-now>1</span> of {{ count($slides) }}</span>
    <button type="button" data-move="1" aria-label="Next dashboard">
      <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M9 5l7 7-7 7" /></svg>
    </button>
  </div>
</div>

@once
  <script src="/js/slides.js?v={{ filemtime(public_path('js/slides.js')) }}" defer></script>
@endonce
