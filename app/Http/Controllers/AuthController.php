<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function login()
    {
        return view('login');
    }
    
    public function loginproses(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            switch ($user->role) {
                case 'Admin':
                    return redirect()->route('panel');
                case 'Guru':
                    return redirect()->route('panel');
                case 'Siswa':
                    return redirect()->route('panel');
                case 'Wali Kelas':
                    return redirect()->route('panel');
                default:
                    Auth::logout();
                    return redirect()->route('login')->with('error', 'Role tidak dikenali');
            }

        } else {
            return back()->with('error', 'Username atau Password salah');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}