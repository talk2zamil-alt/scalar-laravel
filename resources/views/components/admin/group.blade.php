@props(['title', 'help' => null])

{{-- One part of a form: what it is about on the left, the boxes on the right. --}}
<section class="group">
  <div>
    <h2>{{ $title }}</h2>
    @if ($help)
      <p class="help">{{ $help }}</p>
    @endif
  </div>
  <div class="fields">{{ $slot }}</div>
</section>
