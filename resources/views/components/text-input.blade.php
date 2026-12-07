@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'kimy-input disabled:bg-kimy-surface-muted disabled:text-kimy-muted']) }}>
