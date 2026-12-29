<section class="wide hero">
  <h1>We build websites that take work off your hands.</h1>
  <div class="hero-row">
    <p class="lead">
      Scalar builds websites and automation for businesses across Nigeria.
      Your website can answer questions, take bookings and keep the records
      while you get on with your day. Websites cost {{ lcfirst(App\Models\Service::lowestPrice('websites')) }}.
    </p>
    <div class="buttons">
      <x-whatsapp-link>Get a price on WhatsApp</x-whatsapp-link>
      <a class="button button-line" href="/work">See the work</a>
    </div>
  </div>
  <ul class="ticks">
    <li>Price in writing first</li>
    <li>You test it before it goes live</li>
    <li>Your web address stays yours</li>
  </ul>
</section>

<section class="green">
  <div class="wide showcase">
    <div class="showcase-pictures">
      <x-browser address="spice-route-next.vercel.app">
        <img src="/images/spice-route-home.jpg" width="1920" height="1200" alt="Home page of the Spice Route Kitchen demo website">
      </x-browser>
      <img class="phone" src="/images/spice-route-chat.jpg" width="640" height="1385" alt="The AI assistant on a phone, preparing a table booking for four">
    </div>
    <x-phone-screens />
    <div class="showcase-text">
      <h2>Spice Route Kitchen</h2>
      <p>
        Our demo website for a restaurant that does not exist. It takes
        bookings, answers questions with an AI assistant and sends every
        booking to the owner's email and Google Sheet.
      </p>
      <div class="card-links">
        <a href="https://spice-route-next.vercel.app" target="_blank" rel="noopener noreferrer">Try it yourself</a>
        <x-whatsapp-link class="want" message="Hello Scalar, I want a website like Spice Route Kitchen.">Ask for one like this</x-whatsapp-link>
      </div>
    </div>
  </div>
</section>
