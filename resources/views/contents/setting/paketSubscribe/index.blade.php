@extends('layouts.app')

@section('title', 'Paket Subscribe Instansi')

@section('content')
    <x-page-header title="Paket Subscribe Instansi"
                   subtitle="Kelola paket langganan dan masa aktif akun instansi">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openPaketModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Paket
            </button>
        </x-slot:actions>
    </x-page-header>

    @include('contents.setting.partials.subscribeTabs', ['activeTab' => 'instansi'])

    <x-datatable-card title="Daftar Paket Subscribe Instansi" table-id="paket-subscribe-table">
        <x-slot:thead>
            <tr>
                <th>Nama Paket</th>
                <th>Masa Aktif (Hari)</th>
                <th class="w-28 text-end">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    <x-modal id="modal_paket_subscribe" title="Tambah Paket Subscribe">
        <form id="form_paket_subscribe" class="flex flex-col gap-4">
            <input type="hidden" id="paket_id" name="id" />

            <div>
                <label class="kt-form-label" for="paket_nama">Nama Paket <span class="text-destructive">*</span></label>
                <input type="text" id="paket_nama" name="namaPaket" class="kt-input w-full" placeholder="Contoh: Paket Tahunan Instansi" />
                <p class="text-xs text-destructive mt-1 hidden" data-error="namaPaket"></p>
            </div>

            <div>
                <label class="kt-form-label" for="paket_lama">Lama Masa Subscribe (Hari) <span class="text-destructive">*</span></label>
                <input type="number" id="paket_lama" name="lamaMasaSubscribe" min="1" class="kt-input w-full tabular-nums" placeholder="365" />
                <p class="text-xs text-destructive mt-1 hidden" data-error="lamaMasaSubscribe"></p>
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
    let paketTable;

    function openPaketModal() {
        const form = document.getElementById('form_paket_subscribe');
        form.reset();
        document.getElementById('paket_id').value = '';
        document.querySelector('#modal_paket_subscribe .kt-modal-title').textContent = 'Tambah Paket Subscribe';
        App.clearFormErrors(form);
        App.openModal('modal_paket_subscribe');
    }

    function editPaketSubscribe(id) {
        const form = document.getElementById('form_paket_subscribe');
        App.clearFormErrors(form);
        fetch("{{ url('setting/paket-subscribe') }}/" + id + "/edit", {
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(res => {
            if (res.code === 200 && res.response) {
                document.getElementById('paket_id').value = id;
                document.getElementById('paket_nama').value = res.response.nama_paket || '';
                document.getElementById('paket_lama').value = res.response.lama_masa_subscribe || '';
                document.querySelector('#modal_paket_subscribe .kt-modal-title').textContent = 'Edit Paket Subscribe';
                App.openModal('modal_paket_subscribe');
            }
        });
    }

    function hapusPaketSubscribe(id) {
        App.confirmDelete({
            title: 'Hapus Paket Subscribe?',
            message: 'Paket langganan ini akan dihapus permanen.',
            url: "{{ url('setting/paket-subscribe') }}/" + id + "/destroy",
            onSuccess: () => paketTable.ajax.reload(null, false)
        });
    }

    $(function () {
        paketTable = $('#paket-subscribe-table').DataTable({
            processing: true,
            serverSide: true,
            language: App.dataTableLanguage,
            ajax: {
                url: "{{ route('setting.paket-subscribe.datatable') }}",
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': App.csrfToken() }
            },
            columns: [
                { data: 'nama_paket', name: 'nama_paket' },
                { data: 'lama_masa_subscribe', name: 'lama_masa_subscribe', className: 'tabular-nums' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
            ]
        });

        document.getElementById('form_paket_subscribe').addEventListener('submit', function (e) {
            e.preventDefault();
            const id = document.getElementById('paket_id').value;
            const url = id
                ? "{{ url('setting/paket-subscribe') }}/" + id + "/update"
                : "{{ route('setting.paket-subscribe.store') }}";
            App.submitAjaxForm({
                form: this,
                url: url,
                method: id ? 'PUT' : 'POST',
                onSuccess: () => {
                    App.closeModal('modal_paket_subscribe');
                    paketTable.ajax.reload(null, false);
                }
            });
        });
    });
</script>
@endpush
