@props(['post'])

{{-- One post in a list. A post without a picture still looks finished. --}}
<article @class(['post-row', 'with-picture' => $post->picture])>
  <div>
    <h2><a href="/work/{{ $post->slug }}">{{ $post->title }}</a></h2>
    <p class="post-info">
      {{ $post->label }}, <time datetime="{{ $post->date->toDateString() }}">{{ $post->date->format('j F Y') }}</time>
    </p>
    <p>{{ $post->summary }}</p>
    <div class="card-links">
      <a href="/work/{{ $post->slug }}">Read more</a>
      <x-whatsapp-link class="want" message="Hello Scalar, I saw {{ $post->title }} and I want something like it.">Ask for one like this</x-whatsapp-link>
    </div>
  </div>
  @if ($post->picture)
    <img src="{{ $post->picture }}" alt="{{ $post->picture_text }}">
  @endif
</article>
