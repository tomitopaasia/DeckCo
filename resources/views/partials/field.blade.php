@php($type ??= 'text')
<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="6" maxlength="{{ $max }}" required @error($name) aria-invalid="true" aria-describedby="{{ $name }}-viga" @enderror>{{ old($name) }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}" maxlength="{{ $max ?? 255 }}" @isset($autocomplete) autocomplete="{{ $autocomplete }}" @endisset @if ($required ?? true) required @endif @error($name) aria-invalid="true" aria-describedby="{{ $name }}-viga" @enderror>
    @endif
    @error($name) <p class="error" id="{{ $name }}-viga">{{ $message }}</p> @enderror
</div>
