<div>
    @if($loadingData)
        <p class="text-xs text-muted-foreground">Memuat thumbnail...</p>
    @elseif($data && $data->nama_thumbnail)
        <div class="flex items-center justify-between gap-3 rounded-lg border border-border p-2.5 bg-muted/20">
            <div class="flex items-center gap-3 min-w-0">
                <img src="{{ route('promosi-produk.thumbnail.show', $data->nama_thumbnail) }}"
                     alt="Thumbnail"
                     class="size-12 rounded object-cover border border-border shrink-0" />
                <div class="min-w-0">
                    <div class="text-xs font-medium text-foreground truncate">{{ $data->nama_thumbnail }}</div>
                    <div class="text-[11px] text-muted-foreground tabular-nums">{{ $data->ukuran_file_human }}</div>
                </div>
            </div>
            <button type="button" class="kt-btn kt-btn-icon kt-btn-xs kt-btn-ghost text-destructive shrink-0"
                    onclick="hapusThumbMainPromosi({{ $data->id }})" title="Hapus thumbnail">
                <i class="ki-filled ki-trash text-xs"></i>
            </button>
        </div>
    @endif
</div>
