@php $prokerId = request()->route('programKerjaId'); @endphp
<x-action-buttons
    :deleteUrl="route('program-kerja.unit-kerja.destroy', [$prokerId, $unitKerja->id])"
    deleteTable="#table_unit_kerja_proker" />
