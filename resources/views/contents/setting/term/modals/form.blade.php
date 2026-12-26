<x-modal id="modal_term" title="Tambah Dokumen Term" size="max-w-2xl">
    <form id="form_term" class="flex flex-col gap-4" novalidate>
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
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_term" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
