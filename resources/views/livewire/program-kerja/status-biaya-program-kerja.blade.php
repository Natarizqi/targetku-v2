<x-card title="Status Realisasi Anggaran" subtitle="Perbandingan pagu anggaran, alokasi pekerjaan, dan realisasi biaya">
    @php
        $pagu = (float) ($biayaTotal->total_biaya ?? 0);
        $pct = min(100, max(0, (float) ($persentase ?? 0)));
        $barClass = match ($bg ?? 'bg-success') {
            'bg-danger' => 'bg-destructive',
            'bg-warning' => 'bg-amber-500',
            default => 'bg-primary',
        };
    @endphp

    <div class="grid sm:grid-cols-3 gap-4 mb-5">
        <div class="rounded-lg border border-border p-4">
            <div class="text-xs text-muted-foreground">Pagu Program Kerja</div>
            <div class="mt-1 text-lg font-medium text-mono tabular-nums">Rp {{ number_format($pagu, 2, ',', '.') }}</div>
        </div>
        <div class="rounded-lg border border-border p-4">
            <div class="text-xs text-muted-foreground">Alokasi Pekerjaan</div>
            <div class="mt-1 text-lg font-medium text-mono tabular-nums">{{ $totalAnggaranPekerjaan['format'] ?? 'Rp 0,00' }}</div>
        </div>
        <div class="rounded-lg border border-border p-4">
            <div class="text-xs text-muted-foreground">Realisasi Biaya</div>
            <div class="mt-1 text-lg font-medium text-primary tabular-nums">{{ $totalBiayaPekerjaan['format'] ?? 'Rp 0,00' }}</div>
        </div>
    </div>

    <div class="flex flex-col gap-2">
        <div class="flex items-center justify-between text-xs">
            <span class="text-secondary-foreground">Serapan Biaya ({{ $totalPekerjaan ?? 0 }} pekerjaan)</span>
            <span class="font-medium text-mono tabular-nums">{{ $persentase ?? 0 }}%</span>
        </div>
        <div class="h-2.5 rounded-full bg-muted overflow-hidden">
            <div class="h-full rounded-full {{ $barClass }}" style="width: {{ $pct }}%"></div>
        </div>
    </div>
</x-card>
