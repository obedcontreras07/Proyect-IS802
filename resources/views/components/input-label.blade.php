@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-white-600']) }}>
    {{ $value ?? $slot }}
</label>
