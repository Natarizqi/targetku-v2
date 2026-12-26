<?php

namespace App\Http\Controllers\Datatables\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\DataInstansiSubscribeLog;

use Yajra\DataTables\Facades\DataTables;

class RiwayatSubscribeDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        $instansiId = $request->get('instansiId');
        $mode = $request->get('mode');

        $logs = DataInstansiSubscribeLog::with(['instansi', 'creator'])
            ->when($instansiId, fn ($q) => $q->where('instansi_id', $instansiId))
            ->when(in_array($mode, ['aktivasi', 'extend', 'reset'], true), fn ($q) => $q->where('mode', $mode))
            ->latest('id');

        return DataTables::of($logs)
            ->addColumn('waktu', fn ($log) => '<div class="flex flex-col text-xs tabular-nums min-w-[115px]">'
                . '<span class="font-medium text-foreground">' . ($log->created_at ? $log->created_at->translatedFormat('d M Y') : '-') . '</span>'
                . '<span class="text-[11px] text-muted-foreground">' . ($log->created_at ? $log->created_at->format('H:i') : '') . ' WIB</span>'
                . '</div>')
            ->addColumn('instansiNama', fn ($log) => '<div class="flex flex-col min-w-[175px]">'
                . '<span class="font-semibold text-foreground leading-snug">' . e($log->instansi?->nama_instansi ?? '-') . '</span>'
                . ($log->instansi?->kode_instansi ? '<span class="text-[11px] text-muted-foreground tabular-nums">' . e($log->instansi->kode_instansi) . '</span>' : '')
                . '</div>')
            ->addColumn('paketInfo', fn ($log) => '<div class="flex flex-col min-w-[155px] tabular-nums">'
                . '<span class="text-xs font-medium text-foreground">' . e($log->nama_paket) . '</span>'
                . '<span class="text-[11px] text-muted-foreground">+' . number_format((int) $log->lama_hari, 0, ',', '.') . ' hari</span>'
                . '</div>')
            ->addColumn('masaAktif', function ($log) {
                $before = $log->expired_sebelum ? $log->expired_sebelum->translatedFormat('d M Y') : 'Baru';
                $after = $log->expired_sesudah ? $log->expired_sesudah->translatedFormat('d M Y') : '-';

                return '<div class="flex items-center gap-1.5 text-xs tabular-nums whitespace-nowrap">'
                    . '<span class="text-muted-foreground">' . $before . '</span>'
                    . '<i class="ki-filled ki-right text-[10px] text-muted-foreground"></i>'
                    . '<span class="font-semibold text-foreground">' . $after . '</span>'
                    . '</div>';
            })
            ->addColumn('modeBadge', fn ($log) => $log->mode_badge)
            ->addColumn('adminCatatan', fn ($log) => '<div class="flex flex-col gap-0.5 text-xs min-w-[160px]">'
                . '<span class="font-medium text-foreground">' . e($log->creator?->name ?? 'Sistem') . '</span>'
                . ($log->catatan ? '<span class="text-[11px] text-muted-foreground line-clamp-2" title="' . e($log->catatan) . '">' . e($log->catatan) . '</span>' : '')
                . '</div>')
            ->filterColumn('instansiNama', function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama_paket', 'like', "%{$keyword}%")
                        ->orWhere('catatan', 'like', "%{$keyword}%")
                        ->orWhereHas('instansi', fn ($i) => $i->where('nama_instansi', 'like', "%{$keyword}%"))
                        ->orWhereHas('creator', fn ($c) => $c->where('name', 'like', "%{$keyword}%"));
                });
            })
            ->rawColumns(['waktu', 'instansiNama', 'paketInfo', 'masaAktif', 'modeBadge', 'adminCatatan'])
            ->toJson();
    }
}
