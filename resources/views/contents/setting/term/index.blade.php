@extends('layouts.app')

@section('title', 'Syarat & Kebijakan')

@section('content')
    <x-page-header title="Syarat & Kebijakan (Term)"
                   subtitle="Kelola dokumen Kebijakan Privasi, Syarat & Ketentuan, serta Lisensi platform">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openTermModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Dokumen
            </button>
        </x-slot:actions>
    </x-page-header>

    @include('contents.setting.partials.systemTabs', ['activeTab' => 'term'])

    <x-datatable-card title="Daftar Dokumen Term" table-id="term-table">
        <x-slot:thead>
            <tr>
                <th>Judul Dokumen</th>
                <th>Slug</th>
                <th class="w-32 text-end">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    {{-- Modal Form --}}
    <x-modal id="modal_term" title="Tambah Dokumen Term" size="max-w-2xl">
        <form id="form_term" class="flex flex-col gap-4">
            <input type="hidden" id="term_id" name="id" />

            <div>
                <label class="kt-form-label" for="term_nama">Judul Dokumen <span class="text-destructive">*</span></label>
                <select id="term_nama" name="nama_term" class="kt-select w-full">
                    <option value="">Pilih judul dokumen...</option>
                    @foreach($judul_term as $judul)
                        <option value="{{ $judul }}">{{ $judul }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-destructive mt-1 hidden" data-error="nama_term"></p>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="kt-form-label mb-0" for="term_isi">Isi Dokumen (HTML / Teks) <span class="text-destructive">*</span></label>
                    <div class="inline-flex items-center gap-1">
                        <button type="button" class="kt-btn kt-btn-ghost kt-btn-xs" onclick="formatTermTag('strong')" title="Tebal"><strong>B</strong></button>
                        <button type="button" class="kt-btn kt-btn-ghost kt-btn-xs" onclick="formatTermTag('em')" title="Miring"><em>I</em></button>
                        <button type="button" class="kt-btn kt-btn-ghost kt-btn-xs" onclick="formatTermTag('p')" title="Paragraf">P</button>
                        <button type="button" class="kt-btn kt-btn-ghost kt-btn-xs" onclick="formatTermTag('li')" title="Daftar">List</button>
                    </div>
                </div>
                <textarea id="term_isi" name="isi" rows="10" class="kt-textarea w-full font-mono text-xs" placeholder="Tulis isi dokumen kebijakan atau syarat penggunaan..."></textarea>
                <p class="text-xs text-destructive mt-1 hidden" data-error="isi"></p>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Preview --}}
    <x-modal id="modal_term_preview" title="Pratinjau Dokumen" size="max-w-2xl">
        <div id="term_preview_body" class="prose prose-sm max-w-none text-foreground leading-relaxed"></div>
        <div class="flex justify-end pt-4 mt-4 border-t border-border">
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
        </div>
    </x-modal>
@endsection

@push('scripts')
<script>
    let termTable;

    function formatTermTag(tag) {
        const el = document.getElementById('term_isi');
        const start = el.selectionStart || 0;
        const end = el.selectionEnd || 0;
        const selected = el.value.substring(start, end) || 'Teks';
        const wrapped = `<${tag}>${selected}</${tag}>`;
        el.value = el.value.substring(0, start) + wrapped + el.value.substring(end);
        el.focus();
    }

    function openTermModal() {
        const form = document.getElementById('form_term');
        form.reset();
        document.getElementById('term_id').value = '';
        document.querySelector('#modal_term .kt-modal-title').textContent = 'Tambah Dokumen Term';
        App.clearFormErrors(form);
        App.openModal('modal_term');
    }

    function showTerm(id) {
        fetch("{{ url('setting/term') }}/" + id + "/show", {
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(res => {
            if (res.code === 200 && res.response) {
                document.querySelector('#modal_term_preview .kt-modal-title').textContent = res.response.nama_term || 'Pratinjau';
                document.getElementById('term_preview_body').innerHTML = res.response.isi || '<p class="text-muted-foreground">Konten kosong.</p>';
                App.openModal('modal_term_preview');
            }
        });
    }

    function editTerm(id) {
        const form = document.getElementById('form_term');
        App.clearFormErrors(form);
        fetch("{{ url('setting/term') }}/" + id + "/edit", {
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(res => {
            if (res.code === 200 && res.response) {
                document.getElementById('term_id').value = id;
                document.getElementById('term_nama').value = res.response.nama_term || '';
                document.getElementById('term_isi').value = res.response.isi || '';
                document.querySelector('#modal_term .kt-modal-title').textContent = 'Edit Dokumen Term';
                App.openModal('modal_term');
            } else {
                App.toast(res.message || 'Data tidak ditemukan.', 'error');
            }
        });
    }

    function hapusTerm(id) {
        App.confirmDelete({
            title: 'Hapus Dokumen Term?',
            message: 'Dokumen kebijakan ini akan dihapus permanen.',
            url: "{{ url('setting/term') }}/" + id + "/destroy",
            onSuccess: () => termTable.ajax.reload(null, false)
        });
    }

    $(function () {
        termTable = $('#term-table').DataTable({
            processing: true,
            serverSide: true,
            language: App.dataTableLanguage,
            ajax: {
                url: "{{ route('setting.term.datatable') }}",
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': App.csrfToken() }
            },
            columns: [
                { data: 'nama_term', name: 'nama_term' },
                { data: 'slug', name: 'slug' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
            ]
        });

        document.getElementById('form_term').addEventListener('submit', function (e) {
            e.preventDefault();
            const id = document.getElementById('term_id').value;
            const url = id
                ? "{{ url('setting/term') }}/" + id + "/update"
                : "{{ route('setting.term.store') }}";
            App.submitAjaxForm({
                form: this,
                url: url,
                method: id ? 'PUT' : 'POST',
                onSuccess: () => {
                    App.closeModal('modal_term');
                    termTable.ajax.reload(null, false);
                }
            });
        });
    });
</script>
@endpush
