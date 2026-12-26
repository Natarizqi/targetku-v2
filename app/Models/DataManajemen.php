<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Concerns\CheckInstansiManajemen;

class DataManajemen extends Model
{
    use CheckInstansiManajemen;
    use HasFactory;
    protected $table = "data_manajemen";

    protected $fillable = [
        'noreg',
        'nama_lengkap',
        'gelar_depan',
        'gelar_belakang',
        'kelamin',
        'jabatan',
        'status',
        'biografi_singkat',
        'instansi_id',
        'no_hp',
        'unit_kerja_id'
    ];

    public function user()
    {
        return $this->morphOne(User::class, 'user');
    }

    public function instansiManajemen()
    {
        return $this->belongsTo(DataInstansi::class, 'instansi_id', 'id');
    }

    public function jabatanPegawai()
    {
        return $this->belongsTo(MasterJabatan::class, 'jabatan', 'id')->withoutGlobalScope('cekStatus');
    }

    public function unitKerja()
    {
        return $this->belongsTo(MasterUnitKerja::class, 'unit_kerja_id', 'id')->withoutGlobalScope('cekStatus');
    }

    public function getJabatanDisplayAttribute(): string
    {
        if ($this->jabatanPegawai?->nama) {
            return $this->jabatanPegawai->nama;
        }

        if (! empty($this->jabatan) && ! is_numeric($this->jabatan)) {
            return (string) $this->jabatan;
        }

        return '-';
    }

    public function getFotoBase64Attribute(): ?string
    {
        if (empty($this->foto)) {
            return null;
        }

        $path = 'public/manajemen/foto/' . $this->foto;
        if (! \Illuminate\Support\Facades\Storage::exists($path)) {
            return null;
        }

        $content = \Illuminate\Support\Facades\Storage::get($path);

        return $content ? base64_encode($content) : null;
    }

    public function getStatusBadgeAttribute()
    {
        if ($this->status == 'N') {
            return '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-destructive">Tidak Aktif</span>';
        }

        return '<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-success">Aktif</span>';
    }

    public function getNamaGelarAttribute()
    {
        return trim(implode(' ', array_filter([
            $this->gelar_depan,
            $this->nama_lengkap,
            $this->gelar_belakang,
        ])));
    }

    public function programKerja()
    {
        return $this->belongsToMany(ProgramKerjaData::class, 'program_kerja_user', 'manajemen_id', 'program_kerja_id')->using(ProgramKerjaUser::class);
    }

    public function leaderProgramKerja()
    {
        return $this->hasMany(ProgramKerjaData::class, 'leader_id', 'id');
    }

    public function pekerjaanSaya()
    {
        return $this->hasMany(ProgramKerjaPekerjaan::class, 'leader_id', 'id');
    }

    public function paketSubscribe()
    {
        return $this->belongsTo(MasterSubscribeManajemen::class, 'subscribe_id', 'id');
    }

