<x-layout :title="$post->title" :description="$post->summary" :picture="$post->picture ?? '/images/share.jpg'">
  <article class="wide section page-top post">
    <a class="back" href="/work">All work</a>
    <h1>{{ $post->title }}</h1>
    <p class="post-info">
      {{ $post->label }}, <time datetime="{{ $post->date->toDateString() }}">{{ $post->date->format('j F Y') }}</time>
    </p>
    @if ($post->hasPreview())
      <x-preview :posts="[$post]" />
    @elseif ($post->picture)
      <img class="post-picture" src="{{ $post->picture }}" alt="{{ $post->picture_text }}">
    @endif
    <div class="post-text">{{ $post->html() }}</div>
    @if ($post->link)
      <a class="button" href="{{ $post->link }}" target="_blank" rel="noopener noreferrer">{{ $post->link_text ?? 'Visit the website' }}</a>
    @endif
  </article>
</x-layout>
