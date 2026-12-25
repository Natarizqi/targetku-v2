@if($user->is_aktif === 'aktif')
    <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-success">Aktif</span>
@else
    <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-destructive">Tidak Aktif</span>
@endif
