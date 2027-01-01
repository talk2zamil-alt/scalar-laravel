<x-admin.layout title="Work posts">
  <x-admin.head title="Work posts">
    <a class="button" href="/admin/posts/create"><x-admin.icon name="plus" />Write a post</a>
  </x-admin.head>
  <ul class="posts">
    @forelse ($posts as $post)
      <li>
        <x-admin.thumb :post="$post" />
        <div>
          <h2><a href="/admin/posts/{{ $post->id }}/edit">{{ $post->title }}</a></h2>
          <p class="help">{{ $post->summary }}</p>
        </div>
        <time datetime="{{ $post->date->toDateString() }}">{{ $post->date->format('j M Y') }}</time>
        <x-admin.state :post="$post" />
        <x-admin.icon name="next" />
      </li>
    @empty
      <li>No posts yet.</li>
    @endforelse
  </ul>
</x-admin.layout>
