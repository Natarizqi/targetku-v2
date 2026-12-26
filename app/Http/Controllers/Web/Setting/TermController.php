<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use App\Helpers\Helpers;
use App\Http\Requests\Setting\TermRequest;

use App\Models\Term;

class TermController extends Controller
{
    public Helpers $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        return view('contents.setting.term.index', [
            'judul_term' => $this->judulTerm(),
        ]);
    }

    public function store(TermRequest $request)
    {
        $nama = $request->validated('nama_term');
        $saved = DB::transaction(fn () => Term::updateOrCreate(
            ['nama_term' => $nama],
            [
                'nama_term' => $nama,
                'isi' => $request->validated('isi'),
                'slug' => Str::slug($nama),
            ]
        ));

        return $saved
            ? $this->helpers->retunJson(200, 'Dokumen syarat & kebijakan berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Dokumen syarat & kebijakan gagal ditambahkan');
    }

    public function show($id)
    {
        $term = Term::find($id);

        return $term
            ? $this->helpers->retunJson(200, 'Dokumen ditemukan', $term)
            : $this->helpers->retunJson(404, 'Dokumen tidak ditemukan');
    }

    public function edit($id)
    {
        $term = Term::find($id);

        return $term
            ? $this->helpers->retunJson(200, 'Dokumen ditemukan', $term)
            : $this->helpers->retunJson(404, 'Dokumen tidak ditemukan');
    }

    public function update(TermRequest $request, $id)
    {
        $term = Term::find($id);

        if (! $term) {
            return $this->helpers->retunJson(404, 'Dokumen tidak ditemukan');
        }

        $nama = $request->validated('nama_term');
        $saved = DB::transaction(fn () => $term->update([
            'nama_term' => $nama,
            'isi' => $request->validated('isi'),
            'slug' => Str::slug($nama),
        ]));

        return $saved
            ? $this->helpers->retunJson(200, 'Dokumen syarat & kebijakan berhasil diperbarui')
            : $this->helpers->retunJson(400, 'Dokumen syarat & kebijakan gagal diperbarui');
    }

    public function destroy($id)
    {
        $term = Term::find($id);

        if (! $term) {
            return $this->helpers->retunJson(404, 'Dokumen tidak ditemukan');
        }

        DB::transaction(fn () => $term->delete());

        return $this->helpers->retunJson(200, 'Dokumen syarat & kebijakan berhasil dihapus');
    }

    public function judulTerm(): array
    {
        return [
            'Kebijakan Privasi Platform',
            'Syarat dan Ketentuan Pengguna',
            'Lisensi Dan Hak Akses',
        ];
    }
}
