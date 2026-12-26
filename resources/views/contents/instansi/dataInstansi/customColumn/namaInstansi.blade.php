<div class="flex flex-col gap-1 min-w-[230px]">
    <div class="flex flex-wrap items-center gap-1.5">
        <span class="font-semibold text-foreground leading-snug">{{ $dataInstansi->nama_instansi }}</span>
        @if($dataInstansi->kode_instansi)
            <span class="kt-badge kt-badge-outline kt-badge-sm tabular-nums">{{ $dataInstansi->kode_instansi }}</span>
        @endif
    </div>
    @if($dataInstansi->alamat)
        <span class="text-xs text-muted-foreground line-clamp-1" title="{{ $dataInstansi->alamat }}">{{ $dataInstansi->alamat }}</span>
    @endif
</div>
