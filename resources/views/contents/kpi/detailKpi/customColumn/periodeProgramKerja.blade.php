@php
    $mulai = $programKerja->mulai_program_kerja ? \Carbon\Carbon::parse($programKerja->mulai_program_kerja)->translatedFormat('d M Y') : '-';
    $batas = $programKerja->batas_waktu ? \Carbon\Carbon::parse($programKerja->batas_waktu)->translatedFormat('d M Y') : '-';
@endphp
<div class="flex flex-col gap-0.5 min-w-[165px] tabular-nums">
    <span class="text-xs font-medium text-foreground">{{ $mulai }} – {{ $batas }}</span>
    <span class="text-[11px] text-muted-foreground">{{ $programKerja->waktu_pengerjaan }}</span>
</div>
