<div class="flex items-center justify-end gap-1">
    <a href="{{ route('program-kerja.lihat.index', $programKerja->id) }}"
       class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-secondary-foreground hover:text-primary"
       title="Buka Detail Program Kerja">
        <i class="ki-filled ki-eye text-sm"></i>
    </a>
    <button type="button"
            onclick="detachProkerKpi({{ $programKerja->id }})"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-destructive hover:text-destructive"
            title="Lepas dari KPI">
        <i class="ki-filled ki-trash text-sm"></i>
    </button>
</div>
