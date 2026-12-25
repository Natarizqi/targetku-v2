@props([
    'icon' => 'ki-filled ki-folder-added',
    'title' => 'Belum ada data',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center py-12 px-4']) }}>
    <div class="size-11 rounded-lg bg-muted flex items-center justify-center text-muted-foreground mb-3">
        <i class="{{ $icon }} text-xl"></i>
    </div>
    <div class="text-sm font-medium text-foreground">{{ $title }}</div>
    @if($description)
        <p class="mt-1 text-xs text-muted-foreground max-w-sm">{{ $description }}</p>
    @endif
    @if(isset($action))
        <div class="mt-4">{{ $action }}</div>
    @endif
</div>
