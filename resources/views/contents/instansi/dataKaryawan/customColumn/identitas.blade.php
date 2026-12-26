@php
    $words = preg_split('/\s+/', trim((string) $karyawan->nama_anggota));
    $initials = strtoupper(substr($words[0] ?? 'K', 0, 1) . substr($words[1] ?? '', 0, 1));
@endphp
<div class="flex items-start gap-2.5 min-w-[220px]">
    <div class="size-8 rounded-full bg-accent text-primary font-semibold text-xs flex items-center justify-center shrink-0 mt-0.5">
        {{ $initials }}
    </div>
    <div class="flex flex-col gap-0.5 min-w-0">
        <span class="font-semibold text-foreground leading-snug">{{ $karyawan->nama_anggota }}</span>
        <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs text-muted-foreground tabular-nums">
            @if($karyawan->instansi?->nama_instansi)
                <span class="truncate max-w-[200px]" title="{{ $karyawan->instansi->nama_instansi }}">
                    {{ $karyawan->instansi->nama_instansi }}
                </span>
            @endif
            @if($karyawan->no_hp)
                <span>&middot;</span>
                <span>{{ $karyawan->no_hp }}</span>
            @endif
        </div>
    </div>
</div>
