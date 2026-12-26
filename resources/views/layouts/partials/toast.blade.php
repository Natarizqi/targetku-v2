<div id="app-toast-container" aria-live="polite" aria-atomic="true"></div>

@if(session('success'))
    <div hidden data-flash-toast data-flash-type="success" data-flash-message="{{ session('success') }}"></div>
@endif
@if(session('error'))
    <div hidden data-flash-toast data-flash-type="error" data-flash-message="{{ session('error') }}"></div>
@endif
@if(session('warning'))
    <div hidden data-flash-toast data-flash-type="warning" data-flash-message="{{ session('warning') }}"></div>
@endif
@if(session('info'))
    <div hidden data-flash-toast data-flash-type="info" data-flash-message="{{ session('info') }}"></div>
@endif

{{-- Global Confirm Delete Modal --}}
<div class="kt-modal" data-kt-modal="true" id="app_confirm_delete_modal">
    <div class="kt-modal-content max-w-[420px] top-[18%]">
        <div class="kt-modal-header">
            <h3 class="kt-modal-title text-base font-medium text-foreground" data-confirm-title>Hapus data ini?</h3>
            <button type="button" class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost" data-kt-modal-dismiss="true" aria-label="Tutup">
                <i class="ki-filled ki-cross text-sm"></i>
            </button>
        </div>
        <div class="kt-modal-body py-5">
            <p class="text-sm text-secondary-foreground" data-confirm-message>
                Data yang dihapus tidak dapat dikembalikan.
            </p>
        </div>
        <div class="kt-modal-footer justify-end gap-2.5">
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">
                Batal
            </button>
            <button type="button" class="kt-btn kt-btn-destructive kt-btn-sm" data-confirm-submit>
                Hapus
            </button>
        </div>
    </div>
</div>

{{-- Global Confirm Action Modal --}}
<div class="kt-modal" data-kt-modal="true" id="app_confirm_action_modal">
    <div class="kt-modal-content max-w-[440px] top-[18%]">
        <div class="kt-modal-header">
            <h3 class="kt-modal-title text-base font-medium text-foreground" data-action-title>Konfirmasi Perubahan</h3>
            <button type="button" class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost" data-kt-modal-dismiss="true" aria-label="Tutup">
                <i class="ki-filled ki-cross text-sm"></i>
            </button>
        </div>
        <div class="kt-modal-body py-5">
            <div class="text-sm text-secondary-foreground leading-relaxed" data-action-message>
                Apakah Anda yakin ingin melanjutkan tindakan ini?
            </div>
        </div>
        <div class="kt-modal-footer justify-end gap-2.5">
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">
                Batal
            </button>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" data-action-submit>
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>
