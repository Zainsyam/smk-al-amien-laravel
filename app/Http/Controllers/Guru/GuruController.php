<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index(){
        return view('guru.dashboard', [
            'title' => 'Halaman Dashboard Guru',
            'subtitle' => 'Halaman Guru'
        ]);
    }

    public function jadwalmengajar(){
        return view('guru.jadwalmengajar',[
            'title' => 'Halaman Jadwal Mengajar',
            'subtitle' => 'Halaman Jadwal',
        ]);
    }

    public function inputnilai(){
        return view('guru.inputnilai',[
            'title' => 'Halaman Input Nilai',
            'subtitle' => 'Halaman Nilai',
        ]);
    }

    public function tambahnilai(){
        return view('guru.tambahnilai',[
            'title' => 'Halaman Tambah Nilai',
            'subtitle' => 'Halaman Nilai',
        ]);
    }

    public function nilaiafektif(){
        return view('guru.nilaiafektif',[
            'title' => 'Halaman Nilai Afektif dan Psikimotorik',
            'subtitle' => 'Halaman Nilai AP',
        ]);
    }

    public function absensisiswa(){
        return view('guru.absensisiswa',[
            'title' => 'Halaman Absensi Siswa',
            'subtitle' => 'Halaman Absensi'
        ]);
    }

    public function tambahabsensi(){
        return view('guru.tambahabsensi',[
            'title' => 'Halaman Tambah Absensi',
            'subtitle' => 'Halaman Tambah',
        ]);
    }


}