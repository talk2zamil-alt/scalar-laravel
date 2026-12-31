<x-layout
  title="Our work"
  description="Open and try websites by Scalar, a website and automation agency in Nigeria: a restaurant, two clothing stores and a booking website."
>
  <section class="wide section page-top">
    <h1>Our work</h1>
    <p class="lead">Tap a website to open it, and picture it with your own business in it.</p>
    <ul class="work-cards">
      @foreach ($posts as $post)
        @if ($post->hasPreview())
          <x-work-card :post="$post" heading="h2">
            <a class="more" href="/work/{{ $post->slug }}">See how we built {{ $post->title }}</a>
          </x-work-card>
        @endif
      @endforeach
    </ul>

    {{-- Posts without a website to open. --}}
    @foreach ($posts as $post)
      @if (! $post->hasPreview())
        <x-post-row :post="$post" />
      @endif
    @endforeach
  </section>

  <section class="soft">
    <div class="wide section">
      <h2>Change your website yourself</h2>
      <p class="lead">
        You can have a private page like these. Log in, change a price or
        check an order, and press Save.
      </p>
      <x-dashboard-slides />
      <x-whatsapp-link message="Hello Scalar, I want a website that I can change myself.">Ask for one like this</x-whatsapp-link>
    </div>
  </section>
</x-layout>
