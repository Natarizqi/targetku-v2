@extends('layouts.app')

@section('title', 'Pekerjaan Program Kerja')

@section('content')
    @livewire('program-kerja.header-program-kerja', ['programKerjaId' => $programKerja->id])

    <x-datatable-card title="Daftar Pekerjaan" tableId="table_pekerjaan">
        <x-slot:toolbar>
            <a href="{{ route('program-kerja.pekerjaan.export-excel', $programKerja->id) }}" target="_blank" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-file-down text-sm"></i>
                Excel
            </a>
            <a href="{{ route('program-kerja.pekerjaan.export-pdf', $programKerja->id) }}" target="_blank" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-printer text-sm"></i>
                PDF
            </a>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" onclick="App.openModal('modal_import_pekerjaan')">
                <i class="ki-filled ki-file-up text-sm"></i>
                Impor
            </button>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openPekerjaanModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Pekerjaan
            </button>
        </x-slot:toolbar>

        <x-slot:thead>
            <tr>
                <th>Pekerjaan</th>
                <th>Batas Waktu</th>
                <th>Leader</th>
                <th>Anggaran &amp; Biaya</th>
                <th>Prioritas</th>
                <th>Status</th>
                <th>Validasi</th>
                <th class="w-[150px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    {{-- Modal Create / Edit Pekerjaan --}}
    <x-modal id="modal_pekerjaan" title="Tambah Pekerjaan" size="max-w-[660px]">
        <form id="form_pekerjaan" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="pekerjaan_id" value="" />

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="namaPekerjaan">Nama Pekerjaan</label>
                <input type="text" id="namaPekerjaan" name="namaPekerjaan" class="kt-input" placeholder="Judul pekerjaan" required />
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="leaderPekerjaan">Penanggung Jawab (Leader)</label>
                    <select id="leaderPekerjaan" name="leaderPekerjaan" class="kt-select" required>
                        <option value="">Pilih Leader</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="kpiPekerjaan">KPI Terkait (opsional)</label>
                    <select id="kpiPekerjaan" name="kpiPekerjaan" class="kt-select">
                        <option value="">Tidak dihubungkan</option>
                        @foreach($listKpi as $k)
                            <option value="{{ $k->id }}">{{ $k->namaKpi ? $k->namaKpi->nama : $k->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="prioritasPekerjaan">Prioritas</label>
                    <select id="prioritasPekerjaan" name="prioritasPekerjaan" class="kt-select" required>
                        @foreach($prioritas as $pr)
                            <option value="{{ $pr->id }}">{{ $pr->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="pekerjaan_batasWaktu">Batas Waktu</label>
                    <input type="date" id="pekerjaan_batasWaktu" name="batasWaktu" class="kt-input tabular-nums" required />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="anggaranBiayaPekerjaan">Anggaran (Rp)</label>
                    <input type="number" id="anggaranBiayaPekerjaan" name="anggaranBiayaPekerjaan" class="kt-input tabular-nums" min="0" value="0" required />
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="pekerjaan_status">Status Pekerjaan</label>
                <select id="pekerjaan_status" name="statusPekerjaan" class="kt-select" required>
                    <option value="list">Daftar Tunggu</option>
                    <option value="open">Pekerjaan Bisa Dimulai</option>
                    <option value="on progress">Sedang Dikerjakan</option>
                    <option value="done">Selesai</option>
                    <option value="hold">Ditunda</option>
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="pekerjaan_catatan">Catatan / Deskripsi</label>
                <textarea id="pekerjaan_catatan" name="catatan" rows="3" class="kt-textarea" placeholder="Detail pekerjaan"></textarea>
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Update Biaya Realisasi --}}
    <x-modal id="modal_biaya_pekerjaan" title="Input Realisasi Biaya Pekerjaan" size="max-w-[440px]">
        <form id="form_biaya_pekerjaan" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="biaya_pekerjaan_id" value="" />
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="biayaPekerjaan">Realisasi Biaya (Rp)</label>
                <input type="number" id="biayaPekerjaan" name="biayaPekerjaan" class="kt-input tabular-nums" min="0" required />
            </div>
            <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan Biaya</button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Dokumen Pendukung Pekerjaan --}}
    <x-modal id="modal_dokumen_pekerjaan" title="Dokumen Pendukung Pekerjaan" size="max-w-[580px]">
        <form id="form_upload_dokumen_pekerjaan" class="flex flex-col gap-3 mb-4" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="dokumen_pekerjaan_id" name="pekerjaan" value="" />
            <div class="flex gap-2 items-center">
                <input type="file" id="filePendukung" name="filePendukung" class="kt-input pt-2 grow" required />
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm shrink-0">Unggah</button>
            </div>
        </form>
        @livewire('program-kerja.file-pendukung')
        <x-slot:footer>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
        </x-slot:footer>
    </x-modal>

    {{-- Modal Impor Excel Pekerjaan --}}
    <x-modal id="modal_import_pekerjaan" title="Impor Pekerjaan (Excel)" size="max-w-[480px]">
        <form id="form_import_pekerjaan" class="flex flex-col gap-4" enctype="multipart/form-data">
            @csrf
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="file_import_pekerjaan">File Excel (.xlsx / .xls)</label>
                <input type="file" id="file_import_pekerjaan" name="fileImport" class="kt-input pt-2" accept=".xlsx,.xls" required />
                <a href="{{ asset('assets/media/template/TemplateImportPekerjaan.xlsx') }}" class="text-xs kt-link mt-1 inline-flex items-center gap-1" download>
                    <i class="ki-filled ki-file-down text-xs"></i>
                    Unduh Template Import Pekerjaan
                </a>
            </div>
            <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Proses Impor</button>
            </div>
        </form>
    </x-modal>
