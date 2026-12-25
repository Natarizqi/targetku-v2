@props([
    'label',
    'value',
    'meta' => null,
    'accent' => false,
])

<div {{ $attributes->merge(['class' => 'kt-card p-5 flex flex-col justify-between gap-3']) }}>
    <span class="text-xs font-medium text-secondary-foreground">{{ $label }}</span>
    <div class="text-2xl font-medium tracking-tight tabular-nums {{ $accent ? 'text-primary' : 'text-mono' }}">
        {{ $value }}
    </div>
    @if($meta)
        <div class="text-xs text-muted-foreground">{{ $meta }}</div>
    @endif
</div>
