@php
    $ext = $eDokumen->ekstensi;
    $badgeClass = match ($ext) {
        'PDF' => 'kt-badge-light kt-badge-destructive',
        'DOC', 'DOCX' => 'kt-badge-light kt-badge-primary',
        'XLS', 'XLSX' => 'kt-badge-light kt-badge-success',
        'PPT', 'PPTX' => 'kt-badge-light kt-badge-warning',
        default => 'kt-badge-outline text-muted-foreground',
    };
@endphp
<div class="flex items-start gap-2.5 min-w-[240px]">
    <span class="kt-badge kt-badge-sm {{ $badgeClass }} shrink-0 mt-0.5 tabular-nums">{{ $ext }}</span>
    <div class="flex flex-col gap-0.5 min-w-0">
        <span class="font-semibold text-foreground leading-snug">{{ $eDokumen->nama }}</span>
        @if($eDokumen->nama_dokumen)
            <span class="text-xs text-muted-foreground truncate max-w-[300px]" title="{{ $eDokumen->nama_dokumen }}">
                {{ $eDokumen->nama_dokumen }}
            </span>
        @else
            <span class="text-xs text-muted-foreground italic">Belum ada lampiran</span>
        @endif
    </div>
</div>
