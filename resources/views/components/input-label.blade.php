@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-kimy-ink']) }}>
    {{ $value ?? $slot }}
</label>
