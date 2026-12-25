@if($eDokumen->nama_dokumen)
    <a href="{{ route('e-dokumen.lampian-file-main.show', $eDokumen->nama_dokumen) }}"
       class="kt-btn kt-btn-outline kt-btn-xs inline-flex items-center gap-1.5">
        <i class="ki-filled ki-file-down text-xs"></i>
        Unduh File
    </a>
@else
    <span class="text-xs text-muted-foreground">Tidak ada file</span>
@endif
