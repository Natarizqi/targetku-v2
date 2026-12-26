@php
    $statusMap = [
        'berjalan' => ['label' => 'Berjalan', 'cls' => 'kt-badge-primary'],
        'pending' => ['label' => 'Pending', 'cls' => 'kt-badge-warning'],
        'selesai' => ['label' => 'Selesai', 'cls' => 'kt-badge-success'],
    ];
    $current = $programKerja->status_pengerjaan ?: 'berjalan';
    $meta = $statusMap[$current] ?? ['label' => ucfirst($current), 'cls' => 'kt-badge-secondary'];
@endphp
<button type="button"
        onclick="openProkerStatusMenu(this, {{ $programKerja->id }}, {{ json_encode($current) }}, {{ json_encode($programKerja->nama_program_kerja ?? '') }})"
        class="app-status-pill kt-badge kt-badge-sm kt-badge-light {{ $meta['cls'] }}"
        title="Klik untuk ubah status pengerjaan">
    <span>{{ $meta['label'] }}</span>
    <i class="ki-filled ki-down app-status-caret"></i>
</button>
