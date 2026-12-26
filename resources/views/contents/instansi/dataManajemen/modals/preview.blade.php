<x-modal id="modal_preview_manajemen" title="Detail SDM Manajemen" size="max-w-[540px]">
    <div id="preview_manajemen_body" class="flex flex-col gap-4 text-sm"></div>

    <x-slot:footer>
        <button type="button" id="btn_preview_reset_akun" class="kt-btn kt-btn-outline kt-btn-sm mr-auto hidden">
            <i class="ki-filled ki-arrows-circle text-xs"></i>
            Reset Password
        </button>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
    </x-slot:footer>
</x-modal>
