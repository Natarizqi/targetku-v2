<div class="flex flex-col gap-0.5 text-xs tabular-nums whitespace-nowrap">
    <span class="font-medium text-foreground">{{ $itemAktifitas->mulai_program_kerja_human }} &ndash; {{ $itemAktifitas->batas_waktu_human }}</span>
    <span class="text-muted-foreground">{{ $itemAktifitas->waktu_pengerjaan }} {!! $itemAktifitas->status_terlambat !!}</span>
</div>
