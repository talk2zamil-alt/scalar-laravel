@props(['service'])

{{-- The 3D picture of a service: public/images/do-SLUG.webp, if there is one. --}}
@if (file_exists(public_path("images/do-$service->slug.webp")))
  <img src="/images/do-{{ $service->slug }}.webp" loading="lazy" alt="">
@endif
