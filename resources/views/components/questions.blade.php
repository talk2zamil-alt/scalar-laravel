@props(['label' => 'Questions', 'limit' => null])

@php
  // :websites and :video in the answers become the lowest price from the database.
  $prices = [
    'websites' => lcfirst(App\Models\Service::lowestPrice('websites')),
    'video' => lcfirst(App\Models\Service::lowestPrice('video')),
  ];
@endphp

<section class="sand" id="questions">
  <div class="wide section split">
    <x-heading :label="$label" title="Ask before" accent="you pay.">
      <p class="lead">Straight answers to what business owners want to know first.</p>
      @if ($limit)
        <a class="text-link" href="/services#questions">See all the questions <x-arrow /></a>
      @endif
    </x-heading>
    <div class="questions">
      @foreach (array_slice(config('scalar.questions'), 0, $limit) as $item)
        <details @if ($loop->first) open @endif>
          <summary>
            <span class="number">0{{ $loop->iteration }}</span>
            <span class="question">{{ $item['question'] }}</span>
            <span class="plus" aria-hidden="true"></span>
          </summary>
          <p>{{ __($item['answer'], $prices) }}</p>
        </details>
      @endforeach
    </div>
  </div>
</section>
