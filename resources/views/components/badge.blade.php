@props([
    'variant' => 'secondary',
])

@php
    $variantClass = match ($variant) {
        'primary' => 'kt-badge-primary',
        'success' => 'kt-badge-success',
        'warning' => 'kt-badge-warning',
        'danger', 'destructive' => 'kt-badge-destructive',
        'info' => 'kt-badge-info',
        'mono' => 'kt-badge-mono',
        default => 'kt-badge-secondary',
    };
@endphp

<span {{ $attributes->merge(['class' => "kt-badge kt-badge-sm kt-badge-light {$variantClass}"]) }}>
    {{ $slot }}
</span>
