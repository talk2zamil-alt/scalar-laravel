<x-admin.layout :title="$post->exists ? $post->title : 'Write a post'">
  <a class="back" href="/admin/posts">All posts</a>
  <h1>{{ $post->exists ? $post->title : 'Write a post' }}</h1>
  {{-- "multipart" lets the form send a picture. --}}
  <form method="post" action="{{ $post->exists ? "/admin/posts/$post->id" : '/admin/posts' }}" enctype="multipart/form-data">
    @csrf
    @if ($post->exists)
      @method('put')
    @endif
    <x-admin.field name="title" label="Title" :value="$post->title" required />
    <x-admin.field name="label" label="Kind of work" help="For example Website" :value="$post->label" required />
    <x-admin.field name="date" label="Date" type="date" :value="$post->date?->toDateString()" required />
    <x-admin.field name="summary" label="Short summary" help="One or two sentences for the Work page and Google." :value="$post->summary" rows="3" required />
    <x-admin.field name="body" label="The story" help="Leave an empty line between paragraphs. Start a heading with ## and a list line with a dash." :value="$post->body" rows="16" required />
    @if ($post->picture)
      <img class="now" src="{{ $post->picture }}" alt="The picture this post has now">
    @endif
    <x-admin.field name="picture" :label="$post->picture ? 'Change the picture' : 'Picture'" type="file" accept="image/jpeg,image/png,image/webp" help="JPG, PNG or WebP, up to 2 MB." />
    <x-admin.field name="picture_text" label="What is in the picture" help="For people who cannot see it." :value="$post->picture_text" />
    <x-admin.field name="link" label="Address of the finished website" help="You can leave this empty. Start it with https://, or with / for a page on this website." :value="$post->link" />
    <x-admin.field name="link_text" label="Words on the button" help="For example Visit the website" :value="$post->link_text" />
    <fieldset>
      <legend>Pictures of the website</legend>
      <p class="help">Leave this empty if the work is not a website. With both long pictures and the address of the finished website, this work is also on the Home page.</p>
      <x-admin.field name="business" label="Kind of business" help="One or two words, for example Restaurant" :value="$post->business" />
      <x-admin.field name="computer_picture" label="Long picture of the website on a computer" type="file" accept="image/jpeg,image/png,image/webp" help="{{ $post->computer_picture ? 'There is one already. Choose a file only to change it.' : 'The whole page from top to bottom, 1280 wide. JPG, PNG or WebP, up to 2 MB.' }}" />
      <x-admin.field name="phone_picture" label="Long picture of the website on a phone" type="file" accept="image/jpeg,image/png,image/webp" help="{{ $post->phone_picture ? 'There is one already. Choose a file only to change it.' : 'The whole page from top to bottom, on a phone size. JPG, PNG or WebP, up to 2 MB.' }}" />
    </fieldset>
    <x-admin.check name="published" label="Show this post on the website" :checked="$post->published" />
    <button class="button">Save</button>
  </form>
  @if ($post->exists)
    <x-admin.delete action="/admin/posts/{{ $post->id }}" question="Delete this post?">Delete this post</x-admin.delete>
  @endif
</x-admin.layout>
