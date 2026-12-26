@php
    $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin';
@endphp

<x-modal id="modal_edokumen" title="Tambah E-Dokumen" size="max-w-[560px]">
    <form id="form_edokumen" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="edokumen_id" value="" />
        <input type="hidden" id="folderLampiran" name="folderLampiran" value="" />

        @if($isAdmin)
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="edokumen_instansiId">Instansi</label>
                <select id="edokumen_instansiId" name="instansiId" class="kt-select" required>
                    <option value="">Pilih Instansi</option>
                    @foreach($instansi as $inst)
                        <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="namaDokumen">Nama Dokumen</label>
            <input type="text" id="namaDokumen" name="namaDokumen" class="kt-input" placeholder="Contoh: SOP Evaluasi Kinerja 2026" required />
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="upload_edokumen_file">Unggah File Lampiran</label>
            <div class="rounded-lg border border-dashed border-border p-4 bg-muted/20 flex flex-col gap-2">
                <input type="file" id="upload_edokumen_file" class="text-xs text-secondary-foreground" />
                <span class="text-2xs text-muted-foreground">Format disarankan: PDF, DOCX, XLSX, PPTX. Mengunggah file baru saat edit akan menggantikan file lama.</span>
                <div id="edokumen_temp_file" class="hidden items-center justify-between gap-2 text-xs text-foreground bg-card border border-border rounded-md px-3 py-2">
                    <span id="edokumen_temp_name" class="truncate font-medium"></span>
                    <button type="button" id="btn_hapus_temp_edokumen" class="text-destructive hover:underline shrink-0">Hapus</button>
                </div>
            </div>
        </div>

        <div id="edokumen_existing_wrap" class="hidden pt-3 border-t border-border">
            @livewire('instansi.lampiran-e-dokumen')
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_edokumen" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
