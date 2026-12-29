@props(['posts', 'details' => false])

{{--
  Your work on a computer and a phone, side by side.
  The pictures scroll by themselves. "Open preview" shows the real website.
  A new website appears here when its post has both long pictures and a link.
--}}
<div class="preview" data-preview>
  @if (count($posts) > 1)
    <div class="chips" role="group" aria-label="Choose a kind of business">
      @foreach ($posts as $post)
        <button type="button" data-pick aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $post->business ?? $post->title }}</button>
      @endforeach
    </div>
  @endif

  @foreach ($posts as $post)
    <div class="preview-item" data-item @if (! $loop->first) hidden @endif
      data-title="{{ $post->title }}" data-about="{{ $post->label }}" data-link="{{ $post->link }}">
      <div class="preview-stage">
        <div class="browser">
          <div class="browser-bar">
            <i></i><i></i><i></i>
            <span>{{ parse_url($post->link, PHP_URL_HOST) ?? parse_url(config('scalar.site'), PHP_URL_HOST).rtrim($post->link, '/') }}</span>
            <button type="button" data-pause aria-label="Stop the moving pictures">
              <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
                <path class="when-moving" d="M8 5v14M16 5v14" />
                <path class="when-paused" d="M7 4l13 8-13 8Z" />
              </svg>
            </button>
          </div>
          <div class="preview-window">
            <img src="{{ $post->computer_picture }}" alt="{{ $post->title }} on a computer" @if (! $loop->first) loading="lazy" @endif>
          </div>
        </div>
        <div class="preview-phone">
          <div class="preview-window">
            <img src="{{ $post->phone_picture }}" alt="{{ $post->title }} on a phone" @if (! $loop->first) loading="lazy" @endif>
          </div>
        </div>
      </div>
      <div class="preview-row">
        <p>One website that fits a computer and a phone.</p>
        <a @class(['button', 'button-white' => $details]) data-open href="{{ $post->link }}" target="_blank" rel="noopener noreferrer">Open preview</a>
      </div>
      @if ($details)
        <div class="showcase-text">
          <h2>{{ $post->title }}</h2>
          <p><strong>{{ $post->label }}.</strong> {{ $post->summary }}</p>
          <div class="card-links">
            <a href="/work/{{ $post->slug }}">See how we built it</a>
            <x-whatsapp-link class="want" message="Hello Scalar, I want a website like {{ $post->title }}.">Ask for one like this</x-whatsapp-link>
          </div>
        </div>
      @endif
    </div>
  @endforeach

  <dialog class="preview-full" aria-labelledby="preview-title">
    <div class="preview-top">
      <div class="preview-name">
        <h2 id="preview-title"></h2>
        <p data-about></p>
      </div>
      <x-whatsapp-link class="button button-small" data-ask>Ask for one like this</x-whatsapp-link>
      <button type="button" class="preview-close" data-close aria-label="Close the preview">
        <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19" /></svg>
      </button>
    </div>
    <div class="preview-screen"><p>Opening the website. If nothing appears, use "New tab".</p></div>
    <div class="preview-bottom">
      @if (count($posts) > 1)
        <button type="button" data-step="-1" aria-label="Previous website">&lsaquo;</button>
        <span data-count></span>
        <button type="button" data-step="1" aria-label="Next website">&rsaquo;</button>
      @endif
      <div class="preview-sizes" role="group" aria-label="Screen size">
        <button type="button" data-size="phone">Phone</button>
        <button type="button" data-size="computer">Computer</button>
      </div>
      <a class="preview-new" data-new target="_blank" rel="noopener noreferrer">New tab</a>
    </div>
  </dialog>
</div>

@once
  <script src="/js/preview.js?v={{ filemtime(public_path('js/preview.js')) }}" defer></script>
@endonce
