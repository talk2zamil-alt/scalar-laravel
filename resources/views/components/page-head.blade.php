@props(['label', 'title', 'accent' => null])

{{-- The dark top of every page except Home. The accent is the green part of the title. --}}
<section class="dark page-head">
  <div class="wide">
    <p class="label dot">{{ $label }}</p>
    <h1>{{ $title }} @if ($accent)<em>{{ $accent }}</em>@endif</h1>
    {{ $slot }}
  </div>
</section>
