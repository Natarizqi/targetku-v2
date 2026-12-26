<x-modal id="modal_forum" title="Buat Bahasan Forum" size="max-w-[640px]">
    <form id="form_forum" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="forum_id" value="" />

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="forum_judul">Judul Bahasan <span class="text-destructive">*</span></label>
            <input type="text" id="forum_judul" name="judul" class="kt-input w-full" placeholder="Tulis judul topik diskusi" />
            <p class="text-xs text-destructive mt-1 hidden" data-error="judul"></p>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="forum_isi">Isi Bahasan <span class="text-destructive">*</span></label>
            <textarea id="forum_isi" name="isi" rows="6" class="kt-textarea w-full" placeholder="Jelaskan topik diskusi secara ringkas dan jelas"></textarea>
            <p class="text-xs text-destructive mt-1 hidden" data-error="isi"></p>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_forum" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
