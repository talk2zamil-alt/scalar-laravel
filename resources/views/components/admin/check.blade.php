@props(['name', 'label', 'checked' => false])

{{-- A box to tick. The hidden line sends "0" when it is not ticked. --}}
<div class="field">
  <input type="hidden" name="{{ $name }}" value="0">
  <label class="check">
    <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked))>
    {{ $label }}
  </label>
</div>
