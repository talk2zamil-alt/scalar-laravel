{{-- The big "contact us" band and the footer. Shown on every page. --}}
<footer class="green footer">
  <div class="wide">
    <div class="contact">
      <div>
        <h2>Tell us what slows your business down. We will send you a plan.</h2>
        <p class="lead">Send a message and you get a written plan and price before you pay anything.</p>
        <div class="buttons">
          <x-whatsapp-link class="button button-white">Get a price on WhatsApp</x-whatsapp-link>
          <a class="button button-line-white" href="mailto:{{ config('scalar.email') }}">Send an email</a>
        </div>
      </div>
      <dl class="contact-card">
        <div>
          <dt>Put in your message</dt>
          <dd>What you do, where you are and what you still do by hand</dd>
        </div>
        <div>
          <dt>Email</dt>
          <dd>{{ config('scalar.email') }}</dd>
        </div>
        <div>
          <dt>Where we work</dt>
          <dd>Across Nigeria</dd>
        </div>
      </dl>
    </div>
    <div class="footer-row">
      <x-logo />
      <nav aria-label="Pages">
        <strong>Pages</strong>
        @foreach (config('scalar.nav') as $link)
          <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
        @endforeach
      </nav>
      <nav aria-label="Get in touch">
        <strong>Get in touch</strong>
        <a href="https://wa.me/{{ config('scalar.whatsapp') }}?text=Hello%20Scalar" target="_blank" rel="noopener noreferrer">WhatsApp</a>
        <a href="mailto:{{ config('scalar.email') }}">Email</a>
        <a href="{{ config('scalar.instagram') }}" target="_blank" rel="noopener noreferrer">Instagram</a>
      </nav>
      <p>Websites and automation for Nigerian businesses</p>
    </div>
  </div>
</footer>
