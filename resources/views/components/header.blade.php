<header class="header">
  <div class="wide header-row">
    <a href="/" class="home-link"><x-logo /></a>
    <nav aria-label="Main">
      @foreach (config('scalar.nav') as $link)
        <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
      @endforeach
    </nav>
    <x-whatsapp-link class="button button-small">Get my price</x-whatsapp-link>
  </div>
</header>
