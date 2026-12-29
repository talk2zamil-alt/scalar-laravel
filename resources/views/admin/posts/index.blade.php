<x-admin.layout title="Work posts">
  <div class="head">
    <h1>Work posts</h1>
    <a class="button" href="/admin/posts/create">Write a post</a>
  </div>
  <ul class="rows">
    @forelse ($posts as $post)
      <li>
        <a href="/admin/posts/{{ $post->id }}/edit">{{ $post->title }}</a>
        <strong>{{ $post->published ? 'On the website' : 'Draft' }}</strong>
      </li>
    @empty
      <li>No posts yet.</li>
    @endforelse
  </ul>
</x-admin.layout>
