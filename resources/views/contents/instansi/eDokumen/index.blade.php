@extends('layouts.app')

@section('title', 'E-Dokumen')

@section('content')
    @php
        $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin';
    @endphp

    <x-page-header title="E-Dokumen" subtitle="Arsip dokumen digital instansi yang dapat diunggah dan diunduh oleh tim terkait">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openEDokumenModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Dokumen
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar E-Dokumen" tableId="table_edokumen">
        @if($isAdmin)
            <x-slot:filters>
                <div class="flex flex-col gap-1 min-w-[240px]">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_instansi_edokumen">Filter Instansi</label>
                    <select id="filter_instansi_edokumen" class="kt-select kt-select-sm">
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
                <th>Nama Dokumen</th>
                <th>Lampiran</th>
                <th>Ukuran</th>
                <th>Instansi</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    <x-modal id="modal_edokumen" title="Tambah E-Dokumen" size="max-w-[560px]">
        <form id="form_edokumen" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="edokumen_id" value="" />
            <input type="hidden" id="folderLampiran" name="folderLampiran" value="" />

            @if($isAdmin)
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="edokumen_instansiId">Instansi</label>
                    <select id="edokumen_instansiId" name="instansiId" class="kt-select" required>
                        <option value="">Pilih Instansi</option>
                        @foreach($instansi as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="namaDokumen">Nama Dokumen</label>
                <input type="text" id="namaDokumen" name="namaDokumen" class="kt-input" placeholder="Contoh: SOP Evaluasi Kinerja 2026" required />
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="upload_edokumen_file">Unggah File Lampiran</label>
                <div class="rounded-lg border border-dashed border-border p-4 bg-muted/20 flex flex-col gap-2">
                    <input type="file" id="upload_edokumen_file" class="text-xs text-secondary-foreground" />
                    <div id="edokumen_temp_file" class="hidden items-center justify-between gap-2 text-xs text-foreground bg-background border border-border rounded px-3 py-2">
                        <span id="edokumen_temp_name" class="truncate"></span>
                        <button type="button" id="btn_hapus_temp_edokumen" class="text-destructive hover:underline shrink-0">Hapus</button>
                    </div>
                </div>
            </div>

            <div id="edokumen_existing_wrap" class="hidden pt-2 border-t border-border">
                @livewire('instansi.lampiran-e-dokumen')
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
let tempFilename = '';

const generateTempFolder = () => 'edok_' + Math.random().toString(36).slice(2, 12);

document.addEventListener('DOMContentLoaded', () => {
    const dt = $('#table_edokumen').DataTable({
        ajax: {
            url: '{{ route('e-dokumen.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.instansiId = document.getElementById('filter_instansi_edokumen')?.value || '';
            },
        },
        columns: [
            { data: 'namaDokumen', name: 'nama' },
            { data: 'downloadFile', name: 'nama_dokumen', orderable: false, searchable: false },
            { data: 'ukuranFile', name: 'ukuran_dokumen', searchable: false },
            { data: 'namaInstansi', name: 'namaInstansi', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    document.getElementById('filter_instansi_edokumen')?.addEventListener('change', () => dt.ajax.reload());

    document.getElementById('upload_edokumen_file')?.addEventListener('change', async (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        const fd = new FormData();
        fd.append('lampiran-file', file);
        fd.append('folderLampiran', document.getElementById('folderLampiran').value);

        const res = await fetch('{{ route('e-dokumen.lampiran-file.store') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), Accept: 'application/json' },
            body: fd,
        });
        const data = await res.json();
        if (res.ok && data?.response?.filename) {
            tempFilename = data.response.filename;
            document.getElementById('edokumen_temp_name').textContent = file.name;
            const box = document.getElementById('edokumen_temp_file');
            box.classList.remove('hidden');
            box.classList.add('flex');
            App.toast('success', data.message || 'Lampiran berhasil diunggah');
        } else {
            App.toast('error', data.message || 'Gagal mengunggah lampiran');
        }
    });

    document.getElementById('btn_hapus_temp_edokumen')?.addEventListener('click', async () => {
        if (!tempFilename) return;
        await fetch('{{ route('e-dokumen.lampiran-file.destroy') }}', {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({
                filename: tempFilename,
                folderLampiran: document.getElementById('folderLampiran').value,
            }),
        });
        tempFilename = '';
        document.getElementById('upload_edokumen_file').value = '';
        document.getElementById('edokumen_temp_file').classList.add('hidden');
        document.getElementById('edokumen_temp_file').classList.remove('flex');
    });

    const form = document.getElementById('form_edokumen');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('edokumen_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('e-dokumen') }}/${id}/update` : '{{ route('e-dokumen.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_edokumen',
            modalId: 'modal_edokumen',
        });
    });
});

window.openEDokumenModal = () => {
    const form = document.getElementById('form_edokumen');
    form.reset();
    App.clearFormErrors(form);
    tempFilename = '';
    document.getElementById('edokumen_id').value = '';
    document.getElementById('folderLampiran').value = generateTempFolder();
    document.getElementById('edokumen_temp_file').classList.add('hidden');
    document.getElementById('edokumen_existing_wrap').classList.add('hidden');
    document.querySelector('#modal_edokumen [data-modal-title]').textContent = 'Tambah E-Dokumen';
    App.openModal('modal_edokumen');
};

window.editEDokumen = async (id) => {
    const form = document.getElementById('form_edokumen');
    form.reset();
    App.clearFormErrors(form);
    tempFilename = '';
    document.getElementById('folderLampiran').value = generateTempFolder();
    document.getElementById('edokumen_temp_file').classList.add('hidden');

    const res = await fetch(`{{ url('e-dokumen') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat E-Dokumen');
        return;
    }

    document.getElementById('edokumen_id').value = id;
    document.getElementById('namaDokumen').value = data.response.namaDokumen || '';
    if (document.getElementById('edokumen_instansiId')) {
        document.getElementById('edokumen_instansiId').value = data.response.instansiId || '';
    }
    document.getElementById('edokumen_existing_wrap').classList.remove('hidden');
    if (window.Livewire) {
        window.Livewire.dispatch('lampiranFile', { idLampiran: id });
    }
    document.querySelector('#modal_edokumen [data-modal-title]').textContent = 'Ubah E-Dokumen';
    App.openModal('modal_edokumen');
};

window.hapusLampiranEDokumenMain = (filename, docId) => {
    App.confirmDelete(`{{ url('e-dokumen') }}/${encodeURIComponent(filename)}/lampiran-file`, {
        title: 'Hapus file lampiran ini?',
        tableSelector: '#table_edokumen',
        onSuccess: () => {
            if (window.Livewire) window.Livewire.dispatch('lampiranFile', { idLampiran: docId });
        },
    });
};
</script>
@endpush
