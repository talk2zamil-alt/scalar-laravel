@props(['post', 'number', 'heading' => 'h3'])

@php
  // The colour and the small words are in config/scalar.php. A new post gets the next colour.
  $card = config("scalar.work_cards.$post->slug", []);
  $colour = $card['colour'] ?? ['ink', 'blue', 'stone', 'clay'][($number - 1) % 4];
@endphp

{{-- One website we built: the first screen on a computer and on a phone. --}}
<li class="work">
  <a class="card card-{{ $colour }}" href="{{ $post->link }}" target="_blank" rel="noopener noreferrer" tabindex="-1" aria-hidden="true">
    <span class="card-top"><span>{{ $post->business ?? 'Website' }} / {{ sprintf('%02d', $number) }}</span><span class="tag">{{ $card['tag'] ?? 'Website' }}</span></span>
    <span class="screens">
      <img class="on-computer" src="{{ $post->firstScreen('computer') }}" width="1000" height="625" loading="lazy" alt="">
      <img class="on-phone" src="{{ $post->firstScreen('phone') }}" width="300" height="600" loading="lazy" alt="">
    </span>
    <span class="card-foot"><span>{{ $card['foot'] ?? '' }}</span><span>Open the site <x-arrow /></span></span>
  </a>
  <div class="work-text">
    <{{ $heading }}>{{ $post->title }}</{{ $heading }}>
    <p>{{ $post->summary }}</p>
    <p class="work-state">{{ $post->label }}</p>
    {{ $slot }}
    <a class="round" href="{{ $post->link }}" target="_blank" rel="noopener noreferrer" aria-label="Open {{ $post->title }}"><x-arrow /></a>
  </div>
</li>
