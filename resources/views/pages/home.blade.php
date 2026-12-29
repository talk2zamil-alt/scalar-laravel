@php
  $demoParts = [
    ['menu', 'Pick from the menu', 'Dishes and prices in naira, sorted by dinner, brunch and drinks.'],
    ['chat', 'Ask the assistant', 'It suggests dishes for your budget and gets a booking ready.'],
    ['book', 'Book a table', 'Each booking goes to an email and a Google Sheet.'],
  ];

  // What the demo really does for the owner.
  $ownerParts = [
    'Questions get answered' => 'The assistant replies about the menu, prices and opening hours, so the owner does not have to.',
    'Bad bookings are stopped' => 'Nobody can book a time when the restaurant is closed.',
    'Records fill themselves' => 'Each booking is saved, emailed to the owner and added to a Google Sheet.',
    'Tomorrow is planned' => "Every evening, the owner gets a list of the next day's bookings by email.",
  ];
@endphp

<x-layout>
  <x-hero />

  @if ($previews->isNotEmpty())
    <section class="green">
      <div class="wide showcase">
        <x-preview :posts="$previews" details />
      </div>
    </section>
  @endif

  <section class="wide platforms">
    <h2>Platforms we work with</h2>
    <ul>
      @foreach (config('scalar.platforms') as $name)
        <li>{{ $name }}</li>
      @endforeach
    </ul>
  </section>

  <section class="wide section">
    <h2>Test the demo like a customer</h2>
    <p class="lead">
      Spice Route Kitchen is not a real restaurant. We built it so you can try
      everything before you order a website.
    </p>
    <ul class="demo">
      @foreach ($demoParts as [$id, $title, $text])
        <li>
          <img src="/images/screen-{{ $id }}.jpg" width="900" height="720" loading="lazy" alt="">
          <h3>{{ $title }}</h3>
          <p>{{ $text }}</p>
        </li>
      @endforeach
    </ul>
    <a class="button button-line" href="/work/spice-route-kitchen">See how we built it</a>
  </section>

  <section class="dark">
    <div class="wide section">
      <h2>Then see what the owner gets</h2>
      <p class="lead">
        This is the automation behind the same demo. We can do the same for
        appointments, orders and enquiries in your business.
      </p>
      <ul class="ruled four">
        @foreach ($ownerParts as $title => $text)
          <li>
            <h3>{{ $title }}</h3>
            <p>{{ $text }}</p>
          </li>
        @endforeach
      </ul>
      <x-whatsapp-link class="button button-white" message="Hello Scalar, I want to automate some work in my business.">Ask what we can automate</x-whatsapp-link>
    </div>
  </section>

  <section class="wide section">
    <h2>Change your website yourself</h2>
    <p class="lead">
      We can build your website with a private dashboard. You log in, change a
      price or write a post, and press Save. This is the one we built for
      Scalar.
    </p>
    <div class="dashboard-picture">
      <x-browser>
        <img src="/images/scalar-dashboard.jpg" width="1600" height="1000" loading="lazy" alt="Scalar's dashboard, with a list of services, their prices and links to change them">
      </x-browser>
    </div>
    <x-whatsapp-link class="button button-line" message="Hello Scalar, I want a website with my own dashboard.">Ask for a dashboard</x-whatsapp-link>
  </section>

  <div class="soft">
    <section class="wide section">
      <h2>What we do, and what it costs</h2>
      <p class="lead">
        Take one service or all of them. You get an exact price in writing
        before any work starts.
      </p>
      <ul class="service-list">
        @foreach ($services->where('extra', false) as $service)
          <li>
            <h3><a href="/services#{{ $service->slug }}">{{ $service->title }}</a></h3>
            <div>
              <strong>{{ $service->priceLabel() }}</strong>
              <p>{{ $service->text }}</p>
            </div>
            <x-whatsapp-link class="button button-line button-small" :message="$service->message">Ask about this</x-whatsapp-link>
          </li>
        @endforeach
      </ul>
      @if ($services->contains('extra', true))
        <p class="also">
          We also run
          @foreach ($services->where('extra', true) as $service)
            {{ $loop->first ? '' : 'and' }} <a href="/services#{{ $service->slug }}">{{ $service->title }}</a>
          @endforeach
          when you want more people to see your website.
        </p>
      @endif
    </section>
  </div>

  <section class="wide section agency">
    <div>
      <h2>One agency for the website and the work behind it</h2>
    </div>
    <div>
      <p class="lead">
        A website can look good and still leave you answering the same
        questions and copying bookings by hand. Scalar builds the website and
        the automation together.
      </p>
      <p>
        We agree on the price in writing, build it properly, then say plainly
        what is working and what is not.
      </p>
      <a class="button button-line" href="/about">About Scalar</a>
    </div>
  </section>

  <x-steps />

  <x-questions />
</x-layout>
