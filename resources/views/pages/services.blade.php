<x-layout
  title="Services and prices"
  description="Websites, automatic replies and bookings, Google Business Profile, short animated videos and ads for businesses across Nigeria, with prices."
>
  <section class="wide section page-top" id="prices">
    <h1>Services and prices</h1>
    <p class="lead">You get your exact price in writing before you pay anything.</p>

    <ul class="service-list">
      @foreach ($services as $service)
        <li id="{{ $service->slug }}">
          <span><x-service-picture :service="$service" /></span>
          <div>
            <h2>{{ $service->title }}</h2>
            <p class="lead">{{ $service->text }}</p>
            <ul class="ticks">
              @foreach ($service->points as $point)
                <li>{{ $point }}</li>
              @endforeach
            </ul>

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

            <x-whatsapp-link :message="$service->message">Ask about this</x-whatsapp-link>
            @if ($service->proof_link)
              <a class="more" href="{{ $service->proof_link }}">{{ $service->proof_text }}</a>
            @endif
          </div>
        </li>
      @endforeach
    </ul>
  </section>

  <x-questions />
</x-layout>
