@php($pictures = 'image/jpeg,image/png,image/webp')

<x-admin.layout :title="$post->exists ? $post->title : 'Write a post'">
  <x-admin.head :title="$post->exists ? $post->title : 'Write a post'" back="/admin/posts" back-text="Work posts">
    @if ($post->exists)
      <x-admin.state :post="$post" />
    @endif
  </x-admin.head>
  {{-- "multipart" lets the form send a picture. --}}
  <form method="post" action="{{ $post->exists ? "/admin/posts/$post->id" : '/admin/posts' }}" enctype="multipart/form-data">
    @csrf
    @if ($post->exists)
      @method('put')
    @endif
    <x-admin.group title="Show it or hide it" help="A draft stays on this computer. Visitors can’t see it.">
      <x-admin.check name="published" label="Show this post on the website" :checked="$post->published" />
    </x-admin.group>
    <x-admin.group title="The story">
      <x-admin.field name="title" label="Title" :value="$post->title" required />
      <div class="two">
        <x-admin.field name="label" label="Kind of work" help="For example Website" :value="$post->label" required />
        <x-admin.field name="date" label="Date" help="The newest comes first." type="date" :value="$post->date?->toDateString()" required />
      </div>
      <x-admin.field name="summary" label="Short summary" help="One or two sentences for the Work page and Google." :value="$post->summary" rows="3" required />
      <x-admin.field name="body" label="The whole story" help="Leave an empty line between paragraphs. Start a heading with ## and a list line with a dash." :value="$post->body" rows="16" required />
    </x-admin.group>
    <x-admin.group title="Main picture" help="People see it when the link is shared. JPG, PNG or WebP, up to 2 MB.">
      @if ($post->picture)
        <img class="now" src="{{ $post->picture }}" alt="The picture this post has now">
      @endif
      <x-admin.field name="picture" :label="$post->picture ? 'Change the picture' : 'Picture'" type="file" :accept="$pictures" />
      <x-admin.field name="picture_text" label="What is in the picture" help="For people who cannot see it." :value="$post->picture_text" />
    </x-admin.group>
    <x-admin.group title="The finished website" help="Leave this empty if the work is not a website. With the address and both long pictures, this work is also on Home.">
      <x-admin.field name="link" label="Address" help="Start it with https://, or with / for a page on this website." :value="$post->link" />
      <div class="two">
        <x-admin.field name="link_text" label="Words on the button" help="For example Visit the website" :value="$post->link_text" />
        <x-admin.field name="business" label="Kind of business" help="For example Restaurant" :value="$post->business" />
      </div>
      <x-admin.field name="computer_picture" label="Long picture on a computer" type="file" :accept="$pictures" help="{{ $post->computer_picture ? 'There is one already. Choose a file only to change it.' : 'The whole page from top to bottom, 1280 wide.' }}" />
      <x-admin.field name="phone_picture" label="Long picture on a phone" type="file" :accept="$pictures" help="{{ $post->phone_picture ? 'There is one already. Choose a file only to change it.' : 'The whole page from top to bottom, on a phone size.' }}" />
    </x-admin.group>
    <x-admin.save back="/admin/posts" />
  </form>
  @if ($post->exists)
    <x-admin.delete action="/admin/posts/{{ $post->id }}" question="Delete this post?">Delete this post</x-admin.delete>
  @endif
</x-admin.layout>
