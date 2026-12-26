<div class="flex flex-col gap-0.5 min-w-[165px] text-xs">
    <span class="text-foreground truncate max-w-[200px]" title="{{ $manajemen->user?->email ?? '-' }}">{{ $manajemen->user?->email ?? '-' }}</span>
    <span class="text-muted-foreground tabular-nums">{{ $manajemen->no_hp ?: '-' }}</span>
</div>
