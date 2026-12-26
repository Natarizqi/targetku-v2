@php
    $count = (int) ($unitKerja->manajemen_count ?? 0);
@endphp
<span class="inline-flex items-center gap-1 text-xs tabular-nums {{ $count > 0 ? 'font-medium text-foreground' : 'text-muted-foreground' }}">
    <i class="ki-filled ki-people text-xs text-muted-foreground"></i>
    {{ $count }} SDM
</span>
