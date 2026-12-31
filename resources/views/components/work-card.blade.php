@props(['post', 'heading' => 'h3'])

{{-- One website we built: the first screen on a computer and on a phone. --}}
<li>
  <a class="work-link" href="{{ $post->link }}" target="_blank" rel="noopener noreferrer">
    <span class="work-pictures">
      <img class="on-computer" src="{{ $post->firstScreen('computer') }}" width="1000" height="625" loading="lazy" alt="">
      <img class="on-phone" src="{{ $post->firstScreen('phone') }}" width="300" height="600" loading="lazy" alt="">
    </span>
    <{{ $heading }}>{{ $post->title }}</{{ $heading }}>
  </a>
  <p>{{ $post->summary }}</p>
  <small>{{ $post->label }}</small>
  {{ $slot }}
</li>
