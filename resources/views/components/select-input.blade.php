@props(['disabled' => false])

<select @disabled($disabled) {{ $attributes->merge(['class' => 'kimy-select disabled:bg-kimy-surface-muted disabled:text-kimy-muted']) }}>
    {{ $slot }}
</select>
