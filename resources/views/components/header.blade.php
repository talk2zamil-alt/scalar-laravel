<header class="header">
  <div class="wide header-row">
    <a href="/" class="home-link"><x-logo /></a>
    <nav aria-label="Main">
      @foreach (config('scalar.nav') as $link)
        <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
      @endforeach
    </nav>
    <x-whatsapp-link class="button button-small">Chat</x-whatsapp-link>

    {{-- The menu that phones show instead of the row of links. --}}
    <details class="phone-menu">
      <summary aria-label="Menu">
        <svg viewBox="0 0 24 24" width="28" height="28" aria-hidden="true">
          <path class="when-closed" d="M3 6h18M3 12h18M3 18h18" />
          <path class="when-open" d="M5 5l14 14M19 5L5 19" />
        </svg>
      </summary>
      {{-- A tap on a link also closes the menu. --}}
      <nav aria-label="Phone menu" onclick="if (event.target.closest('a')) this.parentElement.open = false">
        <a href="/">Home</a>
        @foreach (config('scalar.nav') as $link)
          <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
        @endforeach
      </nav>
    </details>
  </div>
</header>
