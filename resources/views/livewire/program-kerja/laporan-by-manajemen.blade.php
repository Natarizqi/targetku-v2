<div class="flex flex-col gap-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <label class="kt-input kt-input-sm w-full sm:max-w-xs">
            <i class="ki-filled ki-magnifier text-muted-foreground"></i>
            <input type="text"
                   wire:model.live.debounce.350ms="search"
                   placeholder="Cari nama manajemen / SDM..." />
        </label>
        <span class="text-xs text-muted-foreground tabular-nums">
            Menampilkan {{ $dataManajemen->firstItem() ?? 0 }}–{{ $dataManajemen->lastItem() ?? 0 }} dari {{ $dataManajemen->total() }} personel
        </span>
    </div>

    @if($dataManajemen->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            @foreach($dataManajemen as $item)
                @php
                    $prokerTotal = (int) ($item->totalLeaderProgramKerja ?? 0);
                    $prokerSelesai = (int) ($item->programKerjaSelesai ?? 0);
                    $prokerBerjalan = (int) ($item->programKerjaBerjalan ?? 0);
                    $prokerPending = (int) ($item->programKerjaPending ?? 0);
                    $prokerTerlambat = (int) ($item->programKerjaTerlambat ?? 0);
                    $prokerNonaktif = (int) ($item->programKerjaTidakAktif ?? 0);
                    $prokerPct = $prokerTotal > 0 ? round(($prokerSelesai / $prokerTotal) * 100) : 0;

                    $pekTotal = (int) ($item->totalPekerjaan ?? 0);
                    $pekSelesai = (int) ($item->totalPekerjaanSelesai ?? 0);
                    $pekProses = (int) ($item->totalPekerjaanDikerjakan ?? 0);
                    $pekTunggu = (int) ($item->totalPekerjaanDaftartunggu ?? 0);
                    $pekDitunda = (int) ($item->totalPekerjaanDitunda ?? 0);
                    $pekTerlambat = (int) ($item->totalPekerjaanTerlambat ?? 0);
                    $pekerjaanPct = $pekTotal > 0 ? round(($pekSelesai / $pekTotal) * 100) : 0;

                    $initials = collect(explode(' ', trim($item->nama_lengkap ?? 'U')))
                        ->filter()->take(2)
                        ->map(fn ($p) => strtoupper(mb_substr($p, 0, 1)))
                        ->implode('');
                @endphp
                <div class="kt-card p-5 flex flex-col gap-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="size-10 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-semibold shrink-0">
                                {{ $initials ?: 'U' }}
                            </span>
                            <div class="min-w-0">
                                <div class="font-semibold text-foreground truncate">{{ $item->nama_lengkap }}</div>
                                <div class="text-xs text-muted-foreground truncate">
                                    {{ $item->jabatan ?: 'Manajemen' }}
                                    @if($item->noreg)
                                        &middot; {{ $item->noreg }}
                                    @endif
                                </div>
                            </div>
                        </div>
                        <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-primary shrink-0 tabular-nums">
                            {{ $item->totalAnggotaProgramKerja ?? 0 }} Proker
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-border">
                        {{-- Program Kerja --}}
                        <div class="rounded-lg border border-border bg-muted/25 p-3 flex flex-col gap-2 tabular-nums">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium text-foreground">Program Kerja (Leader)</span>
                                <span class="font-semibold {{ $prokerPct >= 100 && $prokerTotal > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-primary' }}">{{ $prokerPct }}%</span>
                            </div>
                            <div class="h-1.5 w-full rounded-full bg-muted overflow-hidden">
                                <div class="h-full rounded-full {{ $prokerPct >= 100 && $prokerTotal > 0 ? 'bg-emerald-500' : 'bg-primary' }}" style="width: {{ min(100, $prokerPct) }}%"></div>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5 text-[11px] pt-0.5">
                                <span class="text-muted-foreground font-medium">{{ $prokerSelesai }}/{{ $prokerTotal }} selesai</span>
                                @if($prokerBerjalan > 0)
                                    <span class="kt-badge kt-badge-xs kt-badge-light kt-badge-primary">{{ $prokerBerjalan }} berjalan</span>
                                @endif
                                @if($prokerPending > 0)
                                    <span class="kt-badge kt-badge-xs kt-badge-light kt-badge-warning">{{ $prokerPending }} pending</span>
                                @endif
                                @if($prokerTerlambat > 0)
                                    <span class="kt-badge kt-badge-xs kt-badge-light kt-badge-destructive">{{ $prokerTerlambat }} terlambat</span>
                                @endif
                                @if($prokerNonaktif > 0)
                                    <span class="kt-badge kt-badge-xs kt-badge-light kt-badge-secondary">{{ $prokerNonaktif }} nonaktif</span>
                                @endif
                            </div>
                        </div>

                        {{-- Pekerjaan --}}
                        <div class="rounded-lg border border-border bg-muted/25 p-3 flex flex-col gap-2 tabular-nums">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium text-foreground">Pekerjaan</span>
                                <span class="font-semibold {{ $pekerjaanPct >= 100 && $pekTotal > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-primary' }}">{{ $pekerjaanPct }}%</span>
                            </div>
                            <div class="h-1.5 w-full rounded-full bg-muted overflow-hidden">
                                <div class="h-full rounded-full {{ $pekerjaanPct >= 100 && $pekTotal > 0 ? 'bg-emerald-500' : 'bg-primary' }}" style="width: {{ min(100, $pekerjaanPct) }}%"></div>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5 text-[11px] pt-0.5">
                                <span class="text-muted-foreground font-medium">{{ $pekSelesai }}/{{ $pekTotal }} selesai</span>
                                @if($pekProses > 0)
                                    <span class="kt-badge kt-badge-xs kt-badge-light kt-badge-primary">{{ $pekProses }} dikerjakan</span>
                                @endif
                                @if($pekTunggu > 0)
                                    <span class="kt-badge kt-badge-xs kt-badge-light kt-badge-secondary">{{ $pekTunggu }} tunggu</span>
                                @endif
                                @if($pekDitunda > 0)
                                    <span class="kt-badge kt-badge-xs kt-badge-light kt-badge-warning">{{ $pekDitunda }} ditunda</span>
                                @endif
                                @if($pekTerlambat > 0)
                                    <span class="kt-badge kt-badge-xs kt-badge-light kt-badge-destructive">{{ $pekTerlambat }} terlambat</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-2">
            {{ $dataManajemen->links() }}
        </div>
    @else
        <x-empty-state icon="ki-filled ki-people"
                       title="Belum ada data monev aktifitas"
                       description="Tidak ditemukan data manajemen pada periode atau kata kunci yang dipilih." />
    @endif
</div>
