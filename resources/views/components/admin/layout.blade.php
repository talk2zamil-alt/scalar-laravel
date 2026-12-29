@props(['title'])
{{-- The frame around every dashboard page. --}}
<!DOCTYPE html>
<html lang="en-NG">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>{{ $title }} | Scalar dashboard</title>
  <link rel="icon" href="/icon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="/css/admin.css?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
  <header class="bar">
    <a class="brand" href="/admin/services"><x-logo /></a>
    @auth
      <nav aria-label="Dashboard">
        <a href="/admin/services" @if (request()->is('admin/services*', 'admin/prices*')) aria-current="page" @endif>Services and prices</a>
        <a href="/admin/posts" @if (request()->is('admin/posts*')) aria-current="page" @endif>Work posts</a>
        <a href="/" target="_blank">See the website</a>
      </nav>
      <form method="post" action="/logout">
        @csrf
        <button class="text">Log out</button>
      </form>
    @endauth
  </header>
  <main>
    @if (session('saved'))
      <p class="saved" role="status">{{ session('saved') }}</p>
    @endif
    @if ($errors->any() && auth()->check())
      <p class="error" role="alert">Not saved yet. Please check the lines in red.</p>
    @endif
    @if (auth()->check() && app()->isLocal())
      <p class="help local">
        This dashboard is on your computer. To put your changes on
        {{ config('scalar.site') }}, run <code>php artisan site:save</code>, then commit
        and sync.
      </p>
    @endif
    {{ $slot }}
  </main>
</body>
</html>
