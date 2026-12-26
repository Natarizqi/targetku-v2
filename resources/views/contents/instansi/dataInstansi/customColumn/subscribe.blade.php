@php
    $paketNama = $dataInstansi->paketSubscribe?->nama_paket;
    $expDate = $dataInstansi->expired_date ? \Carbon\Carbon::parse($dataInstansi->expired_date) : null;
    $isExpired = $expDate ? $expDate->isPast() : false;
    $expIso = $expDate ? $expDate->format('Y-m-d') : '';
    $expLabel = $expDate ? $expDate->translatedFormat('d M Y') : '';
@endphp
<div class="flex flex-col items-start gap-1 min-w-[165px] tabular-nums">
    <button type="button"
            onclick="openInstansiSubscribeModal({{ $dataInstansi->id }}, '{{ $dataInstansi->subscribe_id ?? '' }}', '{{ e($dataInstansi->nama_instansi) }}', '{{ $expIso }}', '{{ e($expLabel) }}')"
            class="group inline-flex items-center gap-1.5 rounded-md border border-border bg-card hover:border-primary/50 hover:bg-accent/60 px-2.5 py-1 text-left transition-colors"
            title="Klik untuk atur atau perpanjang paket subscribe">
        <span class="flex flex-col">
            <span class="text-xs font-medium text-foreground leading-tight">
                {{ $paketNama ?: 'Belum diatur' }}
            </span>
            <span class="text-[11px] {{ $isExpired ? 'text-destructive font-medium' : 'text-muted-foreground' }}">
                @if($expDate)
                    {{ $isExpired ? 'Kedaluwarsa ' : 's/d ' }}{{ $expLabel }}
                @else
                    Klik untuk atur paket
                @endif
            </span>
        </span>
        <i class="ki-filled ki-notepad-edit text-xs text-muted-foreground group-hover:text-primary shrink-0"></i>
    </button>
</div>
