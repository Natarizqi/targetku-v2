@php
    $kanbanColumns = [
        ['key' => 'todo', 'label' => 'Daftar Tunggu', 'dot' => '#64748B'],
        ['key' => 'doing', 'label' => 'Sedang Dikerjakan', 'dot' => '#2563EB'],
        ['key' => 'done', 'label' => 'Selesai', 'dot' => '#15803D'],
        ['key' => 'pending', 'label' => 'Ditunda', 'dot' => '#D97706'],
    ];
@endphp

<div id="pekerjaan_kanban_view" class="hidden flex-col gap-4">
    <div class="kt-card">
        <div class="kt-card-content p-3.5 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 grow">
                <div class="kt-input kt-input-sm w-full sm:max-w-xs">
                    <i class="ki-filled ki-magnifier text-muted-foreground"></i>
                    <input type="text" id="kanban_search_input" placeholder="Cari judul pekerjaan..." />
                </div>
                <div class="w-full sm:w-[190px]">
                    <select id="kanban_filter_prioritas" class="kt-select kt-select-sm">
                        <option value="">Semua Prioritas</option>
                        @foreach($prioritas as $pr)
                            <option value="{{ $pr->id }}">{{ $pr->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <span class="text-xs text-muted-foreground shrink-0">Seret kartu antar kolom atau klik badge status untuk ubah progres.</span>
        </div>
    </div>

    <div class="overflow-x-auto pb-2 -mx-1 px-1">
        <div class="grid grid-cols-4 gap-3.5 min-w-[960px]" id="kanban_board_grid">
            @foreach($kanbanColumns as $col)
                <div class="kanban-column rounded-xl border border-border bg-muted/25 flex flex-col min-h-[420px] transition-colors"
                     data-kanban-col="{{ $col['key'] }}">
                    <div class="px-3.5 py-3 border-b border-border flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="size-2 rounded-full shrink-0" style="background-color: {{ $col['dot'] }}"></span>
                            <span class="text-xs font-semibold text-foreground truncate">{{ $col['label'] }}</span>
                            <span class="kt-badge kt-badge-xs kt-badge-light kt-badge-secondary tabular-nums" data-kanban-count="{{ $col['key'] }}">0</span>
                        </div>
                        <button type="button"
                                onclick="openPekerjaanModal('{{ $col['key'] }}')"
                                class="kt-btn kt-btn-xs kt-btn-icon kt-btn-ghost"
                                title="Tambah pekerjaan di {{ $col['label'] }}">
                            <i class="ki-filled ki-plus text-xs"></i>
                        </button>
                    </div>
                    <div class="p-2.5 flex flex-col gap-2.5 grow" data-kanban-list="{{ $col['key'] }}">
                        <div class="text-center py-8 text-xs text-muted-foreground">Memuat...</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
