<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function profil()
    {
        return view('profil');
    }

    public function jurusan()
    {
        return view('jurusan');
    }

    public function ppdb()
    {
        return view('ppdb');
    }
}
