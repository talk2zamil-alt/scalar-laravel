@php
  $screens = [
    'home' => ['Home page', "The demo restaurant's home page"],
    'menu' => ['Menu', 'The menu with prices in naira'],
    'chat' => ['AI assistant', 'The assistant suggesting two dishes under ₦8,000'],
    'book' => ['Booking', 'The booking form, filled in for four'],
  ];
@endphp

{{-- Phones only: one website picture, with buttons that switch it. --}}
<fieldset class="phone-screens" aria-label="Parts of the website">
  @foreach ($screens as $id => $screen)
    <input type="radio" name="screen" id="screen-{{ $id }}" @checked($loop->first)>
  @endforeach
  <x-browser address="spice-route-next.vercel.app">
    @foreach ($screens as $id => [$label, $alt])
      <img class="show-{{ $id }}" src="/images/screen-{{ $id }}.jpg" width="900" height="720" alt="{{ $alt }}">
    @endforeach
  </x-browser>
  <div class="chips">
    @foreach ($screens as $id => [$label, $alt])
      <label for="screen-{{ $id }}">{{ $label }}</label>
    @endforeach
  </div>
</fieldset>
