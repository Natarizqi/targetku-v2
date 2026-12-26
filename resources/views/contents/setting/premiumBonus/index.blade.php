@extends('layouts.app')

@section('title', 'Premium Bonus')

@section('content')
    <x-page-header title="Premium Bonus"
                   subtitle="Kelola materi bonus premium, thumbnail, dan file lampiran untuk pengguna aktif">
        <x-slot:actions>
            <a href="{{ route('list-premium-bonus.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-eye text-sm"></i>
                Lihat Katalog
            </a>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openBonusModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Bonus
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Premium Bonus" table-id="premium-bonus-table">
        <x-slot:thead>
            <tr>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th class="w-28">Unggulan</th>
                <th class="w-28">Detail</th>
                <th class="w-28 text-end">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    {{-- Modal CRUD --}}
    <x-modal id="modal_bonus" title="Tambah Premium Bonus" size="max-w-xl">
        <form id="form_bonus" class="flex flex-col gap-4">
            <input type="hidden" id="bonus_id" name="id" />
            <input type="hidden" id="bonus_folderFile" name="folderFile" />
            <input type="hidden" id="bonus_folderLampiran" name="folderLampiran" />

            <div>
                <label class="kt-form-label" for="bonus_judul">Judul Bonus <span class="text-destructive">*</span></label>
                <input type="text" id="bonus_judul" name="judulBonus" class="kt-input w-full" placeholder="Masukkan judul bonus" />
                <p class="text-xs text-destructive mt-1 hidden" data-error="judulBonus"></p>
            </div>

            <div>
                <label class="kt-form-label" for="bonus_unggulan">Tampilkan sebagai Unggulan</label>
                <select id="bonus_unggulan" name="unggulanType" class="kt-select w-full">
                    <option value="tidak">Tidak</option>
                    <option value="ya">Ya (Unggulan)</option>
                </select>
                <p class="text-xs text-destructive mt-1 hidden" data-error="unggulanType"></p>
            </div>

            <div>
                <label class="kt-form-label" for="bonus_deskripsi">Deskripsi <span class="text-destructive">*</span></label>
                <textarea id="bonus_deskripsi" name="deskripsiBonus" rows="4" class="kt-textarea w-full" placeholder="Tuliskan penjelasan materi bonus..."></textarea>
                <p class="text-xs text-destructive mt-1 hidden" data-error="deskripsiBonus"></p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="kt-form-label" for="bonus_thumb_input">Thumbnail Gambar</label>
                    <input type="file" id="bonus_thumb_input" accept="image/*" class="kt-input w-full py-1.5" onchange="uploadBonusThumb(this)" />
                    <p id="bonus_thumb_status" class="text-xs text-muted-foreground mt-1">Format JPG/PNG/WEBP.</p>
                </div>
                <div>
                    <label class="kt-form-label" for="bonus_lampiran_input">File Lampiran</label>
                    <input type="file" id="bonus_lampiran_input" class="kt-input w-full py-1.5" onchange="uploadBonusLampiran(this)" />
                    <p id="bonus_lampiran_status" class="text-xs text-muted-foreground mt-1">PDF/DOCX/XLSX/ZIP.</p>
                </div>
            </div>

            <div class="flex flex-col gap-3">
                @livewire('setting.premium-bonus-thumbnail')
                @livewire('setting.premium-bonus-lampiran-file')
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Detail --}}
    <x-modal id="modal_detail_bonus" title="Detail Premium Bonus" size="max-w-xl">
        @livewire('setting.detail-premium-bonus')
        <div class="flex justify-end pt-4 mt-4 border-t border-border">
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
        </div>
    </x-modal>
@endsection

