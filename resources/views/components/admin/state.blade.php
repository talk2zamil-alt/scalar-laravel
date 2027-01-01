@props(['post'])

<span @class(['state', 'state-on' => $post->published])>{{ $post->published ? 'Published' : 'Draft' }}</span>
