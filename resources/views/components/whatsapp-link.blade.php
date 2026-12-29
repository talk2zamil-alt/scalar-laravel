@props(['message' => 'Hello Scalar, I want a website for my business.'])

{{-- Your number is in the .env file, never in the code. --}}
<a {{ $attributes->class(['button' => ! $attributes->has('class')]) }}
  href="https://wa.me/{{ config('scalar.whatsapp') }}?text={{ rawurlencode($message) }}"
  target="_blank" rel="noopener noreferrer">
  <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
    <path
      d="M12 3a9 9 0 0 0-7.7 13.6L3 21l4.5-1.2A9 9 0 1 0 12 3Z"
      fill="none"
      stroke="currentColor"
      stroke-width="2"
      stroke-linejoin="round"
    />
    <path
      d="M9.3 7.6c-.3-.5-.9-.4-1.300 0-1.500 1.700-.2 4.400 1.600 6.100 1.900 1.800 4.500 2.800 6 1.300.5-.5.5-1 0-1.400l-1.500-1c-.4-.3-.8-.2-1.100.1l-.5.6c-1.200-.5-2.200-1.500-2.700-2.700l.6-.5c.3-.3.4-.7.1-1.100Z"
      fill="currentColor"
    />
  </svg>
  <span>{{ $slot }}</span>
</a>