@push('scripts')
<script>
    let bonusTable;

    function randomBonusKey() {
        return 'tmp_' + Date.now() + '_' + Math.random().toString(36).slice(2, 8);
    }

    function openBonusModal() {
        const form = document.getElementById('form_bonus');
        form.reset();
        document.getElementById('bonus_id').value = '';
        document.getElementById('bonus_folderFile').value = randomBonusKey();
        document.getElementById('bonus_folderLampiran').value = randomBonusKey();
        document.getElementById('bonus_thumb_status').textContent = 'Format JPG/PNG/WEBP.';
        document.getElementById('bonus_lampiran_status').textContent = 'PDF/DOCX/XLSX/ZIP.';
        document.querySelector('#modal_bonus .kt-modal-title').textContent = 'Tambah Premium Bonus';
        App.clearFormErrors(form);
        if (window.Livewire) {
            Livewire.dispatch('dataPremiumBonus', { premiumBonusId: null, dataPremiumBonusId: null });
        }
        App.openModal('modal_bonus');
    }

    function uploadBonusThumb(input) {
        if (!input.files || !input.files[0]) return;
        const fd = new FormData();
        fd.append('file-upload', input.files[0]);
        fd.append('folderFile', document.getElementById('bonus_folderFile').value);
        document.getElementById('bonus_thumb_status').textContent = 'Mengunggah...';
        fetch("{{ route('premium-bonus.file-upload.store') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Accept': 'application/json' },
            body: fd
        })
        .then(r => r.json())
        .then(res => {
            document.getElementById('bonus_thumb_status').textContent = res.code === 200 ? 'Thumbnail siap disimpan.' : (res.message || 'Gagal.');
            App.toast(res.message || 'Selesai.', res.code === 200 ? 'success' : 'error');
        });
    }

    function uploadBonusLampiran(input) {
        if (!input.files || !input.files[0]) return;
        const fd = new FormData();
        fd.append('lampiran-file', input.files[0]);
        fd.append('folderLampiran', document.getElementById('bonus_folderLampiran').value);
        document.getElementById('bonus_lampiran_status').textContent = 'Mengunggah...';
        fetch("{{ route('premium-bonus.lampiran-file.store') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Accept': 'application/json' },
            body: fd
        })
        .then(r => r.json())
        .then(res => {
            document.getElementById('bonus_lampiran_status').textContent = res.code === 200 ? 'Lampiran siap disimpan.' : (res.message || 'Gagal.');
            App.toast(res.message || 'Selesai.', res.code === 200 ? 'success' : 'error');
        });
    }

    function editBonus(id) {
        const form = document.getElementById('form_bonus');
        App.clearFormErrors(form);
        document.getElementById('bonus_folderFile').value = randomBonusKey();
        document.getElementById('bonus_folderLampiran').value = randomBonusKey();
        fetch("{{ url('setting/premium-bonus') }}/" + id + "/edit", { headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(res => {
                if (res.code === 200 && res.response) {
                    document.getElementById('bonus_id').value = id;
                    document.getElementById('bonus_judul').value = res.response.judulBonus || '';
                    document.getElementById('bonus_deskripsi').value = res.response.deskripsiBonus || '';
                    document.getElementById('bonus_unggulan').value = res.response.unggulanType || 'tidak';
                    document.querySelector('#modal_bonus .kt-modal-title').textContent = 'Edit Premium Bonus';
                    if (window.Livewire) {
                        Livewire.dispatch('dataPremiumBonus', { premiumBonusId: id, dataPremiumBonusId: id });
                    }
                    App.openModal('modal_bonus');
                }
            });
    }

    function detailBonus(id) {
        if (window.Livewire) Livewire.dispatch('dataPremiumBonus', { id: id });
        App.openModal('modal_detail_bonus');
    }

    function hapusBonus(id) {
        App.confirmDelete({
            title: 'Hapus Premium Bonus?',
            message: 'Data bonus beserta thumbnail dan lampiran akan dihapus permanen.',
            url: "{{ url('setting/premium-bonus') }}/" + id + "/destroy",
            onSuccess: () => bonusTable.ajax.reload(null, false)
        });
    }

    function hapusThumbMainBonus(id) {
        App.confirmDelete({
            title: 'Hapus Thumbnail?',
            message: 'Thumbnail bonus akan dihapus.',
            url: "{{ url('setting/premium-bonus') }}/" + id + "/file-upload",
            onSuccess: () => {
                if (window.Livewire) Livewire.dispatch('dataPremiumBonus', { premiumBonusId: id, dataPremiumBonusId: id });
            }
        });
    }

    function hapusLampiranMainBonus(fileId, bonusId) {
        App.confirmDelete({
            title: 'Hapus Lampiran?',
            message: 'File lampiran ini akan dihapus dari bonus.',
            url: "{{ url('setting/premium-bonus') }}/" + fileId + "/lampiran-file",
            onSuccess: () => {
                if (window.Livewire) Livewire.dispatch('dataPremiumBonus', { premiumBonusId: bonusId, dataPremiumBonusId: bonusId });
            }
        });
    }

    $(function () {
        bonusTable = $('#premium-bonus-table').DataTable({
            processing: true,
            serverSide: true,
            language: App.dataTableLanguage,
            ajax: {
                url: "{{ route('premium-bonus.datatable') }}",
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': App.csrfToken() }
            },
            columns: [
                { data: 'judulBonus', name: 'judul' },
                { data: 'deskripsiBonus', name: 'deskripsi' },
                { data: 'bonusUnggulan', name: 'unggulan' },
                { data: 'detailPremiumBonus', name: 'detailPremiumBonus', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
            ]
        });

        document.getElementById('form_bonus').addEventListener('submit', function (e) {
            e.preventDefault();
            const id = document.getElementById('bonus_id').value;
            const url = id
                ? "{{ url('setting/premium-bonus') }}/" + id + "/update"
                : "{{ route('premium-bonus.store') }}";
            App.submitAjaxForm({
                form: this,
                url: url,
                method: id ? 'PUT' : 'POST',
                onSuccess: () => {
                    App.closeModal('modal_bonus');
                    bonusTable.ajax.reload(null, false);
                }
            });
        });
    });
</script>
@endpush
