<x-layout :title="$post->title" :description="$post->summary" :picture="$post->picture ?? '/images/share.jpg'">
  <article class="wide section page-top post">
    <a class="more back" href="/work">All our work</a>
    <h1>{{ $post->title }}</h1>
    <p class="lead">{{ $post->summary }}</p>
    <p class="post-info">
      {{ $post->business ? "$post->business. $post->label" : $post->label }}, <time datetime="{{ $post->date->toDateString() }}">{{ $post->date->format('j F Y') }}</time>
    </p>
    @if ($post->hasPreview())
      <x-preview :post="$post" />
    @elseif ($post->picture)
      <img class="post-picture" src="{{ $post->picture }}" alt="{{ $post->picture_text }}">
    @endif
    @if ($post->link)
      <a class="button button-big" href="{{ $post->link }}" target="_blank" rel="noopener noreferrer">{{ $post->link_text ?? 'Open the website' }}</a>
    @endif
    <div class="post-text">{{ $post->html() }}</div>
    <x-whatsapp-link class="button button-ink" message="Hello Scalar, I want a website like {{ $post->title }}.">Ask for one like this</x-whatsapp-link>
  </article>
</x-layout>
