<x-modal id="modal_preview_instansi" title="Detail Data Instansi" size="max-w-[560px]">
    <div id="preview_instansi_body" class="flex flex-col gap-4 text-sm"></div>

    <x-slot:footer>
        <button type="button" id="btn_preview_instansi_akun" class="kt-btn kt-btn-outline kt-btn-sm mr-auto hidden">
            <i class="ki-filled ki-key text-xs"></i>
            Kelola Akun Login
        </button>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
    </x-slot:footer>
</x-modal>
