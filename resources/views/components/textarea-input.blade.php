@props(['disabled' => false])

<textarea @disabled($disabled) {{ $attributes->merge(['class' => 'block w-full rounded-xl border-kimy-border bg-kimy-surface px-3.5 py-2.5 text-sm text-kimy-ink shadow-kimy-sm placeholder:text-kimy-muted/60 focus:border-kimy-secondary focus:ring-2 focus:ring-kimy-secondary/25 disabled:bg-kimy-surface-muted disabled:text-kimy-muted']) }}>{{ $slot }}</textarea>