    public function hitungTotalProkerRingkasan($sort, $filterTanggal)
    {
        $mulai = $filterTanggal['mulai'];
        $selesai = $filterTanggal['selesai'];

        return $this::checkInstansiManual()
            ->withCount([
                'leaderProgramKerja as totalLeaderProgramKerja' => function ($query) use ($mulai, $selesai) {
                    return $query
                        ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                            return $query->whereDate('mulai_program_kerja', $mulai)->orWhereDate('batas_waktu', $mulai);
                        }, function ($query)  use ($mulai, $selesai) {
                            return $query->whereDate('batas_waktu', '>=', $mulai)
                                ->whereDate('mulai_program_kerja', '<=', $selesai);
                        });
                }
            ])
            ->orderBy('totalLeaderProgramKerja', $sort)
            ->first();
    }

    public function hitungTotalTerlambatProkerRingkasan($sort, $filterTanggal)
    {
        $now = date('Y-m-d');
        $mulai = $filterTanggal['mulai'];
        $selesai = $filterTanggal['selesai'];

        return $this::checkInstansiManual()
            ->withCount([
                'leaderProgramKerja as programKerjaTerlambat' => function ($query) use ($now, $mulai, $selesai) {
                    return $query->where('status_pengerjaan', '!=', 'selesai')
                        ->where('status_program_kerja', 'aktif')
                        ->whereDate('batas_waktu', '<', $now)
                        ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                            return $query->whereDate('mulai_program_kerja', $mulai)->orWhereDate('batas_waktu', $mulai);
                        }, function ($query)  use ($mulai, $selesai) {
                            return $query->whereDate('batas_waktu', '>=', $mulai)
                                ->whereDate('mulai_program_kerja', '<=', $selesai);
                        });
                },
            ])
            ->orderBy('programKerjaTerlambat', $sort)->first();
    }

    public function hitungTotalPekerjaanRingkasan($sort, $filterTanggal)
    {
        $mulai = $filterTanggal['mulai'];
        $selesai = $filterTanggal['selesai'];

        return $this::checkInstansiManual()
            ->withCount([
                'pekerjaanSaya as totalPekerjaan' => function ($query) use ($mulai, $selesai) {
                    return $query
                        ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                            return $query->whereDate('batas_waktu', $mulai)->orWhereDate('batas_waktu', $mulai);
                        }, function ($query)  use ($mulai, $selesai) {
                            return $query->whereDate('batas_waktu', '>=', $mulai)
                                ->whereDate('batas_waktu', '<=', $selesai);
                        });
                }
            ])
            ->orderBy('totalPekerjaan', $sort)->first();
    }

    public function hitungTotalTerlambatPekerjaanRingkasan($sort, $filterTanggal)
    {
        $now = date('Y-m-d');
        $mulai = $filterTanggal['mulai'];
        $selesai = $filterTanggal['selesai'];

        return $this::checkInstansiManual()->withCount([
            'pekerjaanSaya as totalPekerjaanTerlambat' => function ($query) use ($now, $mulai, $selesai) {
                return $query->where('status_pekerjaan', '!=', 'done')
                    ->whereDate('batas_waktu', '<', $now)
                    ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                        return $query->whereDate('batas_waktu', $mulai)->orWhereDate('batas_waktu', $mulai);
                    }, function ($query)  use ($mulai, $selesai) {
                        return $query->whereDate('batas_waktu', '>=', $mulai)
                            ->whereDate('batas_waktu', '<=', $selesai);
                    });
            },
        ])
            ->orderBy('totalPekerjaanTerlambat', $sort)->first();
    }

    public function scopeKontribusiManajemen($query, $programKerjaId, $now)
    {
        return $query->checkInstansiManual()
            ->whereHas('programKerja', function ($query) use ($programKerjaId) {
                $query->where('program_kerja_data.id', $programKerjaId);
            })
            ->withCount([
                'pekerjaanSaya as totalPekerjaan' => function ($query) use ($now, $programKerjaId) {
                    return $query->where('program_kerja_id', $programKerjaId);
                },
                'pekerjaanSaya as berjalan' => function ($query) use ($now, $programKerjaId) {
                    return $query->where('status_pekerjaan', '!=', 'done')
                        ->where('program_kerja_id', $programKerjaId)
                        ->whereDate('batas_waktu', '>=', $now);
                },
                'pekerjaanSaya as selesai' => function ($query) use ($now, $programKerjaId) {
                    return $query->where('status_pekerjaan', 'done')
                        ->where('program_kerja_id', $programKerjaId);
                },
                'pekerjaanSaya as terlambat' => function ($query) use ($now, $programKerjaId) {
                    return $query->where('status_pekerjaan', '!=', 'done')
                        ->where('program_kerja_id', $programKerjaId)
                        ->whereDate('batas_waktu', '<', $now);
                },
            ]);
    }

    public function scopeKontribusiPekerjaanManajemenSemua($query, $now, $filterTanggal)
    {
        $mulai = $filterTanggal['mulai'];
        $selesai = $filterTanggal['selesai'];

        return $query->checkInstansiManual()
            ->withCount([
                'pekerjaanSaya as totalPekerjaan' => function ($query) use ($mulai, $selesai) {
                    return $query
                        ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                            return $query->whereDate('batas_waktu', $mulai)->orWhereDate('batas_waktu', $mulai);
                        }, function ($query)  use ($mulai, $selesai) {
                            return $query->whereDate('batas_waktu', '>=', $mulai)
                                ->whereDate('batas_waktu', '<=', $selesai);
                        });
                },
                'pekerjaanSaya as totalPekerjaanSelesai' => function ($query) use ($mulai, $selesai) {
                    return $query->where('status_pekerjaan', 'done')
                        ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                            return $query->whereDate('batas_waktu', $mulai)->orWhereDate('batas_waktu', $mulai);
                        }, function ($query)  use ($mulai, $selesai) {
                            return $query->whereDate('batas_waktu', '>=', $mulai)
                                ->whereDate('batas_waktu', '<=', $selesai);
                        });
                },
                'pekerjaanSaya as totalPekerjaanDikerjakan' => function ($query) use ($now, $mulai, $selesai) {
                    return $query->where('status_pekerjaan', 'doing')
                        ->whereDate('batas_waktu', '>=', $now)
                        ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                            return $query->whereDate('batas_waktu', $mulai)->orWhereDate('batas_waktu', $mulai);
                        }, function ($query)  use ($mulai, $selesai) {
                            return $query->whereDate('batas_waktu', '>=', $mulai)
                                ->whereDate('batas_waktu', '<=', $selesai);
                        });
                },
                'pekerjaanSaya as totalPekerjaanTerlambat' => function ($query) use ($now, $mulai, $selesai) {
                    return $query->where('status_pekerjaan', '!=', 'done')
                        ->whereDate('batas_waktu', '<', $now)
                        ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                            return $query->whereDate('batas_waktu', $mulai)->orWhereDate('batas_waktu', $mulai);
                        }, function ($query)  use ($mulai, $selesai) {
                            return $query->whereDate('batas_waktu', '>=', $mulai)
                                ->whereDate('batas_waktu', '<=', $selesai);
                        });
                },
                'pekerjaanSaya as totalPekerjaanDaftartunggu' => function ($query) use ($now, $mulai, $selesai) {
                    return $query->where('status_pekerjaan', 'todo')
                        ->whereDate('batas_waktu', '>=', $now)
                        ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                            return $query->whereDate('batas_waktu', $mulai)->orWhereDate('batas_waktu', $mulai);
                        }, function ($query)  use ($mulai, $selesai) {
                            return $query->whereDate('batas_waktu', '>=', $mulai)
                                ->whereDate('batas_waktu', '<=', $selesai);
                        });
                },
                'pekerjaanSaya as totalPekerjaanDitunda' => function ($query) use ($now, $mulai, $selesai) {
                    return $query->where('status_pekerjaan', 'pending')
                        ->whereDate('batas_waktu', '>=', $now)
                        ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                            return $query->whereDate('batas_waktu', $mulai)->orWhereDate('batas_waktu', $mulai);
                        }, function ($query)  use ($mulai, $selesai) {
                            return $query->whereDate('batas_waktu', '>=', $mulai)
                                ->whereDate('batas_waktu', '<=', $selesai);
                        });
                },
            ]);
    }

    public function scopeKontribusiProgramKerjaManajemenSemua($query, $now, $filterTanggal)
    {
        $mulai = $filterTanggal['mulai'];
        $selesai = $filterTanggal['selesai'];

        return $query->checkInstansiManual()->withCount([
            'leaderProgramKerja as totalLeaderProgramKerja' => function ($query) use ($mulai, $selesai) {
                return $query
                    ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                        return $query->whereDate('mulai_program_kerja', $mulai)->orWhereDate('batas_waktu', $mulai);
                    }, function ($query)  use ($mulai, $selesai) {
                        return $query->whereDate('batas_waktu', '>=', $mulai)
                            ->whereDate('mulai_program_kerja', '<=', $selesai);
                    });
            },
            'leaderProgramKerja as programKerjaSelesai' => function ($query) use ($now, $mulai, $selesai) {
                return $query->where('status_pengerjaan', 'selesai')
                    ->where('status_program_kerja', 'aktif')
                    ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                        return $query->whereDate('mulai_program_kerja', $mulai)->orWhereDate('batas_waktu', $mulai);
                    }, function ($query)  use ($mulai, $selesai) {
                        return $query->whereDate('batas_waktu', '>=', $mulai)
                            ->whereDate('mulai_program_kerja', '<=', $selesai);
                    });
            },
            'leaderProgramKerja as programKerjaBerjalan' => function ($query) use ($now, $mulai, $selesai) {
                return $query->where('status_pengerjaan', 'berjalan')
                    ->where('status_program_kerja', 'aktif')
                    ->whereDate('batas_waktu', '>=', $now)
                    ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                        return $query->whereDate('mulai_program_kerja', $mulai)->orWhereDate('batas_waktu', $mulai);
                    }, function ($query)  use ($mulai, $selesai) {
                        return $query->whereDate('batas_waktu', '>=', $mulai)
                            ->whereDate('mulai_program_kerja', '<=', $selesai);
                    });
            },
            'leaderProgramKerja as programKerjaPending' => function ($query) use ($now, $mulai, $selesai) {
                return $query->where('status_pengerjaan', 'pending')
                    ->where('status_program_kerja', 'aktif')
                    ->whereDate('batas_waktu', '>=', $now)
                    ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                        return $query->whereDate('mulai_program_kerja', $mulai)->orWhereDate('batas_waktu', $mulai);
                    }, function ($query)  use ($mulai, $selesai) {
                        return $query->whereDate('batas_waktu', '>=', $mulai)
                            ->whereDate('mulai_program_kerja', '<=', $selesai);
                    });
            },
            'leaderProgramKerja as programKerjaTerlambat' => function ($query) use ($now, $mulai, $selesai) {
                return $query->where('status_pengerjaan', '!=', 'selesai')
                    ->where('status_program_kerja', 'aktif')
                    ->whereDate('batas_waktu', '<', $now)
                    ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                        return $query->whereDate('mulai_program_kerja', $mulai)->orWhereDate('batas_waktu', $mulai);
                    }, function ($query)  use ($mulai, $selesai) {
                        return $query->whereDate('batas_waktu', '>=', $mulai)
                            ->whereDate('mulai_program_kerja', '<=', $selesai);
                    });
            },
            'leaderProgramKerja as programKerjaTidakAktif' => function ($query) use ($now, $mulai, $selesai) {
                return $query->where('status_program_kerja', 'tidak')
                    ->when(strtotime($mulai) == strtotime($selesai), function ($query) use ($mulai, $selesai) {
                        return $query->whereDate('mulai_program_kerja', $mulai)->orWhereDate('batas_waktu', $mulai);
                    }, function ($query)  use ($mulai, $selesai) {
                        return $query->whereDate('batas_waktu', '>=', $mulai)
                            ->whereDate('mulai_program_kerja', '<=', $selesai);
                    });
            },
        ]);
    }

    public function semuaManajemen()
    {
        return collect([
            'daftarManajemen' => $this->checkInstansiManual()->take(6)->pluck('nama_lengkap'),
            'jumlahManajemen' => $this->checkInstansiManual()->count()
        ]);
    }
}
