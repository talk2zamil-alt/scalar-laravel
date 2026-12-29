{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach (['/', '/services', '/work', '/about'] as $page)
  <url><loc>{{ url($page) }}</loc></url>
@endforeach
@foreach ($posts as $post)
  <url><loc>{{ url("/work/$post->slug") }}</loc><lastmod>{{ $post->updated_at->toDateString() }}</lastmod></url>
@endforeach
</urlset>
