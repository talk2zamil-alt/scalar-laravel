<x-admin.layout title="Services and prices">
  <div class="head">
    <h1>Services and prices</h1>
    <a class="button" href="/admin/services/create">Add a service</a>
  </div>
  @foreach ($services as $service)
    <section class="item">
      <div class="head">
        <h2>{{ $service->title }}</h2>
        <a href="/admin/services/{{ $service->id }}/edit">Change service<span class="hidden"> {{ $service->title }}</span></a>
      </div>
      <ul class="rows">
        @foreach ($service->prices as $price)
          <li>
            <a href="/admin/prices/{{ $price->id }}/edit">{{ $price->name }}</a>
            <strong>{{ $price->label() }}</strong>
          </li>
        @endforeach
      </ul>
      @if ($service->prices->isEmpty())
        <p class="help">The website says "Priced for your business".</p>
      @endif
      <a href="/admin/services/{{ $service->id }}/prices/create">Add a price<span class="hidden"> to {{ $service->title }}</span></a>
    </section>
  @endforeach
</x-admin.layout>
