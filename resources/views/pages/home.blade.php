@php
  // "₦100k" in the green band is the lowest website price from the dashboard.
  $lowest = $services->firstWhere('slug', 'websites')?->prices->min('amount');
@endphp

<x-layout contact="08 / Get your price">
  <x-hero />

  <section class="band" aria-label="What you can count on">
    <div class="wide">
      <p class="label">What you can count on</p>
      <p>Clear prices, a clear date and a website that belongs to you.</p>
      <dl>
        @if ($lowest)
          <div><dt>Websites<br>start from</dt><dd>₦{{ $lowest / 1000 }}<i>k</i></dd></div>
        @endif
        <div><dt>Weeks for a<br>booking website</dt><dd>2</dd></div>
        <div><dt>To pay before you<br>see your price</dt><dd>₦0</dd></div>
      </dl>
    </div>
  </section>

  @if ($previews->isNotEmpty())
    <section class="cream" id="work">
      <div class="wide section">
        <x-heading label="02 / Our work" title="Made to sell." accent="Open day and night.">
          <p class="lead">Websites we designed and built. Tap one to open it and look around.</p>
        </x-heading>
        <ul class="cards">
          @foreach ($previews->take(4) as $post)
            <x-work-card :post="$post" :number="$loop->iteration" />
          @endforeach
        </ul>
        <p class="label cards-end"><a href="/work">See all our work, with the owners’ pages <x-arrow /></a></p>
      </div>
    </section>
  @endif

  <section class="sand" id="services">
    <div class="wide section split">
      <x-heading label="03 / Services and prices" title="What your" accent="business gets.">
        <p class="lead">Start with one. Add the others when you need them. Hosting and your web address are priced in your plan.</p>
      </x-heading>
      <ol class="rows">
        @foreach ($services as $service)
          <li>
            <span class="number">{{ sprintf('%02d', $loop->iteration) }}</span>
            <x-service-icon :service="$service" />
            <div>
              <h3>{{ $service->title }}</h3>
              <p class="price">{{ $service->priceLabel() }}</p>
              <p>{{ $service->text }}</p>
              <ul class="tags">
                @foreach (config("scalar.service_tags.$service->slug", []) as $tag)
                  <li>{{ $tag }}</li>
                @endforeach
              </ul>
            </div>
            <a class="go" href="/services#{{ $service->slug }}" aria-label="More about {{ $service->title }}"><x-arrow /></a>
          </li>
        @endforeach
      </ol>
    </div>
  </section>

  <section class="dark-plain">
    <div class="wide section own">
      <x-heading label="04 / Your own dashboard" title="We build it." accent="You stay in charge.">
        <p class="lead">
          Log in from your phone or computer, change your prices and photos,
          and see who ordered. No need to call us for small things.
        </p>
        <x-whatsapp-link class="text-link" message="Hello Scalar, I want a website that I can change myself.">Ask for one like this <x-arrow /></x-whatsapp-link>
      </x-heading>
      <div>
        <div class="own-picture">
          <img src="/images/westlux-dashboard.jpg" width="1600" height="1000" loading="lazy" alt="The owner’s page of the Westlux store: paid orders, orders by day and sizes running low, with sample orders">
        </div>
        <p class="label own-note">The Westlux owner’s page, with sample orders</p>
        <a class="own-row" href="/work#dashboards"><span class="tile">C</span><span><b>Clothing store</b><small>Orders, stock and delivery</small></span><x-arrow /></a>
        <a class="own-row" href="/work#dashboards"><span class="tile tile-sun">R</span><span><b>Restaurant</b><small>Bookings, menu and opening hours</small></span><x-arrow /></a>
      </div>
    </div>
  </section>

  <x-steps />
  <x-founder label="06 / About the founder" />
  <x-questions label="07 / Questions" :limit="6" />
</x-layout>
