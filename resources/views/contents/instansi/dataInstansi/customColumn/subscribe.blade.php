<div class="flex flex-col gap-1">
    <span class="text-xs font-medium text-foreground">{{ $dataInstansi->paketSubscribe->nama_paket ?? 'Belum berlangganan' }}</span>
    @if($dataInstansi->expired_date)
        <span class="text-[11px] text-muted-foreground tabular-nums">s/d {{ \Carbon\Carbon::parse($dataInstansi->expired_date)->format('d-m-Y') }}</span>
    @endif
    <div>
        <button type="button"
                onclick="openInstansiSubscribeModal({{ $dataInstansi->id }}, '{{ $dataInstansi->subscribe_id }}')"
                class="kt-btn kt-btn-outline kt-btn-xs">
            Atur Paket
        </button>
    </div>
</div>
