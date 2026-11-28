@props(['name', 'label', 'options', 'value' => null, 'placeholder' => null])
@php($selected = old($name, $value))
<div class="field"><label for="{{ $name }}">{{ $label }}</label>
<select id="{{ $name }}" name="{{ $name }}" {{ $attributes }} @if($errors->has($name)) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif>
    @if($placeholder !== null)<option value="">{{ $placeholder }}</option>@endif
    @foreach($options as $key => $text)
        <option value="{{ $key }}" @selected(is_scalar($selected) && (string) $selected === (string) $key)>{{ $text }}</option>
    @endforeach
</select>
@error($name)<small class="field-error" id="{{ $name }}-error">{{ $message }}</small>@enderror
</div>
