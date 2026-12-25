<?php

namespace App\Imports;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithLimit;
use Maatwebsite\Excel\Concerns\WithEvents;

use Maatwebsite\Excel\Events\BeforeImport;

use App\Helpers\Helpers;

use App\Models\ProgramKerjaData;
use App\Models\ProgramKerjaBiaya;
use App\Models\ProgramKerjaPekerjaan;
use App\Models\MasterPrioritasPekerjaan;
use App\Models\DataManajemen;

class ProgramKerjaPekerjaanImport implements ToModel, WithHeadingRow, WithChunkReading, WithMultipleSheets, WithLimit, WithEvents, ShouldQueue
{
    public $totalData = 0;

    public function __construct($modeImport, $headingExcel, $programKerjaId)
    {
        $this->modeImport = $modeImport;
        $this->headingExcel = $headingExcel;
        $this->programKerjaId = $programKerjaId;
    }

    public function registerEvents(): array
    {
        return [
            BeforeImport::class => function (BeforeImport $event) {
                $totalRows = $event->getReader()->getTotalRows();

                if (!empty($totalRows)) {
                    $this->totalData =  $totalRows['Sheet1'];
                }
            },
        ];
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $modeImport = $this->modeImport;
        $programKerjaId = $this->programKerjaId;

        if ($modeImport == 1) {
            $proker = ProgramKerjaData::where('id', $programKerjaId)->with('user')->first();
            
            if ($proker->user->isNotEmpty()) {
                foreach ($proker->user as $itemLeader) {
                    // Hitung Sisa Biaya
                    $biayaTotal = ProgramKerjaBiaya::where('program_kerja_id', $programKerjaId)->select('total_biaya')->first()->total_biaya;
                    $totalBiayaPekerjaan = ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)->sum('biaya');
                    $prioritas = MasterPrioritasPekerjaan::where('nama', $row['prioritas'])->first();

                    $sisaBiaya = $biayaTotal - $totalBiayaPekerjaan;

                    if ($row['biaya'] > $sisaBiaya) {
                        return;
                    }

                    // Save Data
                    $saveData = ProgramKerjaPekerjaan::create([
                        'program_kerja_id' => $programKerjaId,
                        'judul' => $row['nama_pekerjaan'],
                        'catatan' => $row['catatan'],
                        'prioritas_id' => $prioritas->id,
                        'biaya' => $row['biaya'],
                        'batas_waktu' => $row['batas_waktu'],
                        'status_pekerjaan' => 1,
                        'leader_id' => $itemLeader->id
                    ]);
                }
            }
        } else {
            // Hitung Sisa Biaya
            $dataLeader = DataManajemen::where('noreg', $row['leader'])
                                            ->whereHas('programKerja', function ($query) use ($programKerjaId) {
                                                $query->where('program_kerja_data.id', $programKerjaId);
                                            })
                                            ->first();

            if ($dataLeader) {
                $biayaTotal = ProgramKerjaBiaya::where('program_kerja_id', $programKerjaId)->select('total_biaya')->first()->total_biaya;
                $totalBiayaPekerjaan = ProgramKerjaPekerjaan::where('program_kerja_id', $programKerjaId)->sum('biaya');
                $prioritas = MasterPrioritasPekerjaan::where('nama', $row['prioritas'])->first();

                $sisaBiaya = $biayaTotal - $totalBiayaPekerjaan;

                if ($row['biaya'] > $sisaBiaya) {
                    return;
                }

                // Save Data
                $saveData = ProgramKerjaPekerjaan::create([
                    'program_kerja_id' => $programKerjaId,
                    'judul' => $row['nama_pekerjaan'],
                    'catatan' => $row['catatan'],
                    'prioritas_id' => $prioritas->id,
                    'biaya' => $row['biaya'],
                    'batas_waktu' => $row['batas_waktu'],
                    'status_pekerjaan' => 1,
                    'leader_id' => $dataLeader->id
                ]);
            }
        }
    }

    public function totalData(): int
    {
        return $this->totalData;
    }

    public function headingRow(): int
    {
        return 1;
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function limit(): int
    {
        return 10;
    }

    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }
}