@props(['name', 'label', 'value' => '', 'type' => 'text'])
@php($input = old($name, $value))
<div class="field"><label for="{{ $name }}">{{ $label }}</label>
<input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" {{ $attributes }} @if($errors->has($name)) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
    @if($type !== 'password') value="{{ is_scalar($input) ? $input : '' }}" @endif>
@error($name)<small class="field-error" id="{{ $name }}-error">{{ $message }}</small>@enderror
</div>
