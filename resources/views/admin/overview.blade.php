@php
  $lowest = $services->firstWhere('slug', 'websites')?->prices->min('amount');
  $live = $posts->where('published', true)->count();
@endphp

<x-admin.layout title="Overview">
  <x-admin.head title="Overview">
    <p class="label">{{ now()->format('l j F Y') }}</p>
  </x-admin.head>

  <dl class="totals">
    <div class="totals-main">
      <dt>Your websites start from</dt>
      <dd>{{ $lowest ? '₦'.number_format($lowest) : 'No price yet' }}</dd>
    </div>
    <div><dt>{{ Str::plural('Service', $services->count()) }}</dt><dd>{{ $services->count() }}</dd></div>
    <div><dt>{{ Str::plural('Price', $priceCount) }}</dt><dd>{{ $priceCount }}</dd></div>
    <div><dt>Published work</dt><dd>{{ $live }}</dd></div>
    <div><dt>{{ Str::plural('Draft', $posts->count() - $live) }}</dt><dd>{{ $posts->count() - $live }}</dd></div>
  </dl>

  {{-- The dashboard is only on this computer, so the website needs two more steps. --}}
  @if (app()->isLocal())
    <section @class(['publish', 'publish-wait' => $changedAt])>
      <div>
        <h2>{{ $changedAt ? 'You have changes to put online.' : 'No new changes to put online.' }}</h2>
        <p>{{ $changedAt ? 'Last change: '.Illuminate\Support\Carbon::parse($changedAt)->format('j F, g:i A').'.' : 'When you change something here, this box tells you.' }}</p>
      </div>
      <ol>
        <li>Run <code>php artisan site:save</code></li>
        <li>Commit and sync in VS Code</li>
      </ol>
    </section>
  @endif

  <div class="columns">
    <section>
      <div class="section-head">
        <h2>Services</h2>
        <a href="/admin/services">All prices</a>
      </div>
      <ul class="list">
        @foreach ($services as $service)
          <li>
            <x-service-icon :service="$service" />
            <div>
              <a href="/admin/services/{{ $service->id }}/edit">{{ $service->title }}</a>
              <small>{{ $service->prices->count() ? $service->prices->count().' '.Str::plural('price', $service->prices->count()) : 'No fixed price' }}</small>
            </div>
            <strong>{{ $service->prices->isNotEmpty() ? $service->priceLabel() : '' }}</strong>
          </li>
        @endforeach
      </ul>
    </section>

    <div>
      @if ($compared)
        <section>
          <div class="section-head"><h2>{{ $compared->title }}, side by side</h2></div>
          <ul class="compare">
            @foreach ($compared->prices as $price)
              <li>
                <a href="/admin/prices/{{ $price->id }}/edit">{{ $price->name }}</a>
                <strong>₦{{ number_format($price->amount) }}</strong>
                <i style="width: {{ max(2, round($price->amount / $compared->prices->max('amount') * 100)) }}%"></i>
              </li>
            @endforeach
          </ul>
        </section>
      @endif

      <section>
        <div class="section-head">
          <h2>Latest work</h2>
          <a href="/admin/posts">All posts</a>
        </div>
        <ul class="list list-work">
          @forelse ($posts->take(4) as $post)
            <li>
              <x-admin.thumb :post="$post" />
              <div>
                <a href="/admin/posts/{{ $post->id }}/edit">{{ $post->title }}</a>
                <small>{{ $post->business ?? $post->label }}</small>
              </div>
              <x-admin.state :post="$post" />
            </li>
          @empty
            <li>No posts yet.</li>
          @endforelse
        </ul>
      </section>
    </div>
  </div>
</x-admin.layout>
