<div class="flex flex-col">
    <span class="font-medium text-foreground">{{ $dataInstansi->nama_instansi }}</span>
    @if($dataInstansi->alamat)
        <span class="text-xs text-muted-foreground truncate max-w-[260px]">{{ $dataInstansi->alamat }}</span>
    @endif
</div>
