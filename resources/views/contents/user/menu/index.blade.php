@extends('layouts.app')

@section('title', 'Manajemen Menu')

@section('content')
    <x-page-header title="Manajemen Menu" subtitle="Atur struktur menu navigasi sidebar, ikon, urutan, dan hak akses permission">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openMenuModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Menu
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Struktur Menu Sidebar" tableId="table_menu">
        <x-slot:thead>
            <tr>
                <th>Nama Menu</th>
                <th>Tipe</th>
                <th>Route / URL</th>
                <th>Parent</th>
                <th>Ikon</th>
                <th>Hak Akses</th>
                <th class="w-[80px]">Urutan</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    <x-modal id="modal_menu" title="Tambah Menu" size="max-w-[640px]">
        <form id="form_menu" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="menu_id" value="" />

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="namaMenu">Nama Menu</label>
                    <input type="text" id="namaMenu" name="namaMenu" class="kt-input" placeholder="Contoh: Data KPI" required />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="menuSection">Tipe Item</label>
                    <select id="menuSection" name="menuSection" class="kt-select" required>
                        <option value="0">Item Menu</option>
                        <option value="1">Judul Section</option>
                    </select>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="urlMenu">Nama Route (atau # untuk parent)</label>
                    <input type="text" id="urlMenu" name="urlMenu" class="kt-input" placeholder="Contoh: user.index atau #" value="#" />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="urlParam">Parameter URL (opsional)</label>
                    <input type="text" id="urlParam" name="urlParam" class="kt-input" placeholder="Kosongkan jika tidak ada" />
                </div>
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div class="flex flex-col gap-1.5 sm:col-span-2">
                    <label class="kt-form-label text-sm" for="parentMenu">Parent Menu</label>
                    <select id="parentMenu" name="parentMenu" class="kt-select">
                        <option value="0">— Menu Utama (Root) —</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="urutanMenu">Urutan</label>
                    <input type="number" id="urutanMenu" name="urutanMenu" class="kt-input tabular-nums" value="1" min="0" required />
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="iconMenu">Class Ikon (KeenIcons)</label>
                <input type="text" id="iconMenu" name="iconMenu" class="kt-input" placeholder="Contoh: ki-filled ki-element-11" />
                <span class="text-xs text-muted-foreground">Gunakan class KeenIcons seperti <code>ki-filled ki-briefcase</code> atau <code>ki-filled ki-chart-line-up</code>.</span>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="permissionList">Permission Akses</label>
                <select id="permissionList" name="permissionList[]" class="kt-select min-h-[150px]" multiple>
                    @foreach($permission as $perm)
                        <option value="{{ $perm->id }}">{{ $perm->name }}</option>
                    @endforeach
                </select>
                <span class="text-xs text-muted-foreground">Tahan Ctrl/Cmd untuk memilih beberapa permission.</span>
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
            </div>
        </form>
    </x-modal>
@endsection

@push('scripts')
<script>
const loadParentMenuOptions = async (selectedId = 0) => {
    const select = document.getElementById('parentMenu');
    select.innerHTML = '<option value="0">— Menu Utama (Root) —</option>';
    try {
        const res = await fetch('{{ route('menu.select-parent') }}', { headers: { Accept: 'application/json' } });
        const data = await res.json();
        (data.response || []).forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id;
            opt.textContent = item.nama_menu;
            if (Number(selectedId) === Number(item.id)) opt.selected = true;
            select.appendChild(opt);
        });
    } catch {}
};

document.addEventListener('DOMContentLoaded', () => {
    $('#table_menu').DataTable({
        paging: false,
        ordering: false,
        ajax: {
            url: '{{ route('menu.datatable') }}',
            type: 'POST',
        },
        columns: [
            { data: 'nama_menu', name: 'nama_menu' },
            { data: 'section_menu', name: 'section_menu', orderable: false, searchable: false },
            { data: 'urls', name: 'url', orderable: false },
            { data: 'parent_menu', name: 'parent_menu', orderable: false, searchable: false },
            { data: 'icon', name: 'icon', orderable: false, searchable: false },
            { data: 'hak_akses', name: 'hak_akses', orderable: false, searchable: false },
            { data: 'urutan_menu', name: 'urutan', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    const formMenu = document.getElementById('form_menu');
    formMenu.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('menu_id').value;
        const url = id ? `{{ url('menu') }}/${id}/update` : '{{ route('menu.store') }}';
        const method = id ? 'PUT' : 'POST';

        await App.submitAjaxForm(formMenu, {
            url,
            method,
            tableSelector: '#table_menu',
            modalId: 'modal_menu',
        });
    });
});

window.openMenuModal = async () => {
    const form = document.getElementById('form_menu');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('menu_id').value = '';
    document.getElementById('urlMenu').value = '#';
    document.getElementById('urutanMenu').value = '1';
    document.querySelector('#modal_menu [data-modal-title]').textContent = 'Tambah Menu';
    await loadParentMenuOptions(0);
    App.openModal('modal_menu');
};

window.editMenu = async (id) => {
    const form = document.getElementById('form_menu');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('menu') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data menu');
        return;
    }

    const m = data.response;
    await loadParentMenuOptions(m.parent_menu || 0);
    document.getElementById('menu_id').value = m.id;
    document.getElementById('namaMenu').value = m.nama_menu || '';
    document.getElementById('menuSection').value = String(m.section_menu ?? 0);
    document.getElementById('urlMenu').value = m.url || '#';
    document.getElementById('urlParam').value = m.url_param || '';
    document.getElementById('iconMenu').value = m.icon || '';
    document.getElementById('urutanMenu').value = m.urutan ?? 1;

    const permIds = (m.permissions || []).map((p) => Number(p.id));
    const permSelect = document.getElementById('permissionList');
    Array.from(permSelect.options).forEach((opt) => {
        opt.selected = permIds.includes(Number(opt.value));
    });

    document.querySelector('#modal_menu [data-modal-title]').textContent = 'Ubah Menu';
    App.openModal('modal_menu');
};
</script>
@endpush
