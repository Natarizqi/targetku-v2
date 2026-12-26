@php
    $nama = $manajemen->nama_gelar ?: $manajemen->nama_lengkap;
    $words = preg_split('/\s+/', trim((string) $manajemen->nama_lengkap));
    $initials = strtoupper(substr($words[0] ?? 'S', 0, 1) . substr($words[1] ?? '', 0, 1));
@endphp
<div class="flex items-start gap-2.5 min-w-[230px]">
    <div class="size-8 rounded-full bg-accent text-primary font-semibold text-xs flex items-center justify-center shrink-0 mt-0.5">
        {{ $initials }}
    </div>
    <div class="flex flex-col gap-0.5 min-w-0">
        <button type="button"
                onclick="previewManajemen({{ $manajemen->id }})"
                class="font-semibold text-foreground hover:text-primary text-left leading-snug transition-colors">
            {{ $nama }}
        </button>
        <div class="flex flex-wrap items-center gap-1.5 text-xs text-muted-foreground tabular-nums">
            <span class="kt-badge kt-badge-outline kt-badge-sm">{{ $manajemen->noreg }}</span>
            @if($manajemen->instansiManajemen?->nama_instansi)
                <span class="truncate max-w-[180px]" title="{{ $manajemen->instansiManajemen->nama_instansi }}">
                    {{ $manajemen->instansiManajemen->nama_instansi }}
                </span>
            @endif
        </div>
    </div>
</div>
