<x-card title="Ringkasan Anggaran & Realisasi" subtitle="Perbandingan pagu program kerja, alokasi pekerjaan, realisasi biaya, dan sisa anggaran">
    @if(!request()->routeIs('program-kerja.biaya.index'))
        <x-slot:toolbar>
            <a href="{{ route('program-kerja.biaya.index', $programKerjaId) }}" class="kt-btn kt-btn-outline kt-btn-xs">
                <i class="ki-filled ki-wallet text-xs"></i>
                Kelola Anggaran
            </a>
        </x-slot:toolbar>
    @endif

    @php
        $pagu = (float) ($biayaTotal->total_biaya ?? 0);
        $sisa = (float) ($sisaAnggaran ?? 0);
        $pct = min(100, max(0, (float) ($persentase ?? 0)));
        $pctAlokasi = (int) ($persentaseAlokasi ?? 0);
        $barClass = match ($bg ?? 'bg-success') {
            'bg-danger' => 'bg-destructive',
            'bg-warning' => 'bg-amber-500',
            default => 'bg-primary',
        };
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5 mb-5">
        <div class="rounded-lg border border-border p-3.5">
            <div class="text-xs text-muted-foreground">Pagu Program Kerja</div>
            <div class="mt-1 text-base font-semibold text-mono tabular-nums">Rp {{ number_format($pagu, 0, ',', '.') }}</div>
        </div>
        <div class="rounded-lg border border-border p-3.5">
            <div class="flex items-center justify-between gap-2 text-xs text-muted-foreground">
                <span>Alokasi Pekerjaan</span>
                <span class="tabular-nums font-medium">{{ $pctAlokasi }}%</span>
            </div>
            <div class="mt-1 text-base font-semibold text-mono tabular-nums">Rp {{ number_format((float) ($totalAnggaranPekerjaan['nonFormat'] ?? 0), 0, ',', '.') }}</div>
        </div>
        <div class="rounded-lg border border-border p-3.5">
            <div class="flex items-center justify-between gap-2 text-xs text-muted-foreground">
                <span>Realisasi Biaya</span>
                <span class="tabular-nums font-medium text-primary">{{ $persentase ?? 0 }}%</span>
            </div>
            <div class="mt-1 text-base font-semibold text-primary tabular-nums">Rp {{ number_format((float) ($totalBiayaPekerjaan['nonFormat'] ?? 0), 0, ',', '.') }}</div>
        </div>
        <div class="rounded-lg border border-border p-3.5">
            <div class="text-xs text-muted-foreground">Sisa Anggaran</div>
            <div class="mt-1 text-base font-semibold tabular-nums {{ $sisa < 0 ? 'text-destructive' : 'text-emerald-600 dark:text-emerald-400' }}">
                Rp {{ number_format($sisa, 0, ',', '.') }}
            </div>
        </div>
    </div>

    <div class="flex flex-col gap-2">
        <div class="flex items-center justify-between text-xs">
            <span class="text-secondary-foreground">Serapan Realisasi terhadap Pagu ({{ $totalPekerjaan ?? 0 }} pekerjaan)</span>
            <span class="font-semibold text-mono tabular-nums">{{ $persentase ?? 0 }}%</span>
        </div>
        <div class="h-2 rounded-full bg-muted overflow-hidden">
            <div class="h-full rounded-full {{ $barClass }} transition-all" style="width: {{ $pct }}%"></div>
        </div>
    </div>
</x-card>
