@props(['label' => 'About the founder', 'story' => false])

{{-- The founder, on Home and on the About page. Only About shows the whole story. --}}
<section class="cream" id="founder">
  <div class="wide section founder">
    <div class="portrait">
      <div class="portrait-card">
        <p class="label"><span>Scalar</span><span>Founder</span></p>
        <img src="/images/zamil.jpg" width="960" height="958" loading="lazy" alt="Zamil, the founder of Scalar, in a white kaftan and a patterned cap">
        <p class="label"><span>Known as Zamil</span></p>
      </div>
      <span class="label portrait-stamp">Online<br>since 2018</span>
    </div>
    <x-heading :label="$label" title="A business should not stop" accent="because you are resting.">
      <p class="lead"><strong>Scalar</strong> was founded in 2026 by <strong>Muhammed-Muzamil Abdulrahman</strong>, known as Zamil.</p>
      <p class="lead">
        Zamil has been blogging since 2018 and working in digital marketing
        since 2020, and now builds websites and the automation behind them.
        Zamil also owns an event brand, Kogi Colour and Culture Fest.
      </p>
      @if (! $story)
        <p class="lead">Zamil graduated from the Geology department of the Federal University of Technology, Minna, in 2025.</p>
      @endif
      <p class="founder-name">Muhammed-Muzamil Abdulrahman</p>
      <p class="label">Founder / Scalar</p>
    </x-heading>
  </div>
  @if ($story)
    <div class="wide story">
      <h2 class="label">The story so far</h2>
      <ol>
        @foreach (config('scalar.founder_story') as $item)
          <li>
            <strong>{{ $item['year'] }}</strong>
            <h3>{{ $item['title'] }}</h3>
            <div>
              <p>{{ $item['text'] }}</p>
              @isset ($item['href'])
                <a class="text-link" href="{{ $item['href'] }}" target="_blank" rel="noopener noreferrer">{{ $item['link_text'] }} <x-arrow /></a>
              @endisset
            </div>
          </li>
        @endforeach
      </ol>
    </div>
  @endif
</section>
