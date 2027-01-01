<div class="top-line" role="complementary" aria-label="About this website">
  <span>Scalar</span><i>/</i><span>Websites for Nigerian businesses</span>
</div>
<header class="header">
  <div class="wide header-row">
    <a class="home-link" href="/"><x-brand /></a>
    <nav class="links" aria-label="Main">
      @foreach (config('scalar.nav') as $link)
        <a href="{{ $link['href'] }}" @if (request()->is(ltrim($link['href'], '/').'*')) aria-current="page" @endif>{{ $link['label'] }}</a>
      @endforeach
      <x-whatsapp-link class="links-price">Get my price</x-whatsapp-link>
    </nav>
    {{-- public/js/site.js shows this button and opens the phone menu. --}}
    <button class="burger" type="button" aria-expanded="false" aria-controls="menu" aria-label="Menu" hidden><i></i><i></i></button>
  </div>
</header>
<nav class="menu" id="menu" aria-label="Phone menu" hidden>
  @foreach ([...config('scalar.nav'), ['href' => '/services#questions', 'label' => 'Questions']] as $link)
    <a class="menu-link" href="{{ $link['href'] }}"><span class="number">0{{ $loop->iteration }}</span>{{ $link['label'] }}</a>
  @endforeach
  <x-whatsapp-link>Get my price <x-arrow /></x-whatsapp-link>
</nav>
