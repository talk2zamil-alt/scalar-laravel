@php
  // :websites and :video in the answers become the lowest price from the database.
  $prices = [
    'websites' => lcfirst(App\Models\Service::lowestPrice('websites')),
    'video' => lcfirst(App\Models\Service::lowestPrice('video')),
  ];
@endphp

<section class="wide section questions" id="questions">
  <h2>Good to know before you start</h2>
  <div>
    @foreach (config('scalar.questions') as $item)
      <details>
        <summary>{{ $item['question'] }}</summary>
        <p>{{ __($item['answer'], $prices) }}</p>
      </details>
    @endforeach
  </div>
</section>
