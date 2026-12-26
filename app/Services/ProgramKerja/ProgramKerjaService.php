<?php

namespace App\Services\ProgramKerja;

use Illuminate\Support\Facades\DB;

use App\Models\ProgramKerjaData;

class ProgramKerjaService
{
    public function create(array $data): ProgramKerjaData
    {
        return DB::transaction(function () use ($data) {
            $proker = ProgramKerjaData::create([
                'instansi_id' => $data['instansiId'],
                'nama_program_kerja' => $data['namaProgramKerja'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'batas_waktu' => $data['batasWaktu'],
                'mulai_program_kerja' => $data['mulaiProgramKerja'],
                'status_program_kerja' => $data['statusProgramKerja'],
                'status_pengerjaan' => $data['statusPengerjaan'],
                'leader_id' => $data['leaderProgramKerja'],
            ]);

            $proker->totalBiaya()->create([
                'total_biaya' => $data['biayaProgramKerja'] ?? 0,
            ]);

            return $proker;
        });
    }

    public function update(int $id, array $data): bool
    {
        $proker = ProgramKerjaData::find($id);

        if (! $proker) {
            return false;
        }

        return DB::transaction(function () use ($proker, $data) {
            ProgramKerjaData::where('id', $proker->id)->update([
                'instansi_id' => $data['instansiId'],
                'nama_program_kerja' => $data['namaProgramKerja'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'batas_waktu' => $data['batasWaktu'],
                'mulai_program_kerja' => $data['mulaiProgramKerja'],
                'status_program_kerja' => $data['statusProgramKerja'],
                'status_pengerjaan' => $data['statusPengerjaan'],
                'leader_id' => $data['leaderProgramKerja'],
            ]);

            $proker->totalBiaya()->updateOrCreate(
                ['program_kerja_id' => $proker->id],
                ['total_biaya' => $data['biayaProgramKerja'] ?? 0]
            );

            return true;
        });
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function delete(int $id): array
    {
        $proker = ProgramKerjaData::find($id);

        if (! $proker) {
            return ['ok' => false, 'message' => 'Data Program Kerja tidak ditemukan'];
        }

        if ($proker->status_pengerjaan === 'selesai') {
            return ['ok' => false, 'message' => 'Data Program Kerja gagal dihapus karena sudah selesai'];
        }

        DB::transaction(function () use ($proker) {
            $proker->totalBiaya()->delete();
            $proker->pekerjaan()->delete();
            $proker->kpi()->detach();
            $proker->delete();
        });

        return ['ok' => true, 'message' => 'Data Program Kerja berhasil dihapus'];
    }

    /**
     * Ubah status pengerjaan program kerja secara cepat (inline).
     *
     * @return array{ok: bool, message: string}
     */
    public function updateStatus(int $id, string $status): array
    {
        if (! in_array($status, ['berjalan', 'pending', 'selesai'], true)) {
            return ['ok' => false, 'message' => 'Status pengerjaan tidak valid'];
        }

        $proker = ProgramKerjaData::find($id);

        if (! $proker) {
            return ['ok' => false, 'message' => 'Program Kerja tidak ditemukan'];
        }

        DB::transaction(fn () => $proker->update(['status_pengerjaan' => $status]));

        $labels = [
            'berjalan' => 'Berjalan',
            'pending' => 'Pending',
            'selesai' => 'Selesai',
        ];

        return ['ok' => true, 'message' => 'Status Program Kerja diubah menjadi ' . $labels[$status]];
    }
}
