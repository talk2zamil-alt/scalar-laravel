@props([
  'title' => null,
  'description' => 'Scalar builds websites for businesses across Nigeria that answer customers, take orders and bookings, and send each one to you, even while you sleep.',
  'picture' => '/images/share.jpg',
  'google' => true, // false keeps a page out of Google
  'contact' => 'Get your price', // the small label above "What do you sell?"
])
{{-- The frame around every page of the website. --}}
<!DOCTYPE html>
<html lang="en-NG">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ? "$title | Scalar" : 'Scalar | Websites and automation for businesses in Nigeria' }}</title>
  <meta name="description" content="{{ $description }}">
  <meta name="theme-color" content="#f5f3ec">
  @if ($google)
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:url" content="{{ url()->current() }}">
  @else
    <meta name="robots" content="noindex">
  @endif
  <link rel="icon" href="/icon.svg" type="image/svg+xml">
  <link rel="apple-touch-icon" href="/apple-icon.png">
  <link rel="preload" href="/fonts/familjen-grotesk.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="/fonts/schibsted-grotesk.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="/css/site.css?v={{ filemtime(public_path('css/site.css')) }}">
  <script src="/js/site.js?v={{ filemtime(public_path('js/site.js')) }}" defer></script>

  {{-- What people see when the link is shared on WhatsApp or Instagram. --}}
  <meta property="og:site_name" content="Scalar">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_NG">
  <meta property="og:title" content="{{ $title ?? 'Scalar | Websites and automation for businesses in Nigeria' }}">
  <meta property="og:description" content="{{ $description }}">
  <meta property="og:image" content="{{ url($picture) }}">
  <meta name="twitter:card" content="summary_large_image">
</head>
<body id="top">
  {{-- Tells Google who Scalar is. --}}
  <script type="application/ld+json">
    {!! json_encode([
      '@'.'context' => 'https://schema.org',
      '@type' => 'Organization',
      'name' => 'Scalar',
      'url' => config('scalar.site'),
      'logo' => config('scalar.site').'/apple-icon.png',
      'email' => config('scalar.email'),
      'foundingDate' => '2026',
      'founder' => ['@type' => 'Person', 'name' => 'Muhammed-Muzamil Abdulrahman'],
      'areaServed' => ['@type' => 'Country', 'name' => 'Nigeria'],
      'sameAs' => [config('scalar.instagram')],
    ], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
  </script>
  <a class="skip" href="#main">Skip to content</a>
  <x-header />
  <main id="main">{{ $slot }}</main>
  <x-footer :label="$contact" />
</body>
</html>
