@props(['post'])

{{-- A work post without a website to open. A post without a picture still looks finished. --}}
<article @class(['post-row', 'with-picture' => $post->picture])>
  <div>
    <h2><a href="/work/{{ $post->slug }}">{{ $post->title }}</a></h2>
    <p class="post-info">{{ $post->label }}</p>
    <p>{{ $post->summary }}</p>
  </div>
  @if ($post->picture)
    <img src="{{ $post->picture }}" alt="{{ $post->picture_text }}">
  @endif
</article>
