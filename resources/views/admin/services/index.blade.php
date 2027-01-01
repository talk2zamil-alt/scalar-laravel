<x-admin.layout title="Services and prices">
  <x-admin.head title="Services and prices">
    <a class="button" href="/admin/services/create"><x-admin.icon name="plus" />Add a service</a>
  </x-admin.head>

  @foreach ($services as $service)
    <section class="service">
      <div class="service-head">
        <x-service-icon :service="$service" />
        <div>
          <h2>{{ $service->title }}</h2>
          <p class="help">{{ $service->text }}</p>
        </div>
        <a class="button button-plain" href="/admin/services/{{ $service->id }}/edit">Edit<span class="hidden"> {{ $service->title }}</span></a>
      </div>
      <ul class="prices">
        @forelse ($service->prices as $price)
          <li>
            <a href="/admin/prices/{{ $price->id }}/edit">{{ $price->name }}</a>
            <strong>{{ $price->label() }}</strong>
            <x-admin.icon name="next" />
          </li>
        @empty
          <li class="none">No fixed price. The website says “Priced for your business”.</li>
        @endforelse
      </ul>
      <a class="add" href="/admin/services/{{ $service->id }}/prices/create"><x-admin.icon name="plus" />Add a price<span class="hidden"> to {{ $service->title }}</span></a>
    </section>
  @endforeach
</x-admin.layout>
