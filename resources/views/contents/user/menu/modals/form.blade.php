@php
    $quickIcons = [
        'ki-filled ki-element-11' => 'Dashboard',
        'ki-filled ki-office-bag' => 'Instansi',
        'ki-filled ki-chart-line-up' => 'KPI',
        'ki-filled ki-briefcase' => 'Program Kerja',
        'ki-filled ki-chart-simple' => 'Laporan',
        'ki-filled ki-shield-tick' => 'User & Role',
        'ki-filled ki-setting-2' => 'Pengaturan',
        'ki-filled ki-users' => 'SDM',
        'ki-filled ki-document' => 'Dokumen',
        'ki-filled ki-messages' => 'Forum',
        'ki-filled ki-discount' => 'Promosi',
        'ki-filled ki-gift' => 'Bonus',
        'ki-filled ki-book-open' => 'Panduan',
        'ki-filled ki-folder' => 'Folder',
        'ki-filled ki-calendar' => 'Jadwal',
        'ki-filled ki-lock' => 'Keamanan',
    ];
@endphp

<x-modal id="modal_menu" title="Tambah Menu" size="max-w-[660px]">
    <form id="form_menu" class="flex flex-col gap-4">
        @csrf
        <input type="hidden" id="menu_id" value="" />

        <div class="grid sm:grid-cols-3 gap-4">
            <div class="flex flex-col gap-1.5 sm:col-span-2">
                <label class="kt-form-label text-sm" for="namaMenu">Nama Menu</label>
                <input type="text" id="namaMenu" name="namaMenu" class="kt-input" placeholder="Contoh: Data KPI" required />
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="urutanMenu">Urutan</label>
                <input type="number" id="urutanMenu" name="urutanMenu" class="kt-input tabular-nums" value="1" min="0" required />
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="menuSection">Tipe Item</label>
            <select id="menuSection" name="menuSection" class="kt-select" required>
                <option value="0">Item Menu (Link / Parent Dropdown)</option>
                <option value="1">Judul Section (Pembatas Grup Sidebar)</option>
            </select>
        </div>

        <div id="menu_item_only_fields" class="flex flex-col gap-4">
            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="urlMenuPicker">Pilih Cepat Route Aplikasi</label>
                    <select id="urlMenuPicker" class="kt-select">
                        <option value="#"># — Parent / Dropdown (Tanpa Link)</option>
                        @foreach($availableRoutes as $routeItem)
                            <option value="{{ $routeItem['name'] }}">
                                {{ $routeItem['name'] }} ({{ $routeItem['uri'] }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="urlMenu">Nama Route / URL</label>
                    <input type="text" id="urlMenu" name="urlMenu" class="kt-input font-mono text-xs" placeholder="Contoh: user.index atau #" value="#" />
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="parentMenu">Parent Menu</label>
                    <select id="parentMenu" name="parentMenu" class="kt-select">
                        <option value="0">— Menu Utama (Root) —</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="urlParam">Parameter URL (Opsional)</label>
                    <input type="text" id="urlParam" name="urlParam" class="kt-input" placeholder="Kosongkan jika tidak ada" />
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <label class="kt-form-label text-sm" for="iconMenu">Class Ikon (KeenIcons)</label>
                <div class="flex items-center gap-2.5">
                    <span id="icon_preview_box" class="inline-flex items-center justify-center size-9 rounded-lg border border-border bg-accent/40 text-primary shrink-0">
                        <i id="icon_preview_el" class="ki-filled ki-element-11 text-lg"></i>
                    </span>
                    <input type="text" id="iconMenu" name="iconMenu" class="kt-input font-mono text-xs" placeholder="Contoh: ki-filled ki-briefcase" />
                </div>
                <div class="flex flex-wrap gap-1.5 pt-1">
                    @foreach($quickIcons as $iconClass => $iconLabel)
                        <button type="button"
                                data-quick-icon="{{ $iconClass }}"
                                title="{{ $iconLabel }} ({{ $iconClass }})"
                                class="kt-btn kt-btn-outline kt-btn-icon kt-btn-xs">
                            <i class="{{ $iconClass }} text-sm"></i>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="permissionList">Permission Akses</label>
                <select id="permissionList" name="permissionList[]" class="kt-select" multiple>
                    @foreach($permission as $perm)
                        <option value="{{ $perm->id }}">{{ $perm->name }}</option>
                    @endforeach
                </select>
                <span class="text-2xs text-secondary-foreground">Ketik untuk mencari &amp; memilih satu atau beberapa permission. Klik tanda × untuk menghapus.</span>
            </div>
        </div>

        <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
            <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
        </div>
    </form>
</x-modal>
