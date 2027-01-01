<x-layout
  title="Services and prices"
  description="Websites, automatic replies and bookings, Google Business Profile, short animated videos and ads for businesses across Nigeria, with prices."
>
  <x-page-head label="Services and prices" title="Know the price" accent="before you pay.">
    <p class="lead">You get your exact price in writing before you pay anything.</p>
    <nav class="jump" aria-label="Services">
      @foreach ($services as $service)
        <a href="#{{ $service->slug }}">{{ $service->title }}</a>
      @endforeach
    </nav>
  </x-page-head>

  <section class="cream" id="prices">
    <div class="wide">
      <ul class="service-list">
        @foreach ($services as $service)
          <li id="{{ $service->slug }}">
            <div>
              <p class="service-sign"><span class="number">{{ sprintf('%02d', $loop->iteration) }}</span><x-service-icon :service="$service" /></p>
              <h2>{{ $service->title }}</h2>
              <p class="lead">{{ $service->text }}</p>
              <ul class="ticks">
                @foreach ($service->points as $point)
                  <li>{{ $point }}</li>
                @endforeach
              </ul>
              @if ($service->proof_link)
                <a class="text-link" href="{{ $service->proof_link }}">{{ $service->proof_text }} <x-arrow to="next" /></a>
              @endif
            </div>
            <div>
              @if ($service->prices->isNotEmpty())
                <ul class="prices">
                  @foreach ($service->prices as $price)
                    <li>
                      <h3>{{ $price->name }}</h3>
                      <strong>{{ $price->label() }}</strong>
                      <p>{{ $price->text }}</p>
                    </li>
                  @endforeach
                </ul>
              @else
                <p class="price-later">{{ $service->priceLabel() }}</p>
              @endif

              @if ($service->note)
                <p class="note">{{ $service->note }}</p>
              @endif

              <x-whatsapp-link :message="$service->message">Ask about this <x-arrow /></x-whatsapp-link>
            </div>
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  <x-questions />
</x-layout>
