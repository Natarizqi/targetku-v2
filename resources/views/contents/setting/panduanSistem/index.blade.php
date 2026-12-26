@extends('layouts.app')

@section('title', 'Panduan Sistem')

@section('content')
    <x-page-header title="Panduan Sistem"
                   subtitle="Kelola dokumentasi penggunaan, tutorial, dan lampiran panduan platform">
        <x-slot:actions>
            <a href="{{ route('list-panduan-sistem.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-eye text-sm"></i>
                Lihat Katalog
            </a>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openPanduanModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Panduan
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Panduan Sistem" table-id="panduan-sistem-table">
        <x-slot:thead>
            <tr>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th class="w-28">Detail</th>
                <th class="w-28 text-end">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    {{-- Modal CRUD --}}
    <x-modal id="modal_panduan" title="Tambah Panduan Sistem" size="max-w-xl">
        <form id="form_panduan" class="flex flex-col gap-4">
            <input type="hidden" id="panduan_id" name="id" />
            <input type="hidden" id="panduan_folderFile" name="folderFile" />
            <input type="hidden" id="panduan_folderLampiran" name="folderLampiran" />

            <div>
                <label class="kt-form-label" for="panduan_judul">Judul Panduan <span class="text-destructive">*</span></label>
                <input type="text" id="panduan_judul" name="judul" class="kt-input w-full" placeholder="Masukkan judul panduan" />
                <p class="text-xs text-destructive mt-1 hidden" data-error="judul"></p>
            </div>

            <div>
                <label class="kt-form-label" for="panduan_deskripsi">Deskripsi <span class="text-destructive">*</span></label>
                <textarea id="panduan_deskripsi" name="deskripsi" rows="4" class="kt-textarea w-full" placeholder="Tuliskan langkah atau penjelasan panduan..."></textarea>
                <p class="text-xs text-destructive mt-1 hidden" data-error="deskripsi"></p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="kt-form-label" for="panduan_thumb_input">Thumbnail Gambar</label>
                    <input type="file" id="panduan_thumb_input" accept="image/*" class="kt-input w-full py-1.5" onchange="uploadPanduanThumb(this)" />
                    <p id="panduan_thumb_status" class="text-xs text-muted-foreground mt-1">Format JPG/PNG/WEBP.</p>
                </div>
                <div>
                    <label class="kt-form-label" for="panduan_lampiran_input">File Lampiran</label>
                    <input type="file" id="panduan_lampiran_input" class="kt-input w-full py-1.5" onchange="uploadPanduanLampiran(this)" />
                    <p id="panduan_lampiran_status" class="text-xs text-muted-foreground mt-1">PDF/DOCX/XLSX/ZIP.</p>
                </div>
            </div>

            <div class="flex flex-col gap-3">
                @livewire('setting.panduan-sistem-thumbnail')
                @livewire('setting.panduan-sistem-lampiran-file')
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Detail --}}
    <x-modal id="modal_detail_panduan" title="Detail Panduan Sistem" size="max-w-xl">
        @livewire('setting.detail-panduan-sistem')
        <div class="flex justify-end pt-4 mt-4 border-t border-border">
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
        </div>
    </x-modal>
@endsection

