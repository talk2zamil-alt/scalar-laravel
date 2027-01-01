@props(['action', 'question'])

<form class="delete" method="post" action="{{ $action }}" onsubmit="return confirm(@js($question))">
  @csrf
  @method('delete')
  <p>You can’t undo this.</p>
  <button class="button button-danger">{{ $slot }}</button>
</form>
