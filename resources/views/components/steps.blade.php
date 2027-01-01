<section class="sand-light" id="how">
  <div class="wide section split">
    <x-heading label="05 / How it works" title="You talk." accent="We build.">
      <p class="lead">
        You don’t need to know anything about computers. Tell us about your
        business in plain words, and we do the technical part.
      </p>
      <x-whatsapp-link class="text-link">Tell us what you sell <x-arrow /></x-whatsapp-link>
    </x-heading>
    <ol class="rows rows-plain">
      @foreach (config('scalar.steps') as $step)
        <li>
          <span class="number">0{{ $loop->iteration }}</span>
          <div>
            <h3>{{ $step['title'] }}</h3>
            <p>{{ $step['text'] }}</p>
          </div>
          <span class="go"><x-arrow :to="$loop->last ? 'out' : 'next'" /></span>
        </li>
      @endforeach
    </ol>
  </div>
</section>
