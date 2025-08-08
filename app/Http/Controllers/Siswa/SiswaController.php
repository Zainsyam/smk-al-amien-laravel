<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Jadwalpelajaran;
use App\Models\Tahunajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    public function index()
    {
        return view('siswa.dashboard', [
            'title' => 'Halaman Dashboard Siswa',
            'subtitle' => 'Halaman Siswa'
        ]);
    }

    public function datapribadi()
    {
        $user = Auth::user();

        return view('siswa.datapribadi', [
            'title' => 'Halaman Data Pribadi',
            'subtitle' => 'Halaman Pribadi',
            'data' => $user->siswa,
        ]);
    }

    public function rekapabsensi()
    {
        $user = Auth::user();

        $tahunAjaran = Tahunajaran::where('status', true)->first();

        $rekap = Absensi::selectRaw('SUM(is_hadir) as total_hadir, SUM(is_sakit) as total_sakit, SUM(is_alpa) as total_alpa, SUM(is_izin) as total_izin, SUM(is_pulang) as total_pulang')
            ->where('siswa_id', $user->siswa->id)
            ->where('kelas_id', $user->siswa->kelas_id)
            ->where('tahunajaran_id', $tahunAjaran->idtahunajaran)
            ->first();

        return view('siswa.rekapabsensi', [
            'title' => 'Halaman Data Rekap Absensi',
            'subtitle' => 'Halaman Absensi',
            'data' => $rekap,
            'siswa' => $user->siswa,
        ]);
    }

    public function jadwal(Request $request)
    {
        $user = Auth::user();
        $user->load('siswa');

        $siswa = $user->siswa;

        $hari = $request->query('hari');

        $jadwal = [];
        if ($hari) {
            $jadwal = Jadwalpelajaran::with('guru')->where('kelas_id', $siswa->kelas_id)->where('hari', ucfirst($hari))->orderBy('jam', 'asc')->get();
        }

        return view('siswa.jadwal', [
            'title' => 'Halaman Data Rekap Absensi',
            'subtitle' => 'Halaman Absensi',
            'data' => $jadwal,
            'siswa' => $siswa,
        ]);
    }
}
