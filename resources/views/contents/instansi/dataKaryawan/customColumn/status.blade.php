@if(($karyawan->status ?? 'Y') === 'Y')
    <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-success">Aktif</span>
@else
    <span class="kt-badge kt-badge-sm kt-badge-outline text-muted-foreground">Tidak Aktif</span>
@endif
