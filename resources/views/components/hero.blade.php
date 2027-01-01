@php
  // Visitors in each hour from 10 PM to 6 AM. Only an example, and the page says so.
  $hours = [34, 62, 44, 26, 18, 12, 22, 52, 88];
@endphp

{{-- The first screen: the shop is closed, the website still takes orders. --}}
<section class="dark">
  <div class="wide hero">
    <div>
      <p class="label dot">We build websites for business owners</p>
      <h1>Your shop closes. Your website <em>keeps taking orders.</em></h1>
      <p class="lead">
        We build websites that answer your customers, take their orders and
        send each one to you, even while you sleep.
      </p>
      <x-whatsapp-link>Get my price <x-arrow /></x-whatsapp-link>
      <a class="text-link" href="#work">See what we have built <x-arrow to="down" /></a>
      <p class="promise">Your exact price in writing, before you pay anything.</p>
    </div>

    <figure class="figure">
      <figcaption class="label"><span>Fig. 01</span><span>The morning after</span><span>Example</span></figcaption>
      <div class="window">
        <div class="window-bar"><span class="window-dots"><i></i><i></i><i></i></span><span>your shop / last night</span><span class="window-open">Open</span></div>
        <div class="window-body">
          <div class="rail">
            <x-mark />
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 11 12 4l8 7v9H4z" /></svg>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 8h14l-1 12H6zM9 8a3 3 0 0 1 6 0" /></svg>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16v14H4zM4 10h16M8 3v4M16 3v4" /></svg>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v11H10l-5 4v-4H4z" /></svg>
          </div>
          <div class="panel">
            <p class="label">10 PM to 6 AM</p>
            <p class="panel-title">Good morning.<br>You sold while you slept.</p>
            <span class="label panel-stamp">While<br>you slept</span>
            <div class="counts">
              <div><small>Orders</small><b>7</b><i></i></div>
              <div><small>Bookings</small><b>3</b><i></i></div>
              <div><small>Replies</small><b>18</b><i></i></div>
            </div>
            <div class="panel-row">
              <div class="chart">
                <p>Visitors by hour</p>
                <div class="bars">
                  @foreach ($hours as $height)
                    <i style="height: {{ $height }}%"></i>
                  @endforeach
                </div>
                <p class="chart-hours"><span>10 PM</span><span>2 AM</span><span>6 AM</span></p>
              </div>
              <div class="sent"><x-whatsapp-icon /><b>Sent to your WhatsApp.</b><small>Every order, as it comes in.</small></div>
            </div>
          </div>
        </div>
        <div class="label window-foot"><span>Example numbers</span><span>Nigeria</span></div>
        <span class="label seal">Open<br>all night<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 14.500A8 8 0 1 1 9.500 5a6.500 6.500 0 0 0 9.500 9.500z" /></svg></span>
      </div>
    </figure>

    <div class="label hero-end"><span>01 / Welcome</span><a href="#work">Scroll to look around <x-arrow to="down" /></a></div>
  </div>
</section>
