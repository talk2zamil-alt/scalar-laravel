@props(['address' => null])

{{-- A website picture inside a simple browser window. --}}
<div class="browser">
  <div class="browser-bar">
    <i></i><i></i><i></i>
    @if ($address)
      <span>{{ $address }}</span>
    @endif
  </div>
  {{ $slot }}
</div>
