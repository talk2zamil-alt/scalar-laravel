<x-layout>
  <x-hero />

  @if ($previews->isNotEmpty())
    <section class="wide section" id="work">
      <h2>Websites we built</h2>
      <p class="lead">Tap one to open it.</p>
      <ul class="work-cards">
        @foreach ($previews->take(4) as $post)
          <x-work-card :post="$post" />
        @endforeach
      </ul>
      <a class="more" href="/work">See how we built them</a>
    </section>
  @endif

  <section class="soft">
    <div class="wide section">
      <h2>What we can do for you</h2>
      <ul class="service-cards">
        @foreach ($services->where('extra', false) as $service)
          <li>
            <span><x-service-picture :service="$service" /></span>
            <h3>{{ $service->title }}</h3>
            <p>{{ $service->text }}</p>
            <strong>{{ $service->priceLabel() }}</strong>
          </li>
        @endforeach
      </ul>
      <a class="more" href="/services">See all prices</a>
    </div>
  </section>

  <x-steps />
</x-layout>
