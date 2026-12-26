<x-modal id="modal_confirm_proker_selesai" title="Tandai Program Kerja Selesai?" size="max-w-[440px]">
    <div class="flex flex-col gap-2 text-sm text-secondary-foreground">
        <p>Anda akan mengubah status <strong id="confirm_proker_name" class="text-foreground">Program Kerja</strong> menjadi <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-success">Selesai</span>.</p>
        <p class="text-xs text-muted-foreground">Status Selesai memengaruhi perhitungan progres KPI &amp; Laporan serta mengunci program kerja dari penghapusan.</p>
    </div>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="button" id="btn_confirm_proker_selesai" class="kt-btn kt-btn-primary kt-btn-sm">Ya, Tandai Selesai</button>
    </x-slot:footer>
</x-modal>
