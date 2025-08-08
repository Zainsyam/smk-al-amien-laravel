<?php

namespace App\Http\Controllers\Walikelas;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\NilaiAfektif;
use App\Models\NilaiPsikomotorik;
use App\Models\Siswa;
use App\Models\Tahunajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalikelasController extends Controller
{
    public function index()
    {
        return view('walikelas.dashboard', [
            'title' => 'Halaman Dashboard Walikelas',
            'subtitle' => 'Halaman Walikelas'
        ]);
    }

    public function rekapabsensi(Request $request)
    {
        $user = Auth::user();
        $user->load('walikelas');

        $walikelas = $user->walikelas;

        $tahunAjaran = Tahunajaran::where('status', true)->first();

        $dataTahunAjaran = Tahunajaran::where('tahun', $tahunAjaran->tahun)->get()->keyBy('idtahunajaran');

        $siswaList = [];
        $data = [];

        $kelas = $walikelas->kelas_id;
        $semester = $request->query('semester', $tahunAjaran->idtahunajaran);
        if ($kelas && $semester) {
            $siswaList = Siswa::with('kelas')
                ->where('kelas_id', $kelas)
                ->get()
                ->keyBy('id');

            $data = Absensi::where('kelas_id', $kelas)
                ->where('tahunajaran_id', $semester)
                ->get()
                ->groupBy('siswa_id');
        }

        return view('walikelas.rekapwalikelas', [
            'title' => 'Halaman Rekap Wali Kelas',
            'subtitle' => 'Halaman Rekap',
            'guru' => $user->guru,
            'tahunAjaran' => $tahunAjaran,
            'siswaList' => $siswaList,
            'data' => $data,
            'dataTahunAjaran' => $dataTahunAjaran,
            'titleExport' => sprintf('Klasifikasi Siswa. Tahun %s (%s)', $tahunAjaran->tahun, $dataTahunAjaran[$semester]->semester),
        ]);
    }

    public function nilaisiswa(Request $request)
    {
        $user = Auth::user();
        $user->load('walikelas');

        $walikelas = $user->walikelas;

        $tahunAjaran = Tahunajaran::where('status', true)->first();

        $dataTahunAjaran = Tahunajaran::where('tahun', $tahunAjaran->tahun)->get()->keyBy('idtahunajaran');

        $kelas = $walikelas->kelas_id;
        $semester = $request->query('semester', $tahunAjaran->idtahunajaran);
        if ($kelas && $semester) {
            $siswaList = Siswa::with('kelas')
                ->where('kelas_id', $kelas)
                ->get()
                ->keyBy('id');
        }

        return view('walikelas.nilaisiswa', [
            'title' => 'Halaman Nilai Wali Kelas',
            'subtitle' => 'Halaman Nilai',
            'tahunAjaran' => $tahunAjaran,
            'siswaList' => $siswaList,
            'dataTahunAjaran' => $dataTahunAjaran,
        ]);
    }

    public function nilaisiswadetail(Siswa $siswa)
    {
        $tahunAjaran = Tahunajaran::where('status', true)->first();

        $siswaId = $siswa->id;

        $nilaiPas = Nilai::where('siswa_id', $siswaId)->where('kelas_id', $siswa->kelas_id)->where('tahunajaran_id', $tahunAjaran->idtahunajaran)->get()->groupBy('guru_id');
        $nilaiAfektif = NilaiAfektif::where('siswa_id', $siswaId)->where('kelas_id', $siswa->kelas_id)->where('tahunajaran_id', $tahunAjaran->idtahunajaran)->get()->groupBy('guru_id');
        $nilaiPsikomotorik = NilaiPsikomotorik::where('siswa_id', $siswaId)->where('kelas_id', $siswa->kelas_id)->where('tahunajaran_id', $tahunAjaran->idtahunajaran)->get()->groupBy('guru_id');

        // Gabungkan semua guru_id dari ketiga sumber
        $guruIds = $nilaiPas->keys()
            ->merge($nilaiAfektif->keys())
            ->merge($nilaiPsikomotorik->keys())
            ->unique();

        $guruList = Guru::whereIn('id', $guruIds)->get();

        $data = $guruList->map(function ($guru) use ($nilaiPas, $nilaiAfektif, $nilaiPsikomotorik) {
            $guruId = $guru->id;

            $pas = isset($nilaiPas[$guruId]) ? $nilaiPas[$guruId]->avg('nilai') : '-';
            $afektif = $this->getPenilaian($nilaiAfektif, $guruId);
            $psikomotorik = $this->getPenilaian($nilaiPsikomotorik, $guruId);

            return (object)[
                'mapel' => $guru->matapelajaran,
                'nilai' => $pas,
                'afektif' => $afektif,
                'psikomotorik' => $psikomotorik,
            ];
        });

        $absen = Absensi::where('siswa_id', $siswaId)
            ->where('kelas_id', $siswa->kelas_id)
            ->where('tahunajaran_id', $tahunAjaran->idtahunajaran)
            ->get();

        $total['hadir'] = $absen->sum('is_hadir');
        $total['alpa'] = $absen->sum('is_alpa');
        $total['izin']  = $absen->sum('is_izin');
        $total['sakit'] = $absen->sum('is_sakit');
        $total['pulang'] = $absen->sum('is_pulang');

        return view('walikelas.nilaisiswadetail', [
            'title' => 'Halaman Nilai Wali Kelas',
            'subtitle' => 'Halaman Nilai',
            'tahunAjaran' => $tahunAjaran,
            'siswa' => $siswa,
            'data' => $data,
            'total' => $total,
        ]);
    }

    public function afektifpsikomotorik(Request $request)
    {
        $user = Auth::user();
        $user->load('walikelas');

        $walikelas = $user->walikelas;

        $tahunAjaran = Tahunajaran::where('status', true)->first();

        $dataTahunAjaran = Tahunajaran::where('tahun', $tahunAjaran->tahun)->get()->keyBy('idtahunajaran');

        $siswaList = [];
        $data = [];

        $dataKelas = Kelas::get();

        $kelas = $walikelas->kelas_id;
        $semester = $request->query('semester', $tahunAjaran->idtahunajaran);
        if ($kelas && $semester) {
            $siswaList = Siswa::with('kelas')
                ->where('kelas_id', $kelas)
                ->get()
                ->keyBy('id');

            $dataAfektif = NilaiAfektif::where('kelas_id', $kelas)
                ->where('tahunajaran_id', $semester)
                ->get()
                ->groupBy('siswa_id');

            $dataPsikomotorik = NilaiPsikomotorik::where('kelas_id', $kelas)
                ->where('tahunajaran_id', $semester)
                ->get()
                ->groupBy('siswa_id');

            $data = $siswaList->map(function ($siswa) use ($dataAfektif, $dataPsikomotorik) {
                return (object) [
                    'siswa_id' => $siswa->id,
                    'nis' => $siswa->nis,
                    'nama' => $siswa->name,
                    'kelas' => $siswa->kelas->namakelas,
                    'afektif_baik' => $this->sumByCondition($dataAfektif, $siswa->id, 'is_baik'),
                    'afektif_kurangbaik' => $this->sumByCondition($dataAfektif, $siswa->id, 'is_kurangbaik'),
                    'afektif_buruk' => $this->sumByCondition($dataAfektif, $siswa->id, 'is_buruk'),
                    'psikomotorik_baik' => $this->sumByCondition($dataPsikomotorik, $siswa->id, 'is_baik'),
                    'psikomotorik_kurangbaik' => $this->sumByCondition($dataPsikomotorik, $siswa->id, 'is_kurangbaik'),
                    'psikomotorik_buruk' => $this->sumByCondition($dataPsikomotorik, $siswa->id, 'is_buruk'),
                ];
            });
        }

        return view('walikelas.afektifpsikomotorik', [
            'title' => 'Halaman Afektif dan Psikomotorik Wali Kelas',
            'subtitle' => 'Halaman Afektif Psikomotorik',
            'guru' => $user->guru,
            'tahunAjaran' => $tahunAjaran,
            'data' => $data,
            'dataKelas' => $dataKelas,
            'dataTahunAjaran' => $dataTahunAjaran,
            'siswaList' => $siswaList,
        ]);
    }

    public function klasifikasi(Request $request)
    {
        $user = Auth::user();
        $user->load('walikelas');

        $walikelas = $user->walikelas;

        $tahunAjaran = Tahunajaran::where('status', true)->first();

        $dataTahunAjaran = Tahunajaran::where('tahun', $tahunAjaran->tahun)->get()->keyBy('idtahunajaran');

        $siswaList = [];
        $data = [];

        $dataKelas = Kelas::get();

        $kelas = $walikelas->kelas_id;
        $semester = $request->query('semester', $tahunAjaran->idtahunajaran);
        if ($kelas && $semester) {
            $siswaList = Siswa::with('kelas')
                ->where('kelas_id', $kelas)
                ->get()
                ->keyBy('id');

            $dataAfektif = NilaiAfektif::where('kelas_id', $kelas)
                ->where('tahunajaran_id', $semester)
                ->get()
                ->groupBy('siswa_id');

            $dataPsikomotorik = NilaiPsikomotorik::where('kelas_id', $kelas)
                ->where('tahunajaran_id', $semester)
                ->get()
                ->groupBy('siswa_id');

            $data = $siswaList->map(function ($siswa) use ($dataAfektif, $dataPsikomotorik) {
                return (object) [
                    'siswa_id' => $siswa->id,
                    'nis' => $siswa->nis,
                    'nama' => $siswa->name,
                    'kelas' => $siswa->kelas->namakelas,
                    'afektif' => $this->getPenilaian($dataAfektif, $siswa->id),
                    'psikomotorik' => $this->getPenilaian($dataPsikomotorik, $siswa->id),
                ];
            });
        }

        return view('walikelas.klasifikasi', [
            'title' => 'Naive Bayes Klasifikasi',
            'subtitle' => 'Naive Bayes Klasifikasi',
            'guru' => $user->guru,
            'tahunAjaran' => $tahunAjaran,
            'data' => $data,
            'dataKelas' => $dataKelas,
            'dataTahunAjaran' => $dataTahunAjaran,
        ]);
    }

    protected function getPenilaian($data, $id)
    {
        $value = $data[$id] ?? null;
        if (!$value) {
            return '';
        }

        $nilai = [
            'Baik' => $value->sum('is_baik'),
            'Kurang Baik' => $value->sum('is_kurangbaik'),
            'Buruk' => $value->sum('is_buruk'),
        ];

        return array_search(max($nilai), $nilai);
    }

    protected function sumByCondition($data, $id, $value = 'is_baik')
    {
        $selected = $data[$id] ?? null;
        if (!$selected) {
            return 0;
        }

        return $selected->sum($value);
    }
}
