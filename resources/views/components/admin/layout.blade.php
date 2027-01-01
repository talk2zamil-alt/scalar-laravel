@props(['title'])

@php
  $links = [
    ['/admin', 'Overview', 'overview', request()->is('admin')],
    ['/admin/services', 'Services', 'services', request()->is('admin/services*', 'admin/prices*')],
    ['/admin/posts', 'Work posts', 'work', request()->is('admin/posts*')],
  ];
@endphp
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
  @auth
    <header class="side">
      <a class="home" href="/admin"><x-brand /></a>
      <nav aria-label="Dashboard">
        @foreach ($links as [$address, $name, $icon, $here])
          <a href="{{ $address }}" @if ($here) aria-current="page" @endif><x-admin.icon :name="$icon" />{{ $name }}</a>
        @endforeach
        <a href="/" target="_blank"><x-admin.icon name="website" />See website</a>
      </nav>
      <form method="post" action="/logout">
        @csrf
        <button><x-admin.icon name="logout" />Log out</button>
      </form>
    </header>
    <main>
      @if (session('saved'))
        <p class="saved" role="status">{{ session('saved') }}</p>
      @endif
      @if ($errors->any())
        <p class="wrong" role="alert">Not saved yet. Please check the lines in red.</p>
      @endif
      {{ $slot }}
    </main>
  @else
    {{ $slot }}
  @endauth
</body>
</html>
