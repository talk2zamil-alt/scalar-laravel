@props(['service'])

{{-- The small drawing of a service. A new service gets a plain square. --}}
<span class="icon">
  <svg viewBox="0 0 24 24" aria-hidden="true">
    @switch ($service->slug)
      @case ('websites')
        <rect x="3" y="4" width="18" height="16" /><path d="M3 9h18M7 6.5h.01" />
        @break
      @case ('automation')
        <path d="M4 5h16v11H10l-5 4v-4H4zM8 9h8M8 12h5" />
        @break
      @case ('google-profile')
        <path d="M12 21s7-6.2 7-11.5a7 7 0 0 0-14 0C5 14.8 12 21 12 21z" /><circle cx="12" cy="9.5" r="2.5" />
        @break
      @case ('video')
        <rect x="6" y="3" width="12" height="18" /><path d="m10.500 9 4 3-4 3z" />
        @break
      @case ('meta-ads')
        <path d="M4 10v4h4l9 5V5l-9 5zM20 9v6" />
        @break
      @case ('google-ads')
        <circle cx="10.5" cy="10.5" r="6.5" /><path d="m15.500 15.500 5 5" />
        @break
      @default
        <rect x="5" y="5" width="14" height="14" />
    @endswitch
  </svg>
</span>
