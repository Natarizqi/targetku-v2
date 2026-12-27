@php
    $canManageProker = $programKerja->canBeManagedByCurrentUser();
@endphp
<div class="inline-flex items-center gap-1 whitespace-nowrap">
    <a href="{{ route('program-kerja.lihat.index', $programKerja->id) }}"
       class="kt-btn kt-btn-outline kt-btn-xs"
       title="Buka ruang kerja program kerja">
        Buka
    </a>
    @if($canManageProker)
        <x-action-buttons
            :editOnClick="'editProker(' . $programKerja->id . ')'"
            :deleteUrl="route('program-kerja.semua.destroy', $programKerja->id)"
            deleteTable="#table_semua_proker" />
    @endif
</div>
