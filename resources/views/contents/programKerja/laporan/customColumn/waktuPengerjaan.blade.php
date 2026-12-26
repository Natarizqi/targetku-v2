@php
    $mulai = $itemAktifitas->mulai_program_kerja ? \Carbon\Carbon::parse($itemAktifitas->mulai_program_kerja)->format('d M Y') : '-';
    $selesai = $itemAktifitas->batas_waktu ? \Carbon\Carbon::parse($itemAktifitas->batas_waktu)->format('d M Y') : '-';
@endphp
<div class="flex flex-col gap-0.5 text-xs tabular-nums whitespace-nowrap">
    <span class="font-medium text-foreground">{{ $mulai }} – {{ $selesai }}</span>
    <span class="text-muted-foreground">{{ $itemAktifitas->waktu_pengerjaan }} {!! $itemAktifitas->status_terlambat !!}</span>
</div>
