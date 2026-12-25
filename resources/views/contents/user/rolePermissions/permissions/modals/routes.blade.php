<x-modal id="modal_permission_routes" title="Route Permission Terkait" size="max-w-[760px]">
    <div class="flex flex-col gap-5">
        <form id="form_add_route_perm" class="flex flex-col sm:flex-row gap-2.5 items-end">
            @csrf
            <div class="flex flex-col gap-1.5 grow w-full">
                <label class="kt-form-label text-xs" for="routePermissionSelect">Cari &amp; Tambahkan Route Permission</label>
                <select id="routePermissionSelect" name="routePermission" class="kt-select" required>
                    <option value="">Ketik untuk mencari route permission...</option>
                    @foreach($allRoutePermissions as $rp)
                        <option value="{{ $rp->id }}">
                            {{ $rp->name }}@if($rp->keterangan) — {{ $rp->keterangan }}@endif
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm shrink-0">
                <i class="ki-filled ki-plus text-xs"></i>
                Tambah
            </button>
        </form>

        <div class="kt-scrollable-x-auto border border-border rounded-lg">
            <table id="table_permission_routes" class="kt-table align-middle text-sm w-full">
                <thead>
                    <tr>
                        <th class="min-w-[240px]">Nama Route</th>
                        <th class="min-w-[220px]">Keterangan</th>
                        <th class="w-[70px]">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
    </x-slot:footer>
</x-modal>
