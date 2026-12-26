<div class="flex flex-col gap-0.5 min-w-[180px] text-xs">
    @if($dataInstansi->email)
        <span class="text-foreground truncate max-w-[220px]" title="{{ $dataInstansi->email }}">{{ $dataInstansi->email }}</span>
    @endif
    <span class="text-muted-foreground tabular-nums">{{ $dataInstansi->telepon ?: '-' }}</span>
</div>
