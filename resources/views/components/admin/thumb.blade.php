@props(['post'])

{{-- The small picture of a work post. A post without one gets its first letter. --}}
<span class="thumb">
  @if ($post->computer_picture || $post->picture)
    <img src="{{ $post->computer_picture ? $post->firstScreen('computer') : $post->picture }}" alt="" loading="lazy">
  @else
    {{ mb_substr($post->title, 0, 1) }}
  @endif
</span>
