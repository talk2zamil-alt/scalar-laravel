<x-layout
  title="About Scalar"
  description="Scalar is a website and automation agency in Nigeria. We build websites for established businesses and automate the work behind them."
>
  <section class="wide section page-top about-top">
    <h1>One agency for your website and the work behind it.</h1>
    <div class="about">
      <p class="lead">
        Scalar is a website and automation agency in Nigeria, started in 2026.
        A website can look good and still leave you answering the same
        questions and copying bookings by hand. We build the website and the
        automation together.
      </p>
      <p>
        We work with owners of established businesses who want a website that
        earns its place and less admin every day: shops, clinics, restaurants,
        schools, property and event brands across Nigeria.
      </p>
    </div>
  </section>

  <section class="dark">
    <div class="wide section">
      <h2>What we stand for</h2>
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

  <section class="wide section about">
    <div>
      <h2>What we do</h2>
      <ul class="links">
        @foreach ($services as $service)
          <li><a href="/services#{{ $service->slug }}">{{ $service->title }}</a></li>
        @endforeach
      </ul>
    </div>
    <div>
      <h2>What we work with</h2>
      <dl class="tools">
        @foreach (config('scalar.tools') as $tool)
          <div>
            <dt>{{ $tool['job'] }}</dt>
            <dd>{{ $tool['names'] }}</dd>
          </div>
        @endforeach
      </dl>
    </div>
  </section>

  <x-steps />

  <x-founder />
</x-layout>