@push('scripts')
<script>
    let panduanTable;

    function randomPanduanKey() {
        return 'tmp_' + Date.now() + '_' + Math.random().toString(36).slice(2, 8);
    }

    function openPanduanModal() {
        const form = document.getElementById('form_panduan');
        form.reset();
        document.getElementById('panduan_id').value = '';
        document.getElementById('panduan_folderFile').value = randomPanduanKey();
        document.getElementById('panduan_folderLampiran').value = randomPanduanKey();
        document.getElementById('panduan_thumb_status').textContent = 'Format JPG/PNG/WEBP.';
        document.getElementById('panduan_lampiran_status').textContent = 'PDF/DOCX/XLSX/ZIP.';
        document.querySelector('#modal_panduan .kt-modal-title').textContent = 'Tambah Panduan Sistem';
        App.clearFormErrors(form);
        if (window.Livewire) {
            Livewire.dispatch('dataPanduanSistem', { panduanSistemId: null, dataPanduanSistemId: null });
        }
        App.openModal('modal_panduan');
    }

    function uploadPanduanThumb(input) {
        if (!input.files || !input.files[0]) return;
        const fd = new FormData();
        fd.append('file-upload', input.files[0]);
        fd.append('folderFile', document.getElementById('panduan_folderFile').value);
        document.getElementById('panduan_thumb_status').textContent = 'Mengunggah...';
        fetch("{{ route('panduan-sistem.file-upload.store') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Accept': 'application/json' },
            body: fd
        })
        .then(r => r.json())
        .then(res => {
            document.getElementById('panduan_thumb_status').textContent = res.code === 200 ? 'Thumbnail siap disimpan.' : (res.message || 'Gagal.');
            App.toast(res.message || 'Selesai.', res.code === 200 ? 'success' : 'error');
        });
    }

    function uploadPanduanLampiran(input) {
        if (!input.files || !input.files[0]) return;
        const fd = new FormData();
        fd.append('lampiran-file', input.files[0]);
        fd.append('folderLampiran', document.getElementById('panduan_folderLampiran').value);
        document.getElementById('panduan_lampiran_status').textContent = 'Mengunggah...';
        fetch("{{ route('panduan-sistem.lampiran-file.store') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Accept': 'application/json' },
            body: fd
        })
        .then(r => r.json())
        .then(res => {
            document.getElementById('panduan_lampiran_status').textContent = res.code === 200 ? 'Lampiran siap disimpan.' : (res.message || 'Gagal.');
            App.toast(res.message || 'Selesai.', res.code === 200 ? 'success' : 'error');
        });
    }

    function editPanduan(id) {
        const form = document.getElementById('form_panduan');
        App.clearFormErrors(form);
        document.getElementById('panduan_folderFile').value = randomPanduanKey();
        document.getElementById('panduan_folderLampiran').value = randomPanduanKey();
        fetch("{{ url('setting/panduan-sistem') }}/" + id + "/edit", { headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(res => {
                if (res.code === 200 && res.response) {
                    document.getElementById('panduan_id').value = id;
                    document.getElementById('panduan_judul').value = res.response.judul || '';
                    document.getElementById('panduan_deskripsi').value = res.response.deskripsi || '';
                    document.querySelector('#modal_panduan .kt-modal-title').textContent = 'Edit Panduan Sistem';
                    if (window.Livewire) {
                        Livewire.dispatch('dataPanduanSistem', { panduanSistemId: id, dataPanduanSistemId: id });
                    }
                    App.openModal('modal_panduan');
                }
            });
    }

    function detailPanduan(id) {
        if (window.Livewire) Livewire.dispatch('dataPanduanSistem', { id: id });
        App.openModal('modal_detail_panduan');
    }

    function hapusPanduan(id) {
        App.confirmDelete({
            title: 'Hapus Panduan Sistem?',
            message: 'Panduan beserta thumbnail dan lampiran akan dihapus permanen.',
            url: "{{ url('setting/panduan-sistem') }}/" + id + "/destroy",
            onSuccess: () => panduanTable.ajax.reload(null, false)
        });
    }

    function hapusThumbMainPanduan(id) {
        App.confirmDelete({
            title: 'Hapus Thumbnail?',
            message: 'Thumbnail panduan akan dihapus.',
            url: "{{ url('setting/panduan-sistem') }}/" + id + "/file-upload",
            onSuccess: () => {
                if (window.Livewire) Livewire.dispatch('dataPanduanSistem', { panduanSistemId: id, dataPanduanSistemId: id });
            }
        });
    }

    function hapusLampiranMainPanduan(fileId, panduanId) {
        App.confirmDelete({
            title: 'Hapus Lampiran?',
            message: 'File lampiran ini akan dihapus dari panduan.',
            url: "{{ url('setting/panduan-sistem') }}/" + fileId + "/lampiran-file",
            onSuccess: () => {
                if (window.Livewire) Livewire.dispatch('dataPanduanSistem', { panduanSistemId: panduanId, dataPanduanSistemId: panduanId });
            }
        });
    }

    $(function () {
        panduanTable = $('#panduan-sistem-table').DataTable({
            processing: true,
            serverSide: true,
            language: App.dataTableLanguage,
            ajax: {
                url: "{{ route('panduan-sistem.datatable') }}",
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': App.csrfToken() }
            },
            columns: [
                { data: 'judul', name: 'judul' },
                { data: 'deskripsi', name: 'deskripsi' },
                { data: 'detailPanduan', name: 'detailPanduan', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
            ]
        });

        document.getElementById('form_panduan').addEventListener('submit', function (e) {
            e.preventDefault();
            const id = document.getElementById('panduan_id').value;
            const url = id
                ? "{{ url('setting/panduan-sistem') }}/" + id + "/update"
                : "{{ route('panduan-sistem.store') }}";
            App.submitAjaxForm({
                form: this,
                url: url,
                method: id ? 'PUT' : 'POST',
                onSuccess: () => {
                    App.closeModal('modal_panduan');
                    panduanTable.ajax.reload(null, false);
                }
            });
        });
    });
</script>
@endpush
