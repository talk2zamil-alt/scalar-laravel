@props(['message' => 'Hello Scalar, I want a website for my business.'])

{{-- Opens WhatsApp with the message typed already. Your number is in the .env file, never in the code. --}}
<a {{ $attributes->class(['button' => ! $attributes->has('class')]) }}
  href="https://wa.me/{{ config('scalar.whatsapp') }}?text={{ rawurlencode($message) }}"
  target="_blank" rel="noopener noreferrer">{{ $slot }}</a>
