{{-- The founder's part of the About page. --}}
<section class="wide section">
  <div class="founder">
    <img src="/images/zamil.jpg" width="960" height="958" loading="lazy" alt="Muhammed-Muzamil Abdulrahman, founder of Scalar">
    <div>
      <h2>Who you will talk to</h2>
      <p class="founder-name">
        Muhammed-Muzamil Abdulrahman
        <span>Founder, known as Zamil</span>
      </p>
      <p>
        Zamil has been blogging since 2018 and working in digital marketing
        since 2020, and now builds websites and the automation behind them.
        Zamil also owns an event brand, so Scalar is run the way an owner
        would want: a clear price, careful work and honest reports.
      </p>
    </div>
  </div>
  <ul class="record">
    @foreach (config('scalar.founder_story') as $item)
      <li>
        <strong>{{ $item['year'] }}</strong>
        <h3>{{ $item['title'] }}</h3>
        <div>
          <p>{{ $item['text'] }}</p>
          @isset ($item['href'])
            <a href="{{ $item['href'] }}" target="_blank" rel="noopener noreferrer">{{ $item['link_text'] }}</a>
          @endisset
        </div>
      </li>
    @endforeach
  </ul>
</section>
