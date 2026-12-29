<div class="soft">
  <section class="wide section">
    <h2>How we work with you</h2>
    <ol class="ruled four steps">
      @foreach (config('scalar.steps') as $step)
        <li>
          <h3>{{ $step['title'] }}</h3>
          <p>{{ $step['text'] }}</p>
        </li>
      @endforeach
    </ol>
  </section>
</div>
