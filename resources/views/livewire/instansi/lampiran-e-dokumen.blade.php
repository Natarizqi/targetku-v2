<div>
    @if($loadingData)
        <div class="text-xs text-muted-foreground">Memuat lampiran tersimpan...</div>
    @elseif(!empty($data) && $data->nama_dokumen)
        <div class="flex items-center justify-between gap-3 rounded-lg border border-border px-3.5 py-2.5 bg-muted/20">
            <div class="min-w-0">
                <div class="text-xs font-medium text-foreground truncate">{{ $data->nama_dokumen }}</div>
                <div class="text-[11px] text-muted-foreground tabular-nums">{{ $data->ukuran_dokumen_human }}</div>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
                <a href="{{ route('e-dokumen.lampian-file-main.show', $data->nama_dokumen) }}" class="kt-btn kt-btn-outline kt-btn-xs">Unduh</a>
                <button type="button"
                        onclick="hapusLampiranEDokumenMain('{{ $data->nama_dokumen }}', {{ $data->id }})"
                        class="kt-btn kt-btn-ghost kt-btn-xs text-destructive">
                    Hapus
                </button>
            </div>
        </div>
    @else
        <div class="text-xs text-muted-foreground">Belum ada file lampiran tersimpan.</div>
    @endif
</div>
