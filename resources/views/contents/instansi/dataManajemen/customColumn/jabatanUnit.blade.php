<div class="flex flex-col gap-0.5 min-w-[180px]">
    <span class="text-xs font-medium text-foreground leading-snug">{{ $manajemen->jabatan_display }}</span>
    <span class="text-xs text-muted-foreground">{{ $manajemen->unitKerja?->nama ?? '-' }}</span>
</div>
