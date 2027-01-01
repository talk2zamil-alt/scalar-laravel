<x-layout :title="$post->title" :description="$post->summary" :picture="$post->picture ?? '/images/share.jpg'">
  <article>
    <x-page-head label="Our work" :title="$post->title">
      <p class="lead">{{ $post->summary }}</p>
      @if ($post->link)
        <a class="button" href="{{ $post->link }}" target="_blank" rel="noopener noreferrer">{{ $post->link_text ?? 'Open the website' }} <x-arrow /></a>
      @endif
      <p class="promise">{{ $post->business ? "$post->business. $post->label" : $post->label }}</p>
    </x-page-head>

    @if ($post->hasPreview() || $post->picture)
      <div class="stage stage-{{ config("scalar.work_cards.$post->slug.colour", 'stone') }}">
        <div class="wide">
          @if ($post->hasPreview())
            <x-preview :post="$post" />
          @else
            <img class="post-picture" src="{{ $post->picture }}" alt="{{ $post->picture_text }}">
          @endif
        </div>
      </div>
    @endif

    <div class="cream">
      <div class="wide section post">
        <div class="post-side">
          <p class="label"><time datetime="{{ $post->date->toDateString() }}">{{ $post->date->format('j F Y') }}</time></p>
          <p>Want something like this for your business?</p>
          <x-whatsapp-link message="Hello Scalar, I want a website like {{ $post->title }}.">Ask for one like this <x-arrow /></x-whatsapp-link>
          <a class="text-link" href="/work">All our work <x-arrow to="next" /></a>
        </div>
        <div class="post-text">{{ $post->html() }}</div>
      </div>
    </div>
  </article>
</x-layout>
