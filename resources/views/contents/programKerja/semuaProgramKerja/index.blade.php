@extends('layouts.app')

@section('title', 'Semua Program Kerja')

@section('content')
    @php $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin'; @endphp

    <x-page-header title="Semua Program Kerja" subtitle="Kelola seluruh program kerja, penanggung jawab, tenggat waktu, anggaran, dan ekspor laporan">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" onclick="exportProker('excel')">
                <i class="ki-filled ki-file-down text-sm"></i>
                Excel
            </button>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" onclick="exportProker('pdf')">
                <i class="ki-filled ki-printer text-sm"></i>
                PDF
            </button>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openProkerModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Program Kerja
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-6">
        @livewire('program-kerja.statistik-semua-program-kerja')
    </div>

    <x-datatable-card title="Daftar Program Kerja" tableId="table_semua_proker">
        <x-slot:filters>
            @if($isAdmin)
                <div class="flex flex-col gap-1 min-w-[220px]">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_proker_instansi">Instansi</label>
                    <select id="filter_proker_instansi" class="kt-select kt-select-sm">
                        <option value="">Semua Instansi</option>
                        @foreach($instansi as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="flex flex-col gap-1 min-w-[160px]">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_proker_status">Status Pengerjaan</label>
                <select id="filter_proker_status" class="kt-select kt-select-sm">
                    <option value="">Semua Status</option>
                    <option value="berjalan">Berjalan</option>
                    <option value="pending">Pending</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>
        </x-slot:filters>

        <x-slot:thead>
            <tr>
                <th>Program Kerja</th>
                <th>Waktu</th>
                <th>Anggaran</th>
                <th>Leader</th>
                <th>Progres</th>
                <th>Instansi</th>
                <th>Status</th>
                <th>Buka</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    <x-modal id="modal_proker" title="Tambah Program Kerja" size="max-w-[660px]">
        <form id="form_proker" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="proker_id" value="" />

            @if($isAdmin)
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="proker_instansiId">Instansi</label>
                    <select id="proker_instansiId" name="instansiId" class="kt-select" required>
                        <option value="">Pilih Instansi</option>
                        @foreach($instansi as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="namaProgramKerja">Nama Program Kerja</label>
                <input type="text" id="namaProgramKerja" name="namaProgramKerja" class="kt-input" placeholder="Contoh: Optimalisasi Layanan Rawat Jalan" required />
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="proker_deskripsi">Deskripsi</label>
                <textarea id="proker_deskripsi" name="deskripsi" rows="3" class="kt-textarea" placeholder="Uraian singkat ruang lingkup program kerja"></textarea>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="mulaiProgramKerja">Tanggal Mulai</label>
                    <input type="date" id="mulaiProgramKerja" name="mulaiProgramKerja" class="kt-input tabular-nums" required />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="batasWaktu">Batas Waktu</label>
                    <input type="date" id="batasWaktu" name="batasWaktu" class="kt-input tabular-nums" required />
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="leaderProgramKerja">Leader Program Kerja</label>
                    <select id="leaderProgramKerja" name="leaderProgramKerja" class="kt-select" required>
                        <option value="">Pilih Leader</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="biayaProgramKerja">Anggaran Total (Rp)</label>
                    <input type="number" id="biayaProgramKerja" name="biayaProgramKerja" class="kt-input tabular-nums" min="0" value="0" required />
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="statusProgramKerja">Status Program Kerja</label>
                    <select id="statusProgramKerja" name="statusProgramKerja" class="kt-select" required>
                        <option value="aktif">Aktif</option>
                        <option value="tidak">Tidak Aktif</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="statusPengerjaan">Status Pengerjaan</label>
                    <select id="statusPengerjaan" name="statusPengerjaan" class="kt-select" required>
                        <option value="berjalan">Berjalan</option>
                        <option value="pending">Pending</option>
                        <option value="selesai">Selesai</option>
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
const loadLeaderOptions = async (instansiId = '', selectedLeaderId = '') => {
    const select = document.getElementById('leaderProgramKerja');
    select.innerHTML = '<option value="">Memuat leader...</option>';
    try {
        const res = await fetch('{{ route('program-kerja.semua.pilihan-leader') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({ instansiId, search: '' }),
        });
        const data = await res.json();
        select.innerHTML = '<option value="">Pilih Leader</option>';
        const items = Array.isArray(data.response) ? data.response : (data.response?.data || []);
        items.forEach((u) => {
            const opt = document.createElement('option');
            opt.value = u.id;
            opt.textContent = u.nama_lengkap || u.name || u.text;
            if (String(selectedLeaderId) === String(u.id)) opt.selected = true;
            select.appendChild(opt);
        });
    } catch {
        select.innerHTML = '<option value="">Pilih Leader</option>';
    }
};

document.addEventListener('DOMContentLoaded', () => {
    const dt = $('#table_semua_proker').DataTable({
        ajax: {
            url: '{{ route('program-kerja.semua.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.instansiId = document.getElementById('filter_proker_instansi')?.value || '';
                d.statusPengerjaan = document.getElementById('filter_proker_status')?.value || '';
            },
        },
        columns: [
            { data: 'namaProgramKerja', name: 'nama_program_kerja' },
            { data: 'waktuPengerjaan', name: 'mulai_program_kerja', orderable: false, searchable: false },
            { data: 'biaya', name: 'biaya', orderable: false, searchable: false },
            { data: 'leaderProker', name: 'leaderProker', orderable: false, searchable: false },
            { data: 'progressProgramKerja', name: 'progressProgramKerja', orderable: false, searchable: false },
            { data: 'namaInstansi', name: 'namaInstansi', orderable: false, searchable: false },
            { data: 'statusPengerjaan', name: 'status_pengerjaan', orderable: false, searchable: false },
            { data: 'lihatProgramKerja', name: 'lihatProgramKerja', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    document.getElementById('filter_proker_instansi')?.addEventListener('change', () => dt.ajax.reload());
    document.getElementById('filter_proker_status')?.addEventListener('change', () => dt.ajax.reload());
    document.getElementById('proker_instansiId')?.addEventListener('change', (e) => loadLeaderOptions(e.target.value));

    document.getElementById('form_proker').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('proker_id').value;
        await App.submitAjaxForm(e.target, {
            url: id ? `{{ url('program-kerja/semua') }}/${id}/update` : '{{ route('program-kerja.semua.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_semua_proker',
            modalId: 'modal_proker',
            onSuccess: () => {
                if (window.Livewire) window.Livewire.dispatch('updateData');
            },
        });
    });
});

window.openProkerModal = async () => {
    const f = document.getElementById('form_proker');
    f.reset(); App.clearFormErrors(f);
    document.getElementById('proker_id').value = '';
    document.querySelector('#modal_proker [data-modal-title]').textContent = 'Tambah Program Kerja';
    await loadLeaderOptions(document.getElementById('proker_instansiId')?.value || '');
    App.openModal('modal_proker');
};

window.editProker = async (id) => {
    const f = document.getElementById('form_proker');
    App.clearFormErrors(f);
    const res = await fetch(`{{ url('program-kerja/semua') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) return App.toast('error', data.message || 'Gagal memuat program kerja');
    const p = data.response;
    document.getElementById('proker_id').value = id;
    if (document.getElementById('proker_instansiId')) document.getElementById('proker_instansiId').value = p.instansiId || '';
    await loadLeaderOptions(p.instansiId || '', p.leaderId || '');
    document.getElementById('namaProgramKerja').value = p.namaProgramKerja || '';
    document.getElementById('proker_deskripsi').value = p.deskripsi || '';
    document.getElementById('mulaiProgramKerja').value = (p.mulaiProgramKerja || '').slice(0, 10);
    document.getElementById('batasWaktu').value = (p.batasWaktu || '').slice(0, 10);
    document.getElementById('biayaProgramKerja').value = p.totalBiaya ?? 0;
    document.getElementById('statusProgramKerja').value = p.statusProgramKerja || 'aktif';
    document.getElementById('statusPengerjaan').value = p.statusPengerjaan || 'berjalan';
    document.querySelector('#modal_proker [data-modal-title]').textContent = 'Ubah Program Kerja';
    App.openModal('modal_proker');
};

window.exportProker = (type) => {
    const params = new URLSearchParams({
        instansiId: document.getElementById('filter_proker_instansi')?.value || '',
        statusPengerjaan: document.getElementById('filter_proker_status')?.value || '',
    });
    const base = type === 'pdf' ? '{{ route('program-kerja.semua.export-pdf') }}' : '{{ route('program-kerja.semua.export-excel') }}';
    window.open(`${base}?${params.toString()}`, '_blank');
};
</script>
@endpush
