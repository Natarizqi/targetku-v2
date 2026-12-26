<?php

namespace App\Helpers;

class Helpers
{
    public static function instance(): self
    {
        static $instance = null;

        return $instance ??= new self;
    }

    public function retunJson($code, $message, $response = null)
    {
        return response()->json([
            'code' => $code,
            'message' => $message,
            'response' => $response,
        ], $code);
    }

    public function formatRupiah($angka)
    {
        return 'Rp ' . number_format((float) ($angka ?? 0), 2, ',', '.');
    }

    public function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        // Uncomment one of the following alternatives
        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    public function generateTahun()
    {
        $tahun = [];
        $maxtahun = 2100;

        for ($i = 2017; $i <= $maxtahun; $i++) {
            $tahun[] = $i;
        }

        return $tahun;
    }

    public function convertTanggal($tanggal, $format)
    {
        $tanggalFix = date($format, strtotime($tanggal));

        return $tanggalFix;
    }

    public function mappingStatusPengerjaan($code)
    {
        switch ($code) {
            case '1':
                return 'berjalan';
                break;
            case '2':
                return 'pending';
                break;
            case '3':
                return 'selesai';
                break;
            default:
                return null;
        }
    }

    public function mappingPembandingKpi()
    {
        return collect([
            [
                'id' => 1,
                'code' => '<',
                'view' => 'Kurang dari',
            ],
            [
                'id' => 2,
                'code' => '<=',
                'view' => 'Kurang dari Sama dengan',
            ],
            [
                'id' => 3,
                'code' => '>',
                'view' => 'Lebih dari',
            ],
            [
                'id' => 4,
                'code' => '>=',
                'view' => 'Lebih dari Sama dengan',
            ],
            [
                'id' => 5,
                'code' => '==',
                'view' => 'Sama Dengan',
            ],
        ]);
    }

    public function mappingUnitPengukuranKpi()
    {
        return collect([
            [
                'id' => 1,
                'code' => '%',
                'view' => 'Persen',
            ],
            [
                'id' => 2,
                'code' => 'orang',
                'view' => 'Orang',
            ],
            [
                'id' => 3,
                'code' => 'bulan',
                'view' => 'Bulan',
            ],
            [
                'id' => 4,
                'code' => 'hari',
                'view' => 'Hari',
            ],
            [
                'id' => 5,
                'code' => 'rupiah',
                'view' => 'Rupiah',
            ],
            [
                'id' => 6,
                'code' => 'skala',
                'view' => 'Skala',
            ],
            [
                'id' => 7,
                'code' => 'training',
                'view' => 'Training',
            ],
            [
                'id' => 8,
                'code' => 'modul',
                'view' => 'Modul',
            ],
            [
                'id' => 9,
                'code' => 'kegiatan',
                'view' => 'Kegiatan',
            ],
            [
                'id' => 10,
                'code' => 'jam',
                'view' => 'Jam',
            ],
        ]);
    }

    public function listStatusPekerjaan()
    {
        return collect([
            [
                'id' => 1,
                'code' => 'list',
                'view' => 'Daftar Tunggu',
            ],
            [
                'id' => 2,
                'code' => 'open',
                'view' => 'Pekerjaan Bisa Dimulai',
            ],
            [
                'id' => 3,
                'code' => 'onprogress',
                'view' => 'Sedang Dikerjakan',
            ],
            [
                'id' => 4,
                'code' => 'done',
                'view' => 'Selesai',
            ],
            [
                'id' => 5,
                'code' => 'hold',
                'view' => 'Ditunda',
            ],
        ]);
    }

    public function mappingStatusPekerjaanKanban($code)
    {
        switch ($code) {
            case '1':
                return [
                    'code' => 'list',
                    'view' => 'Daftar Tunggu',
                ];
                break;
            case '2':
                return [
                    'code' => 'open',
                    'view' => 'Pekerjaan Bisa Dimulai',
                ];
                break;
            case '3':
                return [
                    'code' => 'onprogress',
                    'view' => 'Sedang Dikerjakan',
                ];
                break;
            case '4':
                return [
                    'code' => 'done',
                    'view' => 'Selesai',
                ];
                break;
            case '5':
                return [
                    'code' => 'hold',
                    'view' => 'Ditunda',
                ];
                break;
            default:
                return null;
        }
    }

    public function status()
    {
        $data = [
            [
                'kode' => 'Y',
                'ket' => 'Aktif',
            ],
            [
                'kode' => 'N',
                'ket' => 'Tidak Aktif',
            ],
        ];

        return $data;
    }

    public function statusRegistrasi()
    {
        return [
            [
                'value' => 'Menunggu',
                'text' => 'Menunggu Verifikasi',
                'label' => '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-info">Menunggu Verifikasi</span>',
            ],
            [
                'value' => 'Setuju',
                'text' => 'Setujui Registrasi',
                'label' => '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-success">Telah Disetujui</span>',
            ],
            [
                'value' => 'Ditolak',
                'text' => 'Tolak',
                'label' => '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-destructive">Ditolak</span>',
            ],
        ];
    }

    public function randomClassColor()
    {
        $data = [
            'primary',
        ];

        return $data;
    }

    public function filterTanggal($tanggal)
    {
        $tanggal = trim((string) $tanggal);

        if ($tanggal === '' || ! str_contains($tanggal, ' - ')) {
            $tahun = date('Y');

            return [
                'mulai' => "{$tahun}-01-01",
                'selesai' => "{$tahun}-12-31",
                'tahun' => $tahun,
            ];
        }

        $batasWaktu = explode(' - ', $tanggal, 2);

        $mulai = date('Y-m-d', strtotime(str_replace('/', '-', trim($batasWaktu[0]))));
        $selesai = date('Y-m-d', strtotime(str_replace('/', '-', trim($batasWaktu[1]))));
        $tahun = date('Y', strtotime(str_replace('/', '-', trim($batasWaktu[0]))));

        return [
            'mulai' => $mulai,
            'selesai' => $selesai,
            'tahun' => $tahun,
        ];
    }

    public function hitungAnggaranAktifitas($itemAktifitas)
    {
        $totalBiaya = (float) ($itemAktifitas->totalBiaya?->total_biaya ?? 0);
        $totalBiayaPekerjaan = (float) ($itemAktifitas->total_biaya_pekerjaan ?? 0);

        if ($totalBiaya != 0) {
            $biayaDigunakan = round(($totalBiayaPekerjaan / $totalBiaya) * 100, 1);
        } else {
            $biayaDigunakan = 0;
        }

        $biayaPekerjaan = $this->formatRupiah($totalBiayaPekerjaan);

        return [
            'biayaDigunakan' => $biayaDigunakan,
            'biayaPekerjaan' => $biayaPekerjaan,
        ];
    }

    public function progressPekerjaanAktifitas($itemAktifitas)
    {
        if ($itemAktifitas->semuaPekerjaan != 0) {
            $dataProgress = round(($itemAktifitas->selesai / $itemAktifitas->semuaPekerjaan) * 100, 1);
        } else {
            $dataProgress = 0;
        }

        return $dataProgress;
    }

    public function hitungPenggunaanAnggaranPekerjaan($itemPekerjaan)
    {
        $anggaran = (float) ($itemPekerjaan->anggaran ?? 0);

        if ($anggaran == 0) {
            return 0;
        }

        return round(((float) ($itemPekerjaan->biaya ?? 0) / $anggaran) * 100, 1);
    }
}
