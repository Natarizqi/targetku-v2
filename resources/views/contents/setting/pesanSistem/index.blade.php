@extends('layouts.app')

@section('title', 'Pesan Sistem')

@section('content')
    <x-page-header title="Pesan Sistem"
                   subtitle="Kelola teks pengumuman singkat dan pemberitahuan akun nonaktif">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openPesanModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Pesan
            </button>
        </x-slot:actions>
    </x-page-header>

    @include('contents.setting.partials.systemTabs', ['activeTab' => 'pesan'])

    <x-datatable-card title="Daftar Pesan Sistem" table-id="pesan-sistem-table">
        <x-slot:thead>
            <tr>
                <th>Jenis Pesan</th>
                <th>Isi Pesan</th>
                <th class="w-28 text-end">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    <x-modal id="modal_pesan_sistem" title="Tambah Pesan Sistem">
        <form id="form_pesan_sistem" class="flex flex-col gap-4">
            <input type="hidden" id="pesan_id" name="id" />
            <input type="hidden" name="kategoriParameter" value="pesan_sistem" />

            <div>
                <label class="kt-form-label" for="pesan_namaParameter">Jenis Pesan <span class="text-destructive">*</span></label>
                <select id="pesan_namaParameter" name="namaParameter" class="kt-select w-full">
                    <option value="">Pilih jenis pesan...</option>
                    @foreach($namaPesan as $item)
                        <option value="{{ $item['nama_parameter'] }}">{{ $item['judul'] }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-destructive mt-1 hidden" data-error="namaParameter"></p>
            </div>

            <div>
                <label class="kt-form-label" for="pesan_isi">Isi Pesan <span class="text-destructive">*</span></label>
                <textarea id="pesan_isi" name="isi" rows="4" class="kt-textarea w-full" placeholder="Tulis pesan sistem..."></textarea>
                <p class="text-xs text-destructive mt-1 hidden" data-error="isi"></p>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
            </div>
        </form>
    </x-modal>
@endsection

@push('scripts')
<script>
    let pesanTable;

    function openPesanModal() {
        const form = document.getElementById('form_pesan_sistem');
        form.reset();
        document.getElementById('pesan_id').value = '';
        document.querySelector('#modal_pesan_sistem .kt-modal-title').textContent = 'Tambah Pesan Sistem';
        App.clearFormErrors(form);
        App.openModal('modal_pesan_sistem');
    }

    function editPesanSistem(id) {
        const form = document.getElementById('form_pesan_sistem');
        App.clearFormErrors(form);
        fetch("{{ url('setting/pesan-sistem') }}/" + id + "/edit", {
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(res => {
            if (res.code === 200 && res.response) {
                document.getElementById('pesan_id').value = id;
                document.getElementById('pesan_namaParameter').value = res.response.namaParameter || '';
                document.getElementById('pesan_isi').value = res.response.isi || '';
                document.querySelector('#modal_pesan_sistem .kt-modal-title').textContent = 'Edit Pesan Sistem';
                App.openModal('modal_pesan_sistem');
            } else {
                App.toast(res.message || 'Data tidak ditemukan.', 'error');
            }
        });
    }

    function hapusPesanSistem(id) {
        App.confirmDelete({
            title: 'Hapus Pesan Sistem?',
            message: 'Pesan ini akan dihapus dari konfigurasi sistem.',
            url: "{{ url('setting/pesan-sistem') }}/" + id + "/destroy",
            onSuccess: () => pesanTable.ajax.reload(null, false)
        });
    }

    $(function () {
        pesanTable = $('#pesan-sistem-table').DataTable({
            processing: true,
            serverSide: true,
            language: App.dataTableLanguage,
            ajax: {
                url: "{{ route('setting.pesan-sistem.datatable') }}",
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': App.csrfToken() }
            },
            columns: [
                { data: 'nama_parameter', name: 'nama_parameter' },
                { data: 'isi', name: 'isi' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
            ]
        });

        document.getElementById('form_pesan_sistem').addEventListener('submit', function (e) {
            e.preventDefault();
            const id = document.getElementById('pesan_id').value;
            const url = id
                ? "{{ url('setting/pesan-sistem') }}/" + id + "/update"
                : "{{ route('setting.pesan-sistem.store') }}";
            App.submitAjaxForm({
                form: this,
                url: url,
                method: id ? 'PUT' : 'POST',
                onSuccess: () => {
                    App.closeModal('modal_pesan_sistem');
                    pesanTable.ajax.reload(null, false);
                }
            });
        });
    });
</script>
@endpush
