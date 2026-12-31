<x-layout
  title="About Scalar"
  description="Scalar is a website and automation agency in Nigeria. We build websites that answer customers and take orders, for shops, restaurants, clinics, schools and more."
>
  <section class="wide section page-top">
    <h1>We take work off your hands.</h1>
    <p class="lead">
      Scalar is a website and automation agency in Nigeria, started in 2026.
      You run your business. Your website answers the same questions every
      day, takes the orders and writes the bookings down.
    </p>
  </section>

  <section class="soft">
    <div class="wide section">
      <h2>What we promise you</h2>
      <ul class="ruled four">
        @foreach (config('scalar.promises') as $promise)
          <li>
            <h3>{{ $promise['title'] }}</h3>
            <p>{{ $promise['text'] }}</p>
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  <x-founder />
</x-layout>