@endsection

@push('scripts')
<script>
const PROKER_ID = {{ $programKerja->id }};

const loadPekerjaanLeader = async (selectedId = '') => {
    const select = document.getElementById('leaderPekerjaan');
    select.innerHTML = '<option value="">Memuat...</option>';
    try {
        const res = await fetch('{{ route('program-kerja.pekerjaan.pilih-leader', $programKerja->id) }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({ search: '' }),
        });
        const data = await res.json();
        select.innerHTML = '<option value="">Pilih Leader</option>';
        const items = Array.isArray(data.response) ? data.response : (data.response?.data || []);
        items.forEach((u) => {
            const opt = document.createElement('option');
            opt.value = u.id;
            opt.textContent = u.nama_lengkap || u.name || u.text;
            if (String(selectedId) === String(u.id)) opt.selected = true;
            select.appendChild(opt);
        });
    } catch {
        select.innerHTML = '<option value="">Pilih Leader</option>';
    }
};

document.addEventListener('DOMContentLoaded', () => {
    $('#table_pekerjaan').DataTable({
        ajax: { url: '{{ route('program-kerja.pekerjaan.datatable', $programKerja->id) }}', type: 'POST' },
        columns: [
            { data: 'namaPekerjaan', name: 'judul' },
            { data: 'batasWaktu', name: 'batas_waktu' },
            { data: 'leaderPekerjaan', name: 'leaderPekerjaan', orderable: false, searchable: false },
            { data: 'biaya', name: 'biaya', searchable: false },
            { data: 'prioritasPekerjaan', name: 'prioritas_id', orderable: false, searchable: false },
            { data: 'statusPekerjaan', name: 'status_pekerjaan', orderable: false, searchable: false },
            { data: 'validasi', name: 'status_validasi', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    document.getElementById('form_pekerjaan').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('pekerjaan_id').value;
        await App.submitAjaxForm(e.target, {
            url: id
                ? `{{ url('program-kerja') }}/${PROKER_ID}/pekerjaan/${id}/update`
                : '{{ route('program-kerja.pekerjaan.store', $programKerja->id) }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_pekerjaan',
            modalId: 'modal_pekerjaan',
            onSuccess: () => { if (window.Livewire) window.Livewire.dispatch('updateData'); },
        });
    });

    document.getElementById('form_biaya_pekerjaan').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('biaya_pekerjaan_id').value;
        await App.submitAjaxForm(e.target, {
            url: `{{ url('program-kerja') }}/${PROKER_ID}/pekerjaan/${id}/update-biaya`,
            method: 'PUT',
            tableSelector: '#table_pekerjaan',
            modalId: 'modal_biaya_pekerjaan',
        });
    });

    document.getElementById('form_upload_dokumen_pekerjaan').addEventListener('submit', async (e) => {
        e.preventDefault();
        const pekId = document.getElementById('dokumen_pekerjaan_id').value;
        await App.submitAjaxForm(e.target, {
            url: '{{ route('program-kerja.dokumen.upload.store', $programKerja->id) }}',
            method: 'POST',
            onSuccess: () => {
                e.target.reset();
                document.getElementById('dokumen_pekerjaan_id').value = pekId;
                if (window.Livewire) window.Livewire.dispatch('dataPekerjaan', { pekerjaanId: pekId });
            },
        });
    });

    document.getElementById('form_import_pekerjaan').addEventListener('submit', async (e) => {
        e.preventDefault();
        await App.submitAjaxForm(e.target, {
            url: '{{ route('program-kerja.pekerjaan.import.store', $programKerja->id) }}',
            method: 'POST',
            tableSelector: '#table_pekerjaan',
            modalId: 'modal_import_pekerjaan',
        });
    });
});

