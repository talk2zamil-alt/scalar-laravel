@props(['label' => 'Get your price'])

{{-- "What do you sell?" and the footer. Shown on every page. --}}
<section class="contact" id="contact" aria-label="Get your price">
  <x-mark class="contact-lines" />
  <div class="wide section split">
    <x-heading :label="$label" title="What do you sell?" accent="Let’s put it online.">
      <p class="lead">
        Send one message about your business. We reply with questions, then a
        plan and your exact price in writing.
      </p>
    </x-heading>
    <div class="ways">
      <x-whatsapp-link class="way"><span><small class="label">WhatsApp / fastest</small><b>Send us a message</b></span><x-arrow /></x-whatsapp-link>
      <a class="way" href="mailto:{{ config('scalar.email') }}"><span><small class="label">Email</small><b>{{ config('scalar.email') }}</b></span><x-arrow /></a>
      <a class="way" href="{{ config('scalar.instagram') }}" target="_blank" rel="noopener noreferrer"><span><small class="label">Instagram</small><b>@scalar_ng</b></span><x-arrow /></a>
      <p class="label">You pay nothing to ask.<br>Based in Nigeria. We work with businesses across Nigeria.</p>
    </div>
  </div>
</section>
<footer class="footer">
  <div class="wide">
    <div class="footer-top">
      <a class="home-link" href="/"><x-brand /></a>
      <a class="label footer-up" href="#top">Back to top <x-arrow to="up" /></a>
    </div>

    {{-- public/js/site.js writes the time in Nigeria here, and changes the words at night. --}}
    <p class="label footer-time"><i></i><span data-time>Open now in Nigeria</span></p>
    <p class="footer-big"><span data-shops>Shops will close tonight.</span> <em data-page>This page will stay open.</em></p>

    <div class="footer-columns">
      <div>
        <h2 class="label">Look around</h2>
        @foreach (config('scalar.nav') as $link)
          <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
        @endforeach
      </div>
      <div>
        <h2 class="label">What we make</h2>
        @foreach (App\Models\Service::inOrder()->where('extra', false) as $service)
          <a href="/services#{{ $service->slug }}">{{ $service->title }}</a>
        @endforeach
      </div>
      <div class="footer-promise">
        <h2 class="label">Our promise</h2>
        <p>The price comes first, in writing. Your web address is in your name, and it stays with you.</p>
      </div>
    </div>
    <div class="label footer-end">
      <span>© {{ date('Y') }} Scalar</span>
      <span>Founded by M. Abdulrahman</span>
      <span>Designed and built by Scalar, in Nigeria</span>
    </div>
  </div>
</footer>
<aside aria-label="WhatsApp">
  <x-whatsapp-link class="float" aria-label="Message Scalar on WhatsApp"><x-whatsapp-icon /></x-whatsapp-link>
</aside>
