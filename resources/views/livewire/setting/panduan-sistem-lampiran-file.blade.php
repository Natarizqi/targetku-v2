<div>
    @if(!$loadingData && $dataLampiran && $dataLampiran->lampiranFile && $dataLampiran->lampiranFile->isNotEmpty())
        <div class="flex flex-col gap-2">
            <span class="text-xs font-medium text-secondary-foreground">Lampiran Tersimpan</span>
            @foreach($dataLampiran->lampiranFile as $file)
                <div class="flex items-center justify-between gap-2 rounded-lg border border-border px-3 py-2 bg-muted/20">
                    <a href="{{ route('panduan-sistem.lampian-file-main.show', $file->nama_dokumen) }}"
                       target="_blank"
                       class="flex items-center gap-2 min-w-0 hover:text-primary">
                        <i class="ki-filled ki-book-open text-sm text-primary shrink-0"></i>
                        <span class="text-xs font-medium text-foreground truncate">{{ $file->nama_dokumen }}</span>
                        <span class="text-[11px] text-muted-foreground tabular-nums shrink-0">({{ $file->ukuran_dokumen_human }})</span>
                    </a>
                    <button type="button" class="kt-btn kt-btn-icon kt-btn-xs kt-btn-ghost text-destructive shrink-0"
                            onclick="hapusLampiranMainPanduan({{ $file->id }}, {{ $dataLampiran->id }})" title="Hapus lampiran">
                        <i class="ki-filled ki-trash text-xs"></i>
                    </button>
                </div>
            @endforeach
        </div>
    @endif
</div>
