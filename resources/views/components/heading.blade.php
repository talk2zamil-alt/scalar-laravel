@props(['label', 'title', 'accent' => null])

{{-- The top of a section: a small label, a big title in two colours and a few words. --}}
<div class="heading">
  <p class="label">{{ $label }}</p>
  <h2>{{ $title }} @if ($accent)<em>{{ $accent }}</em>@endif</h2>
  {{ $slot }}
</div>
