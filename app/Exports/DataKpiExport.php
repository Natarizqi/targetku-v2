<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

use App\Support\Tenancy\TenantContext;

use App\Models\DataKpi;

use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class DataKpiExport implements FromView, ShouldAutoSize
{
    public $instansiId;

    public $tahun;

    public $search;

    public function __construct(Request $request)
    {
        $tenant = TenantContext::current();
        $this->instansiId = $tenant->isSuperAdmin()
            ? $request->get('instansiId')
            : $tenant->instansiId();
        $this->tahun = $request->get('tahun');
        $this->search = $request->get('search');
    }

    public function view(): View
    {
        $instansiId = $this->instansiId;
        $tahun = $this->tahun;
        $search = $this->search;

        $dataKpi = DataKpi::query()
            ->with(['instansi', 'programKerja', 'areaKinerjaUtama', 'namaKpi'])
            ->withCount('programKerja as totalProgramKerja')
            ->when($instansiId, function ($query) use ($instansiId) {
                $query->where('instansi_id', $instansiId);
            })
            ->when($tahun, function ($query) use ($tahun) {
                $query->where('tahun', $tahun);
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('namaKpi', function ($q2) use ($search) {
                        $q2->where('nama', 'like', '%' . $search . '%');
                    })->orWhere('nama', 'like', '%' . $search . '%');
                });
            })
            ->get();

        return view('contents.kpi.dataKpi.export_excel_pdf', [
            'dataKpi' => $dataKpi,
            'tahun' => $tahun,
        ]);
    }
}
