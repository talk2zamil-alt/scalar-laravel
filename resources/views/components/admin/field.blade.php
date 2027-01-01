@props(['name', 'label', 'value' => '', 'type' => 'text', 'help' => null, 'rows' => null, 'before' => null])

{{-- One line of a form: the label, the box and the mistake, if there is one. --}}
<div class="field">
  <label for="{{ $name }}">{{ $label }}</label>
  @if ($help)
    <p class="help" id="{{ $name }}-help">{{ $help }}</p>
  @endif
  @php
    $extra = $attributes->merge([
      'id' => $name,
      'name' => $name,
      'aria-describedby' => trim(($help ? "$name-help " : '').($errors->has($name) ? "$name-error" : '')) ?: null,
      'aria-invalid' => $errors->has($name) ? 'true' : null,
    ]);
  @endphp
  @if ($rows)
    <textarea rows="{{ $rows }}" {{ $extra }}>{{ old($name, $value) }}</textarea>
  @elseif (in_array($type, ['password', 'file']))
    <input type="{{ $type }}" {{ $extra }}>
  @elseif ($before)
    <div class="before"><span>{{ $before }}</span><input type="{{ $type }}" value="{{ old($name, $value) }}" {{ $extra }}></div>
  @else
    <input type="{{ $type }}" value="{{ old($name, $value) }}" {{ $extra }}>
  @endif
  @error ($name)
    <p class="error" id="{{ $name }}-error">{{ $message }}</p>
  @enderror
</div>
