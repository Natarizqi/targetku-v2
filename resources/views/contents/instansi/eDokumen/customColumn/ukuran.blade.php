<div class="flex flex-col gap-0.5 min-w-[130px] text-xs tabular-nums">
    <span class="font-medium text-foreground">{{ $eDokumen->ukuran_dokumen ? $eDokumen->ukuranDokumenHuman : '-' }}</span>
    <span class="text-[11px] text-muted-foreground">
        {{ $eDokumen->updated_at ? $eDokumen->updated_at->translatedFormat('d M Y') : '-' }}
    </span>
</div>
