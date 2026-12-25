<?php

namespace App\Http\Controllers\Web\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

use App\Helpers\Helpers;
use App\Models\SistemParameter;
use App\Models\ProgramKerjaData;
use App\Models\DataManajemen;
use App\Models\DataInstansi;
use App\Models\ProgramKerjaPekerjaan;

use Carbon\Carbon;

class HomeController extends Controller
{
    public $helpers;
    public $programKerja;
    public $sistemParameter;
    public $dataManajemen;
    public $dataInstansi;
    public $pekerjaan;

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
        $this->programKerja = new ProgramKerjaData;
        $this->sistemParameter = new SistemParameter;
        $this->dataManajemen = new DataManajemen;
        $this->dataInstansi = new DataInstansi;
        $this->pekerjaan = new ProgramKerjaPekerjaan;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $globalLabel = $this->sistemParameter->settingDefault();

        $data = [
            'globalLabel' => $globalLabel,
            'merchant' => collect([])
        ];

        return view('contents.home.landing', $data);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function dashboard()
    {
        //Masih Global dan tidak per user ??
        $data['randomClassColor'] = $this->helpers->randomClassColor();

        // if(Auth::user()->user_type == 'App\Models\Admin')
        // {
        $dateMulai = Carbon::now()->subDays('2');
        $dateStart = Carbon::now()->subDays('2')->isoFormat('YYYY-MM-DD');
        $dateEnd = Carbon::now()->addDays('3')->isoFormat('YYYY-MM-DD');
        $data['user'] = Auth::user();

        $filterTanggal = $this->helpers->filterTanggal('01-01-' . date('Y') . ' - 31-12-' . date('Y'));

        $data['statProgramKerja'] = $this->programKerja->rangkumanSemuaProgramKerja($filterTanggal);
        $data['biayaProgramKerja'] = $this->programKerja->totalBiayaSemuaProgramKerja($filterTanggal);

        if (Auth::user()->user_type == 'App\Models\Admin') {
            $data['semuaInstansi'] = $this->dataInstansi->semuaInstansi();
            $data['topInstansi'] = $this->dataInstansi->withCount([
                'manajemen as jumlahManajemen',
                'programKerja as jumlahProgramKerja'
            ])->take('7')->get();
        } else {
            $data['semuaManajemen'] = $this->dataManajemen->semuaManajemen();
            $data['pekerjaanDikerjakan'] = ProgramKerjaPekerjaan::where('status_pekerjaan', 'on progress')
                ->whereHas('programKerja', function ($query) {
                    $query->where('instansi_id', Auth::user()->user->id);
                })
                ->with('programKerja', function ($query) {
                    $query->with('instansi');
                })
                ->take('7')
                ->get();
        }
        // dd($data['topInstansi']);
        $data['days'] = $dateMulai;
        $data['prokerPerTanggal'] = $this->programKerja
            ->with('leader')
            ->when($dateStart, function ($query) use ($dateStart, $dateEnd) {
                $query->whereDate('mulai_program_kerja', '<=', $dateStart)
                    ->orWhereDate('batas_waktu', '<=', $dateEnd);
            })
            ->select(DB::raw('
                                            *, DATE(mulai_program_kerja) as mulaiProker, DATE(batas_waktu) as akhirProker
                                        '))
            ->orderBy('mulai_program_kerja', 'ASC')
            ->get();
        $data['topProgramKerja'] = $this->programKerja
            ->with([
                'leader', 'totalBiaya',
                'user' => function ($query) {
                    $query->select('nama_lengkap');
                }
            ])
            ->withCount([
                'pekerjaan as totalSelesai' => function ($query) {
                    return $query->where('status_pekerjaan', 'done');
                },
                'user as jumlahManajemen',
                'pekerjaan as totalPekerjaan'
            ])
            ->withSum('totalBiaya as biayaPekerjaan', 'total_biaya')
            ->orderBy('biayaPekerjaan', 'desc')
            ->first();
        $data['prokerBerjalan'] = $this->programKerja
            ->where('status_pengerjaan', 'berjalan')
            ->with('totalBiaya', 'leader')
            ->with('instansi')
            ->withCount([
                'pekerjaan as totalPekerjaan',
                'pekerjaan as totalSelesai' => function ($query) {
                    return $query->where('status_pekerjaan', 'done');
                }
            ])
            ->orderBy('batas_waktu', 'ASC')
            ->get();

        // }

        return view('contents.home.index', $data);
    }
}
