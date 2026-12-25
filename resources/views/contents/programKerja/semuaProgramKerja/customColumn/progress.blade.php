<div class="flex flex-col gap-1 min-w-[100px]">
    <div class="flex items-center justify-between text-xs tabular-nums">
        <span class="font-medium text-mono">{{ $dataProgress ?? 0 }}%</span>
        <span class="text-muted-foreground">{{ $programKerja->selesai ?? 0 }}/{{ $programKerja->totalPekerjaan ?? 0 }}</span>
    </div>
    <div class="h-1.5 rounded-full bg-muted overflow-hidden">
        <div class="h-full bg-primary rounded-full" style="width: {{ min(100, (float) ($dataProgress ?? 0)) }}%"></div>
    </div>
</div>
