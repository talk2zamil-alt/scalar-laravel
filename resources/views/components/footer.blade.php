{{-- "Tell us about your business" and the footer. Shown on every page. --}}
<section class="mint" id="contact" aria-labelledby="contact-title">
  <div class="wide section contact">
    <div>
      <h2 id="contact-title">Tell us about your business.</h2>
      <p class="lead">One message is enough. It costs nothing to ask.</p>
      <x-whatsapp-link class="button button-ink button-big">Message us on WhatsApp</x-whatsapp-link>
      <p>Or email <a href="mailto:{{ config('scalar.email') }}">{{ config('scalar.email') }}</a></p>
    </div>
    <img src="/images/shop-open.webp" width="1077" height="822" loading="lazy" alt="The same shop in the morning, open for business">
  </div>
</section>
<footer class="green footer">
  <div class="wide">
    <nav aria-label="Pages">
      <a href="/">Home</a>
      @foreach (config('scalar.nav') as $link)
        <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
      @endforeach
      <a href="{{ config('scalar.instagram') }}" target="_blank" rel="noopener noreferrer">Instagram</a>
    </nav>
    <p>Scalar. Websites and automation for Nigerian businesses.</p>
  </div>
</footer>
