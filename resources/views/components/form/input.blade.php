@props(['id', 'name', 'type' => 'text', 'value' => '', 'placeholder' => '', 'label' => ''])

<label for="{{ $id }}">{{ $label }}</label>
<input value="{{ old($name, $value) }}" class="
    form-control
    @error($name) is-invalid @enderror
    "
    type="{{ $type }}" id="{{ $id }}"
    name="{{ $name }}" placeholder="{{ $placeholder }}">

@error($name)
    <p class="text-danger">{{ $message }}</p>
@enderror
