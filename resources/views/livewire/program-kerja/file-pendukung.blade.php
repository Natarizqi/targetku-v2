<div>
    @if($loadingData)
        <div class="text-xs text-muted-foreground">Memuat dokumen pendukung...</div>
    @elseif(!empty($pekerjaan) && $pekerjaan->filePendukung->isNotEmpty())
        <div class="flex flex-col gap-2">
            @foreach($pekerjaan->filePendukung as $doc)
                <div class="flex items-center justify-between gap-3 rounded-lg border border-border px-3.5 py-2.5 text-xs">
                    <div class="min-w-0">
                        <div class="font-medium text-foreground truncate">{{ $doc->nama_dokumen }}</div>
                        <div class="text-muted-foreground tabular-nums">{{ strtoupper($doc->type_dokumen ?? '') }} · {{ $doc->ukuran_dokumen_human ?? '' }}</div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('program-kerja.dokumen.show', [$pekerjaan->program_kerja_id, $doc->id]) }}" class="kt-btn kt-btn-outline kt-btn-xs">Unduh</a>
                        <button type="button" onclick="hapusFilePendukungPekerjaan({{ $doc->id }}, {{ $pekerjaan->id }})" class="kt-btn kt-btn-ghost kt-btn-xs text-destructive">Hapus</button>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-xs text-muted-foreground">Belum ada dokumen pendukung pada pekerjaan ini.</div>
    @endif
</div>
