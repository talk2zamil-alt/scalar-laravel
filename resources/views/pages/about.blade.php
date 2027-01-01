<x-layout
  title="About Scalar"
  description="Scalar is a website and automation agency in Nigeria. We build websites that answer customers and take orders, for shops, restaurants, clinics, schools and more."
>
  <x-page-head label="About Scalar" title="We take work" accent="off your hands.">
    <p class="lead">
      Scalar is a website and automation agency in Nigeria, started in 2026.
      You run your business. Your website answers the same questions every
      day, takes the orders and writes the bookings down.
    </p>
  </x-page-head>

  <section class="sand">
    <div class="wide section split">
      <x-heading label="What we promise you" title="Four things" accent="you can hold us to." />
      <ol class="rows rows-plain">
        @foreach (config('scalar.promises') as $promise)
          <li>
            <span class="number">0{{ $loop->iteration }}</span>
            <div>
              <h3>{{ $promise['title'] }}</h3>
              <p>{{ $promise['text'] }}</p>
            </div>
          </li>
        @endforeach
      </ol>
    </div>
  </section>

  <x-founder label="Who you will talk to" story />
</x-layout>
