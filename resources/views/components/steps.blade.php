<section class="wide section" id="steps">
  <h2>Three easy steps</h2>
  <ol class="ruled three">
    @foreach (config('scalar.steps') as $step)
      <li>
        <h3>{{ $step['title'] }}</h3>
        <p>{{ $step['text'] }}</p>
      </li>
    @endforeach
  </ol>
</section>
