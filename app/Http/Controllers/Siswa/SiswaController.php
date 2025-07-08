<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(){
        return view('siswa.dashboard', [
            'title' => 'Halaman Dashboard Siswa',
            'subtitle' => 'Halaman Siswa'
        ]);
    }

    public function datapribadi(){
        return view('siswa.datapribadi',[
            'title' => 'Halaman Data Pribadi',
            'subtitle' => 'Halaman Pribadi'
        ]);
    }
    
    public function rekapabsensi(){
        return view('siswa.rekapabsensi',[
            'title' => 'Halaman Data Rekap Absensi',
            'subtitle' => 'Halaman Absensi'
        ]);
    }
    
    public function jadwal(){
        return view('siswa.jadwal',[
            'title' => 'Halaman Data Rekap Absensi',
            'subtitle' => 'Halaman Absensi'
        ]);
    }

}