<x-layout
  title="Services and prices"
  description="Websites, AI and automation, Google Business Profile, AI animation and ads for businesses across Nigeria, with prices."
>
  <section class="wide section page-top">
    <h1>Services</h1>
    <p class="lead">
      Take one service, or let us build your website and the automation behind
      it together.
    </p>
    <ul class="service-list">
      @foreach ($services as $service)
        <li id="{{ $service->slug }}">
          <h2>{{ $service->title }}</h2>
          <div>
            <p>{{ $service->text }}</p>
            <x-whatsapp-link class="ask" :message="$service->message">Ask about this</x-whatsapp-link>
            @if ($service->proof_link)
              <a class="proof" href="{{ $service->proof_link }}">{{ $service->proof_text }}</a>
            @endif
          </div>
          <ul class="points">
            @foreach ($service->points as $point)
              <li>{{ $point }}</li>
            @endforeach
          </ul>
        </li>
      @endforeach
    </ul>
  </section>

  <section class="dark" id="prices">
    <div class="wide section">
      <h2>Prices</h2>
      <p class="lead">
        You get the exact price in writing before any work starts. Automation
        and ads are priced for your business.
      </p>
      @foreach ($services as $service)
        @if ($service->prices->isNotEmpty())
          <div class="price-group">
            <div>
              <h3>{{ $service->title }}</h3>
              <p>{{ $service->note }}</p>
            </div>
            <ul>
              @foreach ($service->prices as $price)
                <li>
                  <h4>{{ $price->name }}</h4>
                  <strong>{{ $price->label() }}</strong>
                  <p>{{ $price->text }}</p>
                  <x-whatsapp-link class="ask" message="Hello Scalar, I want to ask about this: {{ $price->name }}.">Ask about this</x-whatsapp-link>
                </li>
              @endforeach
            </ul>
          </div>
        @endif
      @endforeach
    </div>
  </section>

  <x-questions />
</x-layout>
