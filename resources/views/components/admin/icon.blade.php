@props(['name'])

@php
  $paths = [
    'overview' => 'M4 4h7v7H4zM13 4h7v4h-7zM13 10h7v10h-7zM4 13h7v7H4z',
    'services' => 'M4 5h16M4 12h16M4 19h10',
    'work' => 'M3 5h18v14H3zM3 9h18',
    'website' => 'M6 18 18 6M8 6h10v10',
    'logout' => 'M14 4h6v16h-6M4 12h11M11 8l4 4-4 4',
    'plus' => 'M12 5v14M5 12h14',
    'next' => 'm9 5 7 7-7 7',
    'back' => 'm15 5-7 7 7 7',
  ];
@endphp
<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $paths[$name] }}" /></svg>
