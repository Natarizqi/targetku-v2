<?php

namespace App\Http\Controllers\Datatables\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\MasterSubscribe;

use Yajra\DataTables\Facades\DataTables;

class PaketSubscribeDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        $paketSubscribe = MasterSubscribe::withCount('instansi');

        return DataTables::of($paketSubscribe)
            ->addColumn('namaPaket', fn ($paket) => '<span class="font-semibold text-foreground">' . e($paket->nama_paket) . '</span>')
            ->addColumn('lamaMasa', function ($paket) {
                $days = (int) $paket->lama_masa_subscribe;
                $approx = $days >= 360
                    ? '~' . round($days / 365, 1) . ' tahun'
                    : ($days >= 30 ? '~' . round($days / 30) . ' bulan' : null);

                return '<div class="flex items-center gap-2 tabular-nums">'
                    . '<span class="font-medium text-foreground">' . number_format($days, 0, ',', '.') . ' hari</span>'
                    . ($approx ? '<span class="text-xs text-muted-foreground">(' . $approx . ')</span>' : '')
                    . '</div>';
            })
            ->addColumn('jumlahInstansi', function ($paket) {
                $count = (int) ($paket->instansi_count ?? 0);

                return '<span class="inline-flex items-center gap-1 text-xs tabular-nums '
                    . ($count > 0 ? 'font-medium text-foreground' : 'text-muted-foreground') . '">'
                    . '<i class="ki-filled ki-office-bag text-xs text-muted-foreground"></i>'
                    . $count . ' Instansi</span>';
            })
            ->addColumn('action', fn ($paketSubscribe) => view('contents.setting.paketSubscribe.customColumn.action', compact('paketSubscribe'))->render())
            ->rawColumns(['namaPaket', 'lamaMasa', 'jumlahInstansi', 'action'])
            ->toJson();
    }
}
