@extends('layouts.app')

@section('title', 'Master Area Kinerja Utama')

@section('content')
    @php
        $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin';
    @endphp

    <x-page-header title="Master Area Kinerja Utama" subtitle="Kelola kategori area kinerja utama (AKU) per instansi dan tahun">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openAkuModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Area Kinerja
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Area Kinerja Utama" tableId="table_aku">
        <x-slot:filters>
            @if($isAdmin)
                <div class="flex flex-col gap-1 min-w-[220px]">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_aku_instansi">Instansi</label>
                    <select id="filter_aku_instansi" class="kt-select kt-select-sm">
                        <option value="">Semua Instansi</option>
                        @foreach($instansi as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="flex flex-col gap-1 min-w-[140px]">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_aku_tahun">Tahun</label>
                <select id="filter_aku_tahun" class="kt-select kt-select-sm">
                    <option value="">Semua Tahun</option>
                    @foreach($tahun as $th)
                        <option value="{{ $th }}" @selected((int) $th === (int) date('Y'))>{{ $th }}</option>
                    @endforeach
                </select>
            </div>
        </x-slot:filters>

        <x-slot:thead>
            <tr>
                <th>Area Kinerja Utama</th>
                <th>Instansi</th>
                <th>Tahun</th>
                <th>Cakupan</th>
                <th>Daftar KPI</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    <x-modal id="modal_aku" title="Tambah Area Kinerja Utama" size="max-w-[500px]">
        <form id="form_aku" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="aku_id" value="" />

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="namaAreaKinerjaUtama">Nama Area Kinerja Utama</label>
                <input type="text" id="namaAreaKinerjaUtama" name="namaAreaKinerjaUtama" class="kt-input" placeholder="Contoh: Pelayanan Publik" required />
            </div>

            @if($isAdmin)
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="aku_instansiId">Instansi</label>
                    <select id="aku_instansiId" name="instansiId" class="kt-select">
                        <option value="">Global (Semua Instansi)</option>
                        @foreach($instansi as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="aku_tahun">Tahun</label>
                    <select id="aku_tahun" name="tahun" class="kt-select" required>
                        @foreach($tahun as $th)
                            <option value="{{ $th }}" @selected((int) $th === (int) date('Y'))>{{ $th }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="aku_jenisData">Jenis Data</label>
                    <select id="aku_jenisData" name="jenisData" class="kt-select">
                        <option value="other">Lokal</option>
                        <option value="main">Global</option>
                    </select>
                </div>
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
    const dt = $('#table_aku').DataTable({
        ajax: {
            url: '{{ route('area-kinerja-utama.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.instansiId = document.getElementById('filter_aku_instansi')?.value || '';
                d.tahun = document.getElementById('filter_aku_tahun')?.value || '';
            },
        },
        columns: [
            { data: 'namaAreaKinerjaUtama', name: 'nama' },
            { data: 'instansiId', name: 'instansi_id', orderable: false, searchable: false },
            { data: 'tahun', name: 'tahun' },
            { data: 'jenisData', name: 'jenis_data' },
            { data: 'namaKpi', name: 'namaKpi', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    document.getElementById('filter_aku_instansi')?.addEventListener('change', () => dt.ajax.reload());
    document.getElementById('filter_aku_tahun')?.addEventListener('change', () => dt.ajax.reload());

    const form = document.getElementById('form_aku');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('aku_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('master-area-kinerja-utama') }}/${id}/update` : '{{ route('area-kinerja-utama.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_aku',
            modalId: 'modal_aku',
        });
    });
});

window.openAkuModal = () => {
    const form = document.getElementById('form_aku');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('aku_id').value = '';
    document.getElementById('aku_tahun').value = '{{ date('Y') }}';
    document.querySelector('#modal_aku [data-modal-title]').textContent = 'Tambah Area Kinerja Utama';
    App.openModal('modal_aku');
};

window.editAku = async (id) => {
    const form = document.getElementById('form_aku');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('master-area-kinerja-utama') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data');
        return;
    }

    document.getElementById('aku_id').value = id;
    document.getElementById('namaAreaKinerjaUtama').value = data.response.namaAreaKinerjaUtama || '';
    if (document.getElementById('aku_instansiId')) document.getElementById('aku_instansiId').value = data.response.instansiId || '';
    document.getElementById('aku_tahun').value = data.response.tahun || '{{ date('Y') }}';
    document.getElementById('aku_jenisData').value = data.response.jenisData || 'other';
    document.querySelector('#modal_aku [data-modal-title]').textContent = 'Ubah Area Kinerja Utama';
    App.openModal('modal_aku');
};
</script>
@endpush