window.openPekerjaanModal = async () => {
    const f = document.getElementById('form_pekerjaan');
    f.reset(); App.clearFormErrors(f);
    document.getElementById('pekerjaan_id').value = '';
    document.querySelector('#modal_pekerjaan [data-modal-title]').textContent = 'Tambah Pekerjaan';
    await loadPekerjaanLeader();
    App.openModal('modal_pekerjaan');
};

window.editPekerjaan = async (id) => {
    const res = await fetch(`{{ url('program-kerja') }}/${PROKER_ID}/pekerjaan/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) return App.toast('error', data.message || 'Gagal memuat pekerjaan');
    const p = data.response;
    await loadPekerjaanLeader(p.leaderId || '');
    document.getElementById('pekerjaan_id').value = id;
    document.getElementById('namaPekerjaan').value = p.namaPekerjaan || '';
    document.getElementById('kpiPekerjaan').value = p.kpiId || '';
    document.getElementById('prioritasPekerjaan').value = p.prioritasId || '';
    document.getElementById('pekerjaan_batasWaktu').value = (p.batasWaktu || '').slice(0, 10);
    document.getElementById('anggaranBiayaPekerjaan').value = p.anggaran ?? 0;
    document.getElementById('pekerjaan_status').value = p.statusPekerjaan || 'list';
    document.getElementById('pekerjaan_catatan').value = p.catatan || '';
    document.querySelector('#modal_pekerjaan [data-modal-title]').textContent = 'Ubah Pekerjaan';
    App.openModal('modal_pekerjaan');
};

window.openBiayaPekerjaanModal = (id, currentBiaya = 0) => {
    document.getElementById('biaya_pekerjaan_id').value = id;
    document.getElementById('biayaPekerjaan').value = currentBiaya;
    App.openModal('modal_biaya_pekerjaan');
};

window.openDokumenPekerjaanModal = (id) => {
    document.getElementById('dokumen_pekerjaan_id').value = id;
    if (window.Livewire) window.Livewire.dispatch('dataPekerjaan', { pekerjaanId: id });
    App.openModal('modal_dokumen_pekerjaan');
};

window.validasiPekerjaan = async (id, status) => {
    const res = await fetch('{{ route('program-kerja.pekerjaan.validasi', $programKerja->id) }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ pekerjaanId: id, statusValidasi: status }),
    });
    const data = await res.json();
    App.toast(res.ok ? 'success' : 'error', data.message || 'Status validasi diperbarui');
    $('#table_pekerjaan').DataTable().ajax.reload(null, false);
};

window.hapusFilePendukungPekerjaan = async (docId, pekId) => {
    const res = await fetch('{{ route('program-kerja.dokumen.hapus.destroy', $programKerja->id) }}', {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ item: docId }),
    });
    const data = await res.json();
    App.toast(res.ok ? 'success' : 'error', data.message || 'Status hapus dokumen');
    if (window.Livewire) window.Livewire.dispatch('dataPekerjaan', { pekerjaanId: pekId });
};
</script>
@endpush
