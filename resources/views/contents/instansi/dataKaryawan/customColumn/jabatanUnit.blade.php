<div class="flex flex-col gap-0.5 min-w-[175px]">
    <span class="text-xs font-medium text-foreground leading-snug">{{ $karyawan->jabatan?->nama ?? '-' }}</span>
    <span class="text-xs text-muted-foreground">{{ $karyawan->unitKerja?->nama ?? '-' }}</span>
</div>
