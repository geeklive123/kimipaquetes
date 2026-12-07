@props(['padding' => 'p-6'])

<div {{ $attributes->merge(['class' => "kimy-card {$padding}"]) }}>
    {{ $slot }}
</div>
