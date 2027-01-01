@props(['title', 'back' => null, 'backText' => null])

{{-- The top of a page: where you are, the title and the main button. --}}
<div class="head">
  <div>
    @if ($back)
      <a class="back" href="{{ $back }}"><x-admin.icon name="back" />{{ $backText }}</a>
    @endif
    <h1>{{ $title }}</h1>
  </div>
  {{ $slot }}
</div>
