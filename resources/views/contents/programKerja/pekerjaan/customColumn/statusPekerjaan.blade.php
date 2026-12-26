@php
    $statusMap = [
        'todo' => ['label' => 'Daftar Tunggu', 'cls' => 'kt-badge-secondary'],
        'doing' => ['label' => 'Sedang Dikerjakan', 'cls' => 'kt-badge-primary'],
        'done' => ['label' => 'Selesai', 'cls' => 'kt-badge-success'],
        'pending' => ['label' => 'Ditunda', 'cls' => 'kt-badge-warning'],
    ];
    $current = $pekerjaan->status_pekerjaan ?: 'todo';
    $meta = $statusMap[$current] ?? $statusMap['todo'];
    $isLocked = $pekerjaan->status_validasi === 'Y';
@endphp

@if($isLocked)
    <span class="kt-badge kt-badge-sm kt-badge-light {{ $meta['cls'] }} inline-flex items-center gap-1" title="Status terkunci karena sudah divalidasi">
        <i class="ki-filled ki-lock text-[10px]"></i>
        <span>{{ $meta['label'] }}</span>
    </span>
@else
    <button type="button"
            onclick="openPekerjaanStatusMenu(this, {{ $pekerjaan->id }}, {{ json_encode($current) }}, {{ json_encode($pekerjaan->judul ?? '') }})"
            class="app-status-pill kt-badge kt-badge-sm kt-badge-light {{ $meta['cls'] }}"
            title="Klik untuk ubah status pekerjaan">
        <span>{{ $meta['label'] }}</span>
        <i class="ki-filled ki-down app-status-caret"></i>
    </button>
@endif
