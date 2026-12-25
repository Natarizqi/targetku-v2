@extends('layouts.app')

@section('title', 'Master Prioritas Pekerjaan')

@section('content')
    @php $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin'; @endphp

    <x-page-header title="Master Prioritas Pekerjaan" subtitle="Kelola tingkat prioritas pekerjaan per instansi">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openPrioritasModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Prioritas
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Prioritas Pekerjaan" tableId="table_prioritas">
        @if($isAdmin)
            <x-slot:filters>
                <div class="flex flex-col gap-1 min-w-[220px]">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_instansi_prioritas">Instansi</label>
                    <select id="filter_instansi_prioritas" class="kt-select kt-select-sm">
                        <option value="">Semua Instansi</option>
                        @foreach($instansi as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            </x-slot:filters>
        @endif

        <x-slot:thead>
            <tr>
                <th>Nama Prioritas</th>
                <th>Instansi</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    <x-modal id="modal_prioritas" title="Tambah Prioritas Pekerjaan" size="max-w-[460px]">
        <form id="form_prioritas" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="prioritas_id" value="" />
            @if($isAdmin)
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="prioritas_instansiId">Instansi</label>
                    <select id="prioritas_instansiId" name="instansiId" class="kt-select" required>
                        <option value="">Pilih Instansi</option>
                        @foreach($instansi as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="namaPrioritasPekerjaan">Nama Prioritas</label>
                <input type="text" id="namaPrioritasPekerjaan" name="namaPrioritasPekerjaan" class="kt-input" placeholder="Contoh: Tinggi" required />
            </div>
            <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
            </div>
        </form>
    </x-modal>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const dt = $('#table_prioritas').DataTable({
        ajax: {
            url: '{{ route('prioritas-pekerjaan.datatable') }}',
            type: 'POST',
            data: (d) => { d.instansiId = document.getElementById('filter_instansi_prioritas')?.value || ''; },
        },
        columns: [
            { data: 'namaPrioritasPekerjaan', name: 'nama' },
            { data: 'namaInstansi', name: 'namaInstansi', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });
    document.getElementById('filter_instansi_prioritas')?.addEventListener('change', () => dt.ajax.reload());

    document.getElementById('form_prioritas').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('prioritas_id').value;
        await App.submitAjaxForm(e.target, {
            url: id ? `{{ url('master-prioritas-pekerjaan') }}/${id}/update` : '{{ route('prioritas-pekerjaan.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_prioritas',
            modalId: 'modal_prioritas',
        });
    });
});

window.openPrioritasModal = () => {
    const f = document.getElementById('form_prioritas');
    f.reset(); App.clearFormErrors(f);
    document.getElementById('prioritas_id').value = '';
    document.querySelector('#modal_prioritas [data-modal-title]').textContent = 'Tambah Prioritas Pekerjaan';
    App.openModal('modal_prioritas');
};

window.editPrioritas = async (id) => {
    const res = await fetch(`{{ url('master-prioritas-pekerjaan') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) return App.toast('error', data.message || 'Gagal memuat data');
    document.getElementById('prioritas_id').value = id;
    document.getElementById('namaPrioritasPekerjaan').value = data.response.namaPrioritasPekerjaan || '';
    if (document.getElementById('prioritas_instansiId')) document.getElementById('prioritas_instansiId').value = data.response.instansiId || '';
    document.querySelector('#modal_prioritas [data-modal-title]').textContent = 'Ubah Prioritas Pekerjaan';
    App.openModal('modal_prioritas');
};
</script>
@endpush
