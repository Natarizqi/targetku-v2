@extends('layouts.app')

@section('title', $forum->judul ?? 'Diskusi Forum')

@section('content')
    @if($forum)
        <x-page-header :title="$forum->judul" :subtitle="'Oleh ' . ($forum->penulis->name ?? '-') . ' · ' . ($forum->waktu_create ?? '')">
            <x-slot:actions>
                <a href="{{ route('forum.semua-bahasan') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                    <i class="ki-filled ki-left text-xs"></i>
                    Semua Bahasan
                </a>
            </x-slot:actions>
        </x-page-header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-8 flex flex-col gap-5">
                <x-card title="Topik Diskusi">
                    <div class="prose prose-sm max-w-none text-foreground leading-relaxed">
                        {!! $forum->isi !!}
                    </div>
                </x-card>

                <x-card title="Tulis Komentar">
                    <form id="form_send_komentar" class="flex flex-col gap-3">
                        @csrf
                        <input type="hidden" name="forumId" value="{{ $forum->id }}" />
                        <input type="hidden" id="komentar_parentId" name="parentId" value="" />

                        <div id="reply_indicator" class="hidden items-center justify-between text-xs bg-muted/40 border border-border rounded px-3 py-2">
                            <span>Membalas komentar <strong id="reply_target_name"></strong></span>
                            <button type="button" onclick="cancelReply()" class="text-destructive hover:underline">Batal</button>
                        </div>

                        <textarea id="komentar_input" name="komentar" rows="3" class="kt-textarea" placeholder="Tulis tanggapan atau komentar Anda..." required></textarea>

                        <div class="flex justify-end">
                            <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Kirim Komentar</button>
                        </div>
                    </form>
                </x-card>

                <x-card title="Komentar" :subtitle="($forum->komentar_count ?? 0) . ' komentar'">
                    @livewire('instansi.forum.forum-komentar', ['forumId' => $forum->id])
                </x-card>
            </div>

            <div class="lg:col-span-4">
                <x-card title="Informasi Bahasan">
                    <div class="flex flex-col gap-3 text-xs">
                        <div>
                            <span class="text-muted-foreground block">Penulis</span>
                            <span class="font-medium text-foreground">{{ $forum->penulis->name ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-muted-foreground block">Tanggal Dibuat</span>
                            <span class="font-medium text-foreground tabular-nums">{{ $forum->waktu_create }}</span>
                        </div>
                        <div>
                            <span class="text-muted-foreground block">Total Komentar</span>
                            <span class="font-medium text-foreground tabular-nums">{{ $forum->komentar_count ?? 0 }}</span>
                        </div>
                    </div>
                </x-card>
            </div>
        </div>

        {{-- Modal Edit Komentar --}}
        <x-modal id="modal_edit_komentar" title="Ubah Komentar" size="max-w-[480px]">
            <form id="form_edit_komentar" class="flex flex-col gap-4">
                @csrf
                <input type="hidden" id="edit_komentar_id" value="" />
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="edit_komentar_isi">Isi Komentar</label>
                    <textarea id="edit_komentar_isi" name="isi" rows="4" class="kt-textarea" required></textarea>
                </div>
                <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                    <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                    <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
                </div>
            </form>
        </x-modal>
    @else
        <x-empty-state title="Bahasan forum tidak ditemukan" description="Topik yang Anda cari mungkin telah dihapus." />
    @endif
@endsection

@push('scripts')
<script>
const FORUM_ID = {{ $forum->id ?? 0 }};

document.addEventListener('DOMContentLoaded', () => {
    const formSend = document.getElementById('form_send_komentar');
    formSend?.addEventListener('submit', async (e) => {
        e.preventDefault();
        await App.submitAjaxForm(formSend, {
            url: '{{ route('forum-interaksi.send-komentar') }}',
            method: 'POST',
            onSuccess: () => {
                formSend.reset();
                cancelReply();
                if (window.Livewire) window.Livewire.dispatch('refresh', { forumId: FORUM_ID });
            },
        });
    });

    const formEdit = document.getElementById('form_edit_komentar');
    formEdit?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('edit_komentar_id').value;
        await App.submitAjaxForm(formEdit, {
            url: `{{ url('forum-interaksi') }}/${id}/update`,
            method: 'PUT',
            modalId: 'modal_edit_komentar',
            onSuccess: () => {
                if (window.Livewire) window.Livewire.dispatch('refresh', { forumId: FORUM_ID });
            },
        });
    });
});

window.replyKomentar = (parentId, authorName) => {
    document.getElementById('komentar_parentId').value = parentId;
    document.getElementById('reply_target_name').textContent = authorName;
    const box = document.getElementById('reply_indicator');
    box.classList.remove('hidden');
    box.classList.add('flex');
    document.getElementById('komentar_input')?.focus();
};

window.cancelReply = () => {
    document.getElementById('komentar_parentId').value = '';
    const box = document.getElementById('reply_indicator');
    box?.classList.add('hidden');
    box?.classList.remove('flex');
};

window.editKomentar = async (id) => {
    const res = await fetch(`{{ url('forum-interaksi') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat komentar');
        return;
    }
    document.getElementById('edit_komentar_id').value = id;
    document.getElementById('edit_komentar_isi').value = data.response.komentar || '';
    App.openModal('modal_edit_komentar');
};

window.hapusKomentar = (id) => {
    App.confirmDelete(`{{ url('forum-interaksi') }}/${id}/destroy`, {
        title: 'Hapus komentar ini?',
        onSuccess: () => {
            if (window.Livewire) window.Livewire.dispatch('refresh', { forumId: FORUM_ID });
        },
    });
};
</script>
@endpush
