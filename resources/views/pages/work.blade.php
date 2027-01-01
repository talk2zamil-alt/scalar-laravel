<x-layout
  title="Our work"
  description="Open and try websites by Scalar, a website and automation agency in Nigeria: a festival, a restaurant, two clothing stores and a booking website."
>
  <x-page-head label="Our work" title="Open them." accent="Look around.">
    <p class="lead">Tap a website to open it, and picture it with your own business in it.</p>
  </x-page-head>

  <section class="cream">
    <div class="wide section section-cards">
      <ul class="cards">
        @foreach ($posts->filter->hasPreview()->values() as $post)
          <x-work-card :post="$post" :number="$loop->iteration" heading="h2">
            <a class="text-link" href="/work/{{ $post->slug }}">See how we built {{ $post->title }} <x-arrow to="next" /></a>
          </x-work-card>
        @endforeach
      </ul>

      {{-- Posts without a website to open. --}}
      @foreach ($posts->reject->hasPreview() as $post)
        <x-post-row :post="$post" />
      @endforeach
    </div>
  </section>

  <section class="dark-plain" id="dashboards">
    <div class="wide section">
      <x-heading label="The owners’ pages" title="Change your website" accent="yourself.">
        <p class="lead">
          You can have a private page like these. Log in, change a price or
          check an order, and press Save.
        </p>
      </x-heading>
      <x-dashboard-slides />
      <x-whatsapp-link message="Hello Scalar, I want a website that I can change myself.">Ask for one like this <x-arrow /></x-whatsapp-link>
    </div>
  </section>
</x-layout>
