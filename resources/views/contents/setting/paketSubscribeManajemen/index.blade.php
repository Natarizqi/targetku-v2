@extends('layouts.app')

@section('title', 'Paket Subscribe Manajemen')

@section('content')
    <x-page-header title="Paket Subscribe Manajemen"
                   subtitle="Kelola paket langganan dan masa aktif akun personel manajemen">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openPaketManajemenModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Paket
            </button>
        </x-slot:actions>
    </x-page-header>

    @include('contents.setting.partials.subscribeTabs', ['activeTab' => 'manajemen'])

    <x-datatable-card title="Daftar Paket Subscribe Manajemen" table-id="paket-subscribe-manajemen-table">
        <x-slot:thead>
            <tr>
                <th>Nama Paket</th>
                <th>Masa Aktif (Hari)</th>
                <th class="w-28 text-end">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    <x-modal id="modal_paket_manajemen" title="Tambah Paket Subscribe Manajemen">
        <form id="form_paket_manajemen" class="flex flex-col gap-4">
            <input type="hidden" id="paket_m_id" name="id" />

            <div>
                <label class="kt-form-label" for="paket_m_nama">Nama Paket <span class="text-destructive">*</span></label>
                <input type="text" id="paket_m_nama" name="namaPaket" class="kt-input w-full" placeholder="Contoh: Paket Manajemen 1 Tahun" />
                <p class="text-xs text-destructive mt-1 hidden" data-error="namaPaket"></p>
            </div>

            <div>
                <label class="kt-form-label" for="paket_m_lama">Lama Masa Subscribe (Hari) <span class="text-destructive">*</span></label>
                <input type="number" id="paket_m_lama" name="lamaMasaSubscribe" min="1" class="kt-input w-full tabular-nums" placeholder="365" />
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
    let paketManajemenTable;

    function openPaketManajemenModal() {
        const form = document.getElementById('form_paket_manajemen');
        form.reset();
        document.getElementById('paket_m_id').value = '';
        document.querySelector('#modal_paket_manajemen .kt-modal-title').textContent = 'Tambah Paket Subscribe Manajemen';
        App.clearFormErrors(form);
        App.openModal('modal_paket_manajemen');
    }

    function editPaketManajemen(id) {
        const form = document.getElementById('form_paket_manajemen');
        App.clearFormErrors(form);
        fetch("{{ url('setting/paket-subscribe-manajemen') }}/" + id + "/edit", {
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(res => {
            if (res.code === 200 && res.response) {
                document.getElementById('paket_m_id').value = id;
                document.getElementById('paket_m_nama').value = res.response.nama_paket || '';
                document.getElementById('paket_m_lama').value = res.response.lama_masa_subscribe || '';
                document.querySelector('#modal_paket_manajemen .kt-modal-title').textContent = 'Edit Paket Subscribe Manajemen';
                App.openModal('modal_paket_manajemen');
            }
        });
    }

    function hapusPaketManajemen(id) {
        App.confirmDelete({
            title: 'Hapus Paket Subscribe Manajemen?',
            message: 'Paket langganan manajemen ini akan dihapus permanen.',
            url: "{{ url('setting/paket-subscribe-manajemen') }}/" + id + "/destroy",
            onSuccess: () => paketManajemenTable.ajax.reload(null, false)
        });
    }

    $(function () {
        paketManajemenTable = $('#paket-subscribe-manajemen-table').DataTable({
            processing: true,
            serverSide: true,
            language: App.dataTableLanguage,
            ajax: {
                url: "{{ route('setting.paket-subscribe-manajemen.datatable') }}",
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': App.csrfToken() }
            },
            columns: [
                { data: 'nama_paket', name: 'nama_paket' },
                { data: 'lama_masa_subscribe', name: 'lama_masa_subscribe', className: 'tabular-nums' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
            ]
        });

        document.getElementById('form_paket_manajemen').addEventListener('submit', function (e) {
            e.preventDefault();
            const id = document.getElementById('paket_m_id').value;
            const url = id
                ? "{{ url('setting/paket-subscribe-manajemen') }}/" + id + "/update"
                : "{{ route('setting.paket-subscribe-manajemen.store') }}";
            App.submitAjaxForm({
                form: this,
                url: url,
                method: id ? 'PUT' : 'POST',
                onSuccess: () => {
                    App.closeModal('modal_paket_manajemen');
                    paketManajemenTable.ajax.reload(null, false);
                }
            });
        });
    });
</script>
@endpush
