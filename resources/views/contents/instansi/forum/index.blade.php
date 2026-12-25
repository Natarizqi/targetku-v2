@extends('layouts.app')

@section('title', 'Forum Diskusi')

@section('content')
    <x-page-header title="Forum Diskusi" subtitle="Kelola topik bahasan Anda atau jelajahi seluruh diskusi instansi">
        <x-slot:actions>
            <a href="{{ route('forum.semua-bahasan') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-messages text-sm"></i>
                Semua Bahasan
            </a>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openForumModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Buat Bahasan
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Bahasan Saya" tableId="table_forum">
        <x-slot:thead>
            <tr>
                <th>Judul Bahasan</th>
                <th>Penulis</th>
                <th>Forum</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    <x-modal id="modal_forum" title="Buat Bahasan Forum" size="max-w-[640px]">
        <form id="form_forum" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="forum_id" value="" />

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="forum_judul">Judul Bahasan</label>
                <input type="text" id="forum_judul" name="judul" class="kt-input" placeholder="Tulis judul topik diskusi" required />
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="forum_isi">Isi Bahasan</label>
                <textarea id="forum_isi" name="isi" rows="6" class="kt-textarea" placeholder="Jelaskan topik diskusi secara ringkas dan jelas" required></textarea>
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
document.addEventListener('DOMContentLoaded', () => {
    $('#table_forum').DataTable({
        ajax: {
            url: '{{ route('forum.datatable') }}',
            type: 'POST',
        },
        columns: [
            { data: 'judulBahasan', name: 'judul' },
            { data: 'penulis', name: 'penulis', orderable: false, searchable: false },
            { data: 'bukaForum', name: 'bukaForum', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    const form = document.getElementById('form_forum');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('forum_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('forum') }}/${id}/update` : '{{ route('forum.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_forum',
            modalId: 'modal_forum',
        });
    });
});

window.openForumModal = () => {
    const form = document.getElementById('form_forum');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('forum_id').value = '';
    document.querySelector('#modal_forum [data-modal-title]').textContent = 'Buat Bahasan Forum';
    App.openModal('modal_forum');
};

window.editForum = async (id) => {
    const form = document.getElementById('form_forum');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('forum') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat bahasan');
        return;
    }

    document.getElementById('forum_id').value = data.response.id;
    document.getElementById('forum_judul').value = data.response.judul || '';
    document.getElementById('forum_isi').value = data.response.isi || '';
    document.querySelector('#modal_forum [data-modal-title]').textContent = 'Ubah Bahasan Forum';
    App.openModal('modal_forum');
};
</script>
@endpush
