<div class="flex flex-col gap-1 text-xs tabular-nums">
    <span>{{ $pekerjaan->batas_waktu_human }}</span>
    @if($pekerjaan->check_pekerjaan_terlambat)
        <div>{!! $pekerjaan->check_pekerjaan_terlambat !!}</div>
    @endif
</div>
