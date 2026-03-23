@props([
'name',
'options',
'selected',
'label'=> null,
'placeholder' => null
])

@if ($label)
<label for="">{{ $label }}</label>
@endif
<select name="{{ $name }}" {{$attributes->class([
    'form-control',
    'form-select',
    'is-invalid' => $errors->has($name)
])}}>
    @if($placeholder)
    <option value="">{{ $placeholder }}</option>
    @endif
    @foreach ($options as $value => $text)
    <option value="{{ $value }}" @selected(old($name, $selected)==$value)>{{ $text }}</option>
    @endforeach
</select>