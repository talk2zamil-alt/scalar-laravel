@props(['name', 'label', 'checked' => false])

{{-- A switch. The hidden line sends "0" when it is off. --}}
<div class="field">
  <input type="hidden" name="{{ $name }}" value="0">
  <label class="check">
    <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked))>
    <span>{{ $label }}</span>
  </label>
</div>
