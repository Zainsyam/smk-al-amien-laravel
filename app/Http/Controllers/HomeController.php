<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Ekstrakurikuler;
use App\Models\Fasilitas;
use App\Models\Galery;
use App\Models\Jurusan;
use App\Models\Ppdb;
use App\Models\ProfilSekolah;
use App\Models\StaffSekolah;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $beritas = Berita::limit(3)->get();
        $fasilitases = Fasilitas::limit(4)->get();
        return view('home', compact('beritas', 'fasilitases'));
    }

    public function profil()
    {
        $profil = ProfilSekolah::first();
        $staffs = StaffSekolah::get();
        return view('profil', compact('profil', 'staffs'));
    }

    public function jurusan()
    {
        $jurusans = Jurusan::get();
        $extras = Ekstrakurikuler::get();
        $galeries = Galery::get();
        return view('jurusan', compact('jurusans', 'extras', 'galeries'));
    }

    public function ppdb()
    {
        $profil = ProfilSekolah::first();
        return view('ppdb', compact('profil'));
    }

    public function ppdbdaftar()
    {
        $profil = ProfilSekolah::first();
        if (!$profil->status_ppdb) {
            abort(403);
        }

        return view('ppdbdaftar');
    }

    public function ppdbsimpan(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string'],
            'tempat_lahir' => ['required', 'string'],
            'tanggal_lahir' => ['required', 'string', 'date'],
            'alamat' => ['required', 'string'],
            'jenis_kelamin' => ['required', 'string'],
            'agama' => ['required', 'string'],
            'nik' => ['required', 'numeric', 'unique:ppdb,nik'],
            'nisn' => ['required', 'numeric',  'unique:ppdb,nisn'],
            'asal_sekolah' => ['required', 'string'],
            'jurusan' => ['required', 'string'],
            'nama_ayah' => ['required', 'string'],
            'pekerjaan_ayah' => ['required', 'string'],
            'nama_ibu' => ['required', 'string'],
            'pekerjaan_ibu' => ['required', 'string'],
            'no_hp' => ['required', 'numeric'],
            'foto' => 'required|image|mimes:jpg,jpeg,png',
            'kk' => 'required|file|mimes:jpg,jpeg,png,pdf',
            'akta' => 'required|file|mimes:jpg,jpeg,png,pdf',
            'ijazah' => 'required|file|mimes:jpg,jpeg,png,pdf',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $data['foto']->store('ppdb/foto', 'public');
        }

        if ($request->hasFile('kk')) {
            $data['kk'] = $data['kk']->store('ppdb/kk', 'public');
        }

        if ($request->hasFile('akta')) {
            $data['akta'] = $data['akta']->store('ppdb/akta', 'public');
        }

        if ($request->hasFile('ijazah')) {
            $data['ijazah'] = $data['ijazah']->store('ppdb/ijazah', 'public');
        }

        $data['register_id'] = $id = time();

        Ppdb::create($data);

        return redirect('ppdb/' . $id)->with('success', 'Data berhasil disubmit.');
    }

    public function ppdbdetail(Ppdb $ppdb)
    {
        return view('ppdbdetail', compact('ppdb'));
    }
}
