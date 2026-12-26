@extends('layouts.app')

@section('title', 'Promosi Produk')

@section('content')
    <x-page-header title="Promosi Produk"
                   subtitle="Kelola materi promosi produk dan penawaran khusus untuk pengguna">
        <x-slot:actions>
            <a href="{{ route('list-promosi-produk.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-eye text-sm"></i>
                Lihat Katalog
            </a>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openPromosiModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Promosi
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Promosi Produk" table-id="promosi-produk-table">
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
    <x-modal id="modal_promosi" title="Tambah Promosi Produk" size="max-w-xl">
        <form id="form_promosi" class="flex flex-col gap-4">
            <input type="hidden" id="promosi_id" name="id" />
            <input type="hidden" id="promosi_folderFile" name="folderFile" />

            <div>
                <label class="kt-form-label" for="promosi_judul">Judul Promosi <span class="text-destructive">*</span></label>
                <input type="text" id="promosi_judul" name="judul" class="kt-input w-full" placeholder="Masukkan judul promosi" />
                <p class="text-xs text-destructive mt-1 hidden" data-error="judul"></p>
            </div>

            <div>
                <label class="kt-form-label" for="promosi_deskripsi">Deskripsi <span class="text-destructive">*</span></label>
                <textarea id="promosi_deskripsi" name="deskripsi" rows="4" class="kt-textarea w-full" placeholder="Tuliskan detail promosi produk..."></textarea>
                <p class="text-xs text-destructive mt-1 hidden" data-error="deskripsi"></p>
            </div>

            <div>
                <label class="kt-form-label" for="promosi_thumb_input">Thumbnail Gambar</label>
                <input type="file" id="promosi_thumb_input" accept="image/*" class="kt-input w-full py-1.5" onchange="uploadPromosiThumb(this)" />
                <p id="promosi_thumb_status" class="text-xs text-muted-foreground mt-1">Opsional — format JPG/PNG/WEBP.</p>
                <div class="mt-2">
                    @livewire('setting.promosi-produk-thumbnail')
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Detail --}}
    <x-modal id="modal_detail_promosi" title="Detail Promosi Produk" size="max-w-xl">
        @livewire('setting.detail-promosi-produk')
        <div class="flex justify-end pt-4 mt-4 border-t border-border">
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
        </div>
    </x-modal>
@endsection

@push('scripts')
<script>
    let promosiTable;

    function randomFolderKey() {
        return 'tmp_' + Date.now() + '_' + Math.random().toString(36).slice(2, 8);
    }

    function openPromosiModal() {
        const form = document.getElementById('form_promosi');
        form.reset();
        document.getElementById('promosi_id').value = '';
        document.getElementById('promosi_folderFile').value = randomFolderKey();
        document.getElementById('promosi_thumb_status').textContent = 'Opsional — format JPG/PNG/WEBP.';
        document.querySelector('#modal_promosi .kt-modal-title').textContent = 'Tambah Promosi Produk';
        App.clearFormErrors(form);
        if (window.Livewire) Livewire.dispatch('dataPromosiProduk', { promosiProdukId: null });
        App.openModal('modal_promosi');
    }

    function uploadPromosiThumb(input) {
        if (!input.files || !input.files[0]) return;
        const fd = new FormData();
        fd.append('file-upload', input.files[0]);
        fd.append('folderFile', document.getElementById('promosi_folderFile').value);
        document.getElementById('promosi_thumb_status').textContent = 'Mengunggah thumbnail...';

        fetch("{{ route('promosi-produk.file-upload.store') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Accept': 'application/json' },
            body: fd
        })
        .then(r => r.json())
        .then(res => {
            if (res.code === 200) {
                document.getElementById('promosi_thumb_status').textContent = 'Thumbnail siap disimpan: ' + (res.response?.filename || 'OK');
                App.toast(res.message || 'Thumbnail diunggah.', 'success');
            } else {
                document.getElementById('promosi_thumb_status').textContent = res.message || 'Gagal mengunggah thumbnail.';
                App.toast(res.message || 'Gagal mengunggah thumbnail.', 'error');
            }
        });
    }

    function editPromosi(id) {
        const form = document.getElementById('form_promosi');
        App.clearFormErrors(form);
        document.getElementById('promosi_folderFile').value = randomFolderKey();
        document.getElementById('promosi_thumb_status').textContent = 'Unggah gambar baru jika ingin mengganti thumbnail.';
        fetch("{{ url('setting/promosi-produk') }}/" + id + "/edit", { headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(res => {
                if (res.code === 200 && res.response) {
                    document.getElementById('promosi_id').value = id;
                    document.getElementById('promosi_judul').value = res.response.judul || '';
                    document.getElementById('promosi_deskripsi').value = res.response.deskripsi || '';
                    document.querySelector('#modal_promosi .kt-modal-title').textContent = 'Edit Promosi Produk';
                    if (window.Livewire) Livewire.dispatch('dataPromosiProduk', { promosiProdukId: id });
                    App.openModal('modal_promosi');
                }
            });
    }

    function detailPromosi(id) {
        if (window.Livewire) Livewire.dispatch('dataPromosiProduk', { id: id });
        App.openModal('modal_detail_promosi');
    }

    function hapusPromosi(id) {
        App.confirmDelete({
            title: 'Hapus Promosi Produk?',
            message: 'Data promosi beserta thumbnail akan dihapus permanen.',
            url: "{{ url('setting/promosi-produk') }}/" + id + "/destroy",
            onSuccess: () => promosiTable.ajax.reload(null, false)
        });
    }

    function hapusThumbMainPromosi(id) {
        App.confirmDelete({
            title: 'Hapus Thumbnail?',
            message: 'Thumbnail promosi akan dihapus dari server.',
            url: "{{ url('setting/promosi-produk') }}/" + id + "/file-upload",
            onSuccess: () => {
                if (window.Livewire) Livewire.dispatch('dataPromosiProduk', { promosiProdukId: id });
            }
        });
    }

    $(function () {
        promosiTable = $('#promosi-produk-table').DataTable({
            processing: true,
            serverSide: true,
            language: App.dataTableLanguage,
            ajax: {
                url: "{{ route('promosi-produk.datatable') }}",
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': App.csrfToken() }
            },
            columns: [
                { data: 'judulPromosi', name: 'judul' },
                { data: 'deskripsiPromosi', name: 'deskripsi' },
                { data: 'detailPromosiProduk', name: 'detailPromosiProduk', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
            ]
        });

        document.getElementById('form_promosi').addEventListener('submit', function (e) {
            e.preventDefault();
            const id = document.getElementById('promosi_id').value;
            const url = id
                ? "{{ url('setting/promosi-produk') }}/" + id + "/update"
                : "{{ route('promosi-produk.store') }}";
            App.submitAjaxForm({
                form: this,
                url: url,
                method: id ? 'PUT' : 'POST',
                onSuccess: () => {
                    App.closeModal('modal_promosi');
                    promosiTable.ajax.reload(null, false);
                }
            });
        });
    });
</script>
@endpush
