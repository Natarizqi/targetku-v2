<?php

namespace App\Helpers;

class Helpers
{
    public function retunJson($code, $message, $response = null)
    {
        return response()->json([
            'code' => $code,
            'message' => $message,
            'response' => $response
        ], $code);
    }

    public function formatRupiah($angka)
    {
        return "Rp " . number_format($angka, 2, ',', '.');
    }

    function formatBytes($bytes, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');

        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        // Uncomment one of the following alternatives
        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    public function generateTahun()
    {
        $tahun = array();
        $maxtahun = 2100;
        for ($i = 2017; $i <= $maxtahun; $i++) {
            $tahun[] = $i;
        }

        return $tahun;
    }

    function convertTanggal($tanggal, $format)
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
                'view' => 'Kurang dari'
            ],
            [
                'id' => 2,
                'code' => '<=',
                'view' => 'Kurang dari Sama dengan'
            ],
            [
                'id' => 3,
                'code' => '>',
                'view' => 'Lebih dari'
            ],
            [
                'id' => 4,
                'code' => '>=',
                'view' => 'Lebih dari Sama dengan'
            ],
            [
                'id' => 5,
                'code' => '==',
                'view' => 'Sama Dengan'
            ]
        ]);
    }

    public function mappingUnitPengukuranKpi()
    {
        return collect([
            [
                'id' => 1,
                'code' => '%',
                'view' => 'Persen'
            ],
            [
                'id' => 2,
                'code' => 'orang',
                'view' => 'Orang'
            ],
            [
                'id' => 3,
                'code' => 'bulan',
                'view' => 'Bulan'
            ],
            [
                'id' => 4,
                'code' => 'hari',
                'view' => 'Hari'
            ],
            [
                'id' => 5,
                'code' => 'rupiah',
                'view' => 'Rupiah'
            ],
            [
                'id' => 6,
                'code' => 'skala',
                'view' => 'Skala'
            ],
            [
                'id' => 7,
                'code' => 'training',
                'view' => 'Training'
            ],
            [
                'id' => 8,
                'code' => 'modul',
                'view' => 'Modul'
            ],
            [
                'id' => 9,
                'code' => 'kegiatan',
                'view' => 'Kegiatan'
            ],
            [
                'id' => 10,
                'code' => 'jam',
                'view' => 'Jam'
            ]
        ]);
    }

    public function listStatusPekerjaan()
    {
        return collect([
            [
                'id' => 1,
                'code' => 'list',
                'view' => 'Daftar Tunggu'
            ],
            [
                'id' => 2,
                'code' => 'open',
                'view' => 'Pekerjaan Bisa Dimulai'
            ],
            [
                'id' => 3,
                'code' => 'onprogress',
                'view' => 'Sedang Dikerjakan'
            ],
            [
                'id' => 4,
                'code' => 'done',
                'view' => 'Selesai'
            ],
            [
                'id' => 5,
                'code' => 'hold',
                'view' => 'Ditunda'
            ]
        ]);
    }

    public function mappingStatusPekerjaanKanban($code)
    {
        switch ($code) {
            case '1':
                return [
                    'code' => 'list',
                    'view' => 'Daftar Tunggu'
                ];
                break;
            case '2':
                return [
                    'code' => 'open',
                    'view' => 'Pekerjaan Bisa Dimulai'
                ];
                break;
            case '3':
                return [
                    'code' => 'onprogress',
                    'view' => 'Sedang Dikerjakan'
                ];
                break;
            case '4':
                return [
                    'code' => 'done',
                    'view' => 'Selesai'
                ];
                break;
            case '5':
                return [
                    'code' => 'hold',
                    'view' => 'Ditunda'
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
                'ket' => 'Aktif'
            ],
            [
                'kode' => 'N',
                'ket' => 'Tidak Aktif'
            ]
        ];

        return $data;
    }

    public function statusRegistrasi()
    {
        $data = [
            [
                'value' => 'Menunggu',
                'text' => 'Menunggu Verifikasi',
                'label' => '<label class="badge badge-info py-2">Menunggu Verifikasi</label>'
            ],
            [
                'value' => 'Setuju',
                'text' => 'Setujui Registrasi',
                'label' => '<label class="badge badge-success py-2">Telah disetujui </label>'
            ],
            [
                'value' => 'Ditolak',
                'text' => 'Tolak',
                'label' => '<label class="badge badge-danger py-2">Tolak</label>'
            ]
        ];
        return $data;
    }

    public function randomClassColor()
    {
        $data = [
            'primary'
        ];
        return $data;
    }

    public function filterTanggal($tanggal)
    {
        $batasWaktu = explode(' - ', $tanggal);

        $mulai = date('Y-m-d', strtotime(str_replace('/', '-', $batasWaktu[0])));
        $selesai = date('Y-m-d', strtotime(str_replace('/', '-', $batasWaktu[1])));
        $tahun = date('Y', strtotime(str_replace('/', '-', $batasWaktu[0])));

        return [
            'mulai' => $mulai,
            'selesai' => $selesai,
            'tahun' => $tahun
        ];
    }

    public function hitungAnggaranAktifitas($itemAktifitas)
    {
        if ($itemAktifitas->totalBiaya->total_biaya != 0) {
            $biayaDigunakan = round(($itemAktifitas->total_biaya_pekerjaan / $itemAktifitas->totalBiaya->total_biaya) * 100, 1);
        } else {
            $biayaDigunakan = 0;
        }

        $biayaPekerjaan = $this->formatRupiah($itemAktifitas->total_biaya_pekerjaan);

        return [
            'biayaDigunakan' => $biayaDigunakan,
            'biayaPekerjaan' => $biayaPekerjaan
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
        return round(($itemPekerjaan->biaya / $itemPekerjaan->anggaran) * 100, 1);
    }
}
