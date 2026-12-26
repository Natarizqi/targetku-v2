<?php

namespace App\Http\Middleware;

use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

use App\Helpers\Helpers;

use App\Models\ProgramKerjaData;

use Closure;

class CheckAksesProgramKerja
{
    protected Helpers $helpers;

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response|RedirectResponse)  $next
     * @return Response|RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $action = Route::currentRouteName() ?? '';
        $explodeAction = explode('.', $action);

        $programKerjaId = Route::current()->parameter('programKerjaId');

        // Check Program Kerja
        $programKerja = ProgramKerjaData::where('id', $programKerjaId)->select('id', 'status_program_kerja', 'nama_program_kerja', 'status_pengerjaan')->first();

        if ($programKerja == null) {
            abort(404);
        } else {
            if ($programKerja->status_program_kerja == 'tidak') {
                abort(403, 'Project ' . $programKerja->nama_program_kerja . ' tidak aktif. Silahkan hubungi pengelola program kerja.');
            } else {
                if ($programKerja->status_pengerjaan == 'selesai') {
                    if (end($explodeAction) == 'store' || end($explodeAction) == 'update' || end($explodeAction) == 'destroy') {
                        $this->helpers = new Helpers;

                        throw new HttpResponseException($this->helpers->retunJson(400, 'Program Kerja sudah selesai. Anda tidak bisa melakukan perubahan lagi'));
                    } else {
                        return $next($request);
                    }
                } else {
                    return $next($request);
                }
            }
        }
    }
}
