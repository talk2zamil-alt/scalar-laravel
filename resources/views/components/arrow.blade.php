@props(['to' => 'out'])

@php
  $paths = [
    'out' => 'M6 18 18 6M8 6h10v10',
    'down' => 'M12 4v16M5 13l7 7 7-7',
    'up' => 'M12 20V4M5 11l7-7 7 7',
    'next' => 'M3 12h18M14 5l7 7-7 7',
  ];
@endphp
<svg class="arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $paths[$to] }}" /></svg>
