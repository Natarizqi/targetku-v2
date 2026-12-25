<?php

namespace App\Http\Controllers\Datatables\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

use App\Models\DataManajemen;

class DataManajemenDatatable extends Controller
{

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {}

    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $instansi_manajemen_id = $request->instansi_manajemen_id == "semua" ? '' : $request->instansi_manajemen_id;
        $manajemen = DataManajemen::checkInstansiManual()
            ->when($instansi_manajemen_id, function ($query) use ($instansi_manajemen_id) {
                $query->where('instansi_id', $instansi_manajemen_id);
            })
            ->with(['paketSubscribe', 'instansiManajemen', 'unitKerja', 'jabatanPegawai']);

        return DataTables::of($manajemen)
            ->addColumn('namaManajemen', function ($manajemen) {
                $gelarDepan = $manajemen->gelar_depan ? $manajemen->gelar_depan . ' ' : '';
                $gelarBelakang = $manajemen->gelar_belakang ? ' ' . $manajemen->gelar_belakang : '';
                $namaLengkap = $gelarDepan . $manajemen->nama_lengkap . $gelarBelakang;

                return $namaLengkap;
            })
            ->addColumn('namaInstansi', function ($manajemen) {
                return $manajemen->instansiManajemen ? $manajemen->instansiManajemen->nama_instansi : '-';
            })
            ->addColumn('jabatanNama', function ($manajemen) {
                return $manajemen->jabatanPegawai ? $manajemen->jabatanPegawai->nama : '-';
            })
            ->addColumn('unitKerjaNama', function ($manajemen) {
                return $manajemen->unitKerja ? $manajemen->unitKerja->nama : '-';
            })
            ->addColumn('subscribe', function ($dataInstansi) {
                return view('contents.instansi.dataManajemen.customColumn.subscribe', \compact('dataInstansi'));
            })
            ->addColumn('status', function ($manajemen) {
                return view('contents.instansi.dataManajemen.customColumn.status', \compact('manajemen'));
            })
            ->addColumn('action', function ($manajemen) {
                return view('contents.instansi.dataManajemen.customColumn.action', \compact('manajemen'));
            })
            ->toJson();
    }
}
