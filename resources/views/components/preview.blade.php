@props(['post'])

{{--
  One website on a computer and a phone. The two long pictures move by
  themselves, and the round button stops them.
--}}
<div class="preview" data-preview>
  <div class="preview-computer">
    <img src="{{ $post->computer_picture }}" alt="{{ $post->title }} on a computer">
  </div>
  <div class="preview-phone">
    <img src="{{ $post->phone_picture }}" alt="{{ $post->title }} on a phone">
  </div>
  <button type="button" data-pause aria-label="Stop the moving pictures">
    <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
      <path class="when-moving" d="M8 5v14M16 5v14" />
      <path class="when-paused" d="M7 4l13 8-13 8Z" />
    </svg>
  </button>
</div>

@once
  <script src="/js/preview.js?v={{ filemtime(public_path('js/preview.js')) }}" defer></script>
@endonce
