@props(['action', 'question'])

<form class="delete" method="post" action="{{ $action }}" onsubmit="return confirm(@js($question))">
  @csrf
  @method('delete')
  <button class="text danger">{{ $slot }}</button>
</form>
