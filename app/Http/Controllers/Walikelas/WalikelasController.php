<?php

namespace App\Http\Controllers\Walikelas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WalikelasController extends Controller
{
    public function index(){
        return view('walikelas.dashboard', [
            'title' => 'Halaman Dashboard Walikelas',
            'subtitle' => 'Halaman Walikelas'
        ]);
    }

    public function rekapwalikelas(){
        return view('walikelas.rekapwalikelas', [
            'title' => 'Halaman Rekap Wali Kelas',
            'subtitle' => 'Halaman Rekap'
        ]);
    }
    
    public function nilaisiswa(){
        return view('walikelas.nilaisiswa', [
            'title' => 'Halaman Nilai Wali Kelas',
            'subtitle' => 'Halaman Nilai'
        ]);
    }
    
    public function afektifpsikomotorik(){
        return view('walikelas.afektifpsikomotorik', [
            'title' => 'Halaman Afektif dan Psikomotorik Wali Kelas',
            'subtitle' => 'Halaman Afektif Psikomotorik'
        ]);
    }
}