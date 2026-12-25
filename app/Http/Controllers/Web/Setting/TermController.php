<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Term;
use Illuminate\Support\Str;
use Validator;

class TermController extends Controller
{
    public $helpers;

    public function __construct()
    {
        $this->helpers = new \App\Helpers\Helpers;
    }

    public function rules()
    {
        $rules = [
            'nama_term' => 'required',
            'isi' => 'required'
        ];
        return $rules;
    }

    public function messages()
    {
        $messages = [
            'nama_term.required' => 'Judul tidak boleh kosong',
            'isi.required' => 'Isi tidak boleh kosong'
        ];
        return $messages;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = [
            'judul_term' => $this->judulTerm()
        ];
        return view('contents.setting.term.index', $data);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), $this->rules(),  $this->messages());

        if ($validator->fails()) {
            return $this->helpers->retunJson(422, 'Inputan Error. Mohon Cek Ulang', $validator->errors());
        }

        $request['slug'] = Str::of($request['nama_term'])->slug('-');
        unset($request['_token']);
        // Save Data
        $saveData = Term::updateOrCreate(['nama_term' => $request['nama_term']], $request->all());

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Term Of Use Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Term Of Use Gagal ditambahkan');

        return $response;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $term = Term::where('id', $id)->first();

        $term ?
            $response = $this->helpers->retunJson(200, 'Term Of Use ditemukan', $term) :
            $response = $this->helpers->retunJson(404, 'Term Of Use tidak ditemukan');
        return $response;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $term = Term::where('id', $id)->first();

        $term ?
            $response = $this->helpers->retunJson(200, 'Term Of Use ditemukan', $term) :
            $response = $this->helpers->retunJson(404, 'Term Of Use tidak ditemukan');

        return $response;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), $this->rules('update'),  $this->messages());

        if ($validator->fails()) {
            return $this->helpers->retunJson(422, 'Inputan Error. Mohon Cek Ulang', $validator->errors());
        }


        // Update Data

        $saveData = Term::where('id', $id)
            ->update([
                'nama_term' => $request->nama_term,
                'isi' => $request->isi,
                'slug' => Str::of($request['nama_term'])->slug('-')
            ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Term Of Use Berhasil Diperbarui') :
            $response = $this->helpers->retunJson(400, 'Term Of Use Gagal Diperbarui');

        return $response;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $term = Term::where('id', $id)->first();

        if ($term) {
            $term->destroy($id);
            $response = $this->helpers->retunJson(200, 'Term Of Use Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Term Of Use Gagal dihapus');
        }

        return $response;
    }


    public function judulTerm()
    {
        $judul = [
            'Kebijakan Privasi Platform', 'Syarat dan Ketentuan Pengguna', 'Lisensi Dan Hak Akses'
        ];

        return $judul;
    }
}
