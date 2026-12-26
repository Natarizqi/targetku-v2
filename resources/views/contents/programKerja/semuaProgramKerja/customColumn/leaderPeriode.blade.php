@php
    $mulai = $programKerja->mulai_program_kerja ? \Carbon\Carbon::parse($programKerja->mulai_program_kerja)->format('d M Y') : '-';
    $selesai = $programKerja->batas_waktu ? \Carbon\Carbon::parse($programKerja->batas_waktu)->format('d M Y') : '-';
@endphp

<div class="flex flex-col gap-0.5 whitespace-nowrap">
    <span class="text-sm font-medium text-foreground">{{ $programKerja->leader?->nama_lengkap ?? '-' }}</span>
    <span class="text-xs text-muted-foreground tabular-nums">{{ $mulai }} – {{ $selesai }}</span>
</div>
