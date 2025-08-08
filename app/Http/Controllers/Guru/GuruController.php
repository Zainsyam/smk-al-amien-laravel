<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\NilaiAfektif;
use App\Models\NilaiPsikomotorik;
use App\Models\Siswa;
use App\Models\Tahunajaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruController extends Controller
{
    public function index()
    {
        return view('guru.dashboard', [
            'title' => 'Halaman Dashboard Guru',
            'subtitle' => 'Halaman Guru'
        ]);
    }

    public function jadwalmengajar()
    {
        $user = Auth::user();
        $user->load('guru.jadwalPelajarans');

        return view('guru.jadwalmengajar', [
            'title' => 'Halaman Jadwal Mengajar',
            'subtitle' => 'Halaman Jadwal',
            'guru' => $user->guru,
            'data' => $user->guru?->jadwalPelajarans ?? [],
        ]);
    }

    public function inputnilai(Request $request)
    {
        $user = Auth::user();
        $user->load('guru');

        $guru = $user->guru;

        $tahunAjaran = Tahunajaran::where('status', true)->first();

        $dataTahunAjaran = Tahunajaran::where('tahun', $tahunAjaran->tahun)->get()->keyBy('idtahunajaran');

        $siswaList = [];
        $data = [];

        $dataKelas = Kelas::get();

        $kelas = $request->query('kelas');
        $semester = $request->query('semester', $tahunAjaran->idtahunajaran);
        if ($kelas && $semester) {
            $siswaList = Siswa::with('kelas')
                ->where('kelas_id', $kelas)
                ->get()
                ->keyBy('id');

            $data = Nilai::where('guru_id', $guru->id)
                ->where('kelas_id', $kelas)
                ->where('tahunajaran_id', $semester)
                ->get()
                ->groupBy('siswa_id');
        }

        $nilais = ['NH1', 'NH2', 'NH3', 'NH4', 'NH5', 'NH6', 'NH7', 'NH8', 'PTS', 'PAS'];

        return view('guru.inputnilai', [
            'title' => 'Halaman Input Nilai',
            'subtitle' => 'Halaman Nilai',
            'guru' => $user->guru,
            'tahunAjaran' => $tahunAjaran,
            'siswaList' => $siswaList,
            'data' => $data,
            'nilais' => $nilais,
            'dataKelas' => $dataKelas,
            'dataTahunAjaran' => $dataTahunAjaran,
            'titleExport' => sprintf('Nilai %s. Tahun %s (%s)', $user->guru->matapelajaran, $tahunAjaran->tahun, $dataTahunAjaran[$semester]->semester),
        ]);
    }

    public function tambahnilai(Request $request)
    {
        $tahunAjaran = Tahunajaran::where('status', true)->first();
        $data = [];

        $user = Auth::user();
        $guru = $user->guru;

        $kelas = $request->query('kelas');
        $nilai = $request->query('nilai');
        if ($kelas && $nilai) {
            $siswaList = Siswa::with('kelas')->where('kelas_id', $kelas)->get();

            $nilaiList = Nilai::where('guru_id', $guru->id)
                ->where('kelas_id', $kelas)
                ->where('type_nilai', $nilai)
                ->where('tahunajaran_id', $tahunAjaran->idtahunajaran)
                ->get()
                ->keyBy('siswa_id');

            $data = $siswaList->map(function ($siswa) use ($nilaiList, $guru) {
                return (object) [
                    'siswa_id' => $siswa->id,
                    'nis' => $siswa->nis,
                    'nama' => $siswa->name,
                    'kelas' => $siswa->kelas->namakelas,
                    'matapelajaran' => $guru->matapelajaran,
                    'nilai' => $nilaiList[$siswa->id]->nilai ?? '',
                ];
            });
        }

        $nilais = ['NH1', 'NH2', 'NH3', 'NH4', 'NH5', 'NH6', 'NH7', 'NH8', 'PTS', 'PAS'];

        return view('guru.tambahnilai', [
            'title' => 'Halaman Tambah Nilai',
            'subtitle' => 'Halaman Nilai',
            'tahunAjaran' => $tahunAjaran,
            'kelas' => Kelas::get(),
            'nilais' => $nilais,
            'data' => $data,
        ]);
    }

    public function editnilai(Request $request)
    {
        $user = Auth::user();
        $guru = $user->guru;

        $semester = $request->query('semester');
        $siswa = $request->query('siswa');
        $nilai = $request->query('nilai');
        if (!$siswa || !$semester) {
            return redirect('guru/inputnilai');
        }

        $dataSiswa = Siswa::with('kelas')->where('id', $siswa)->first();

        $dataNilai = '';
        if ($nilai) {
            $dataNilai = Nilai::where('guru_id', $guru->id)
                ->where('kelas_id', $dataSiswa->kelas_id)
                ->where('siswa_id', $siswa)
                ->where('type_nilai', $nilai)
                ->where('tahunajaran_id', $semester)
                ->first();

            if (!$dataNilai) {
                return back()->with('error', 'Data nilai tidak ditemukan');
            }
        }

        $nilais = ['NH1', 'NH2', 'NH3', 'NH4', 'NH5', 'NH6', 'NH7', 'NH8', 'PTS', 'PAS'];

        return view('guru.editnilai', [
            'title' => 'Halaman Edit Nilai',
            'subtitle' => 'Halaman Nilai',
            'dataSiswa' => $dataSiswa,
            'dataSiswa' => $dataSiswa,
            'dataNilai' => $dataNilai,
            'nilais' => $nilais,
            'guru' => $guru,
        ]);
    }

    public function tambahnilaisimpan(Request $request)
    {
        $data = $request->validate([
            'kelas_id' => ['required', 'numeric'],
            'type_nilai' => ['required', 'string'],
            'siswa' => ['required', 'array'],
            'siswa.*.id' => ['required', 'numeric'],
            'siswa.*.nilai' => ['required', 'numeric'],
        ]);

        $tahunAjaran = Tahunajaran::where('status', true)->first();

        $user = Auth::user();
        $guru = $user->guru;

        foreach ($data['siswa'] as $siswa) {
            Nilai::updateOrCreate(
                [
                    'siswa_id' => $siswa['id'],
                    'guru_id' => $guru->id,
                    'kelas_id' => $data['kelas_id'],
                    'type_nilai' => $data['type_nilai'],
                    'tahunajaran_id' => $tahunAjaran->idtahunajaran,
                ],
                [
                    'nilai' => $siswa['nilai'],
                ]
            );
        }

        return redirect('guru/inputnilai')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function tambahnilaiupdate(Request $request)
    {
        $data = $request->validate([
            'id' => ['required', 'numeric'],
            'nilai' => ['required', 'numeric'],
        ]);

        $dataNilai = Nilai::find($data['id']);
        $dataNilai->nilai = $data['nilai'];
        $dataNilai->save();

        return redirect('guru/inputnilai')->with('success', 'Data Berhasil Diupdate');
    }

    public function nilaiafektif(Request $request)
    {
        $user = Auth::user();
        $user->load('guru');

        $guru = $user->guru;

        $tahunAjaran = Tahunajaran::where('status', true)->first();

        $dataTahunAjaran = Tahunajaran::where('tahun', $tahunAjaran->tahun)->get()->keyBy('idtahunajaran');

        $siswaList = [];
        $data = [];

        $dataKelas = Kelas::get();

        $kelas = $request->query('kelas');
        $semester = $request->query('semester', $tahunAjaran->idtahunajaran);
        if ($kelas && $semester) {
            $siswaList = Siswa::with('kelas')
                ->where('kelas_id', $kelas)
                ->get()
                ->keyBy('id');

            $dataAfektif = NilaiAfektif::where('kelas_id', $kelas)
                ->where('guru_id', $guru->id)
                ->where('tahunajaran_id', $semester)
                ->get()
                ->groupBy('siswa_id');

            $dataPsikomotorik = NilaiPsikomotorik::where('kelas_id', $kelas)
                ->where('guru_id', $guru->id)
                ->where('tahunajaran_id', $semester)
                ->get()
                ->groupBy('siswa_id');

            $data = $siswaList->map(function ($siswa) use ($dataAfektif, $dataPsikomotorik) {
                $afektif = $dataAfektif[$siswa->id] ?? collect();
                $psikomotorik = $dataPsikomotorik[$siswa->id] ?? collect();

                return (object) [
                    'siswa_id' => $siswa->id,
                    'nis' => $siswa->nis,
                    'nama' => $siswa->name,
                    'kelas' => $siswa->kelas->namakelas,
                    'afektif_baik' => $afektif->sum('is_baik'),
                    'afektif_kurangbaik' => $afektif->sum('is_kurangbaik'),
                    'afektif_buruk' => $afektif->sum('is_buruk'),
                    'psikomotorik_baik' => $psikomotorik->sum('is_baik'),
                    'psikomotorik_kurangbaik' => $psikomotorik->sum('is_kurangbaik'),
                    'psikomotorik_buruk' => $psikomotorik->sum('is_buruk'),
                ];
            });
        }

        return view('guru.nilaiafektif', [
            'title' => 'Halaman Nilai Afektif dan Psikimotorik',
            'subtitle' => 'Halaman Nilai AP',
            'guru' => $user->guru,
            'tahunAjaran' => $tahunAjaran,
            'data' => $data,
            'dataKelas' => $dataKelas,
            'dataTahunAjaran' => $dataTahunAjaran,
            'siswaList' => $siswaList,
        ]);
    }

    public function nilaiafektiftambah(Request $request)
    {
        $tahunAjaran = Tahunajaran::where('status', true)->first();

        $user = Auth::user();
        $guru = $user->guru;

        $data = [];
        $kelas = $request->query('kelas');
        $nilai = $request->query('nilai');
        if ($kelas && $nilai) {
            $siswaList = Siswa::with('kelas')->where('kelas_id', $kelas)->get();

            if ($nilai == 'afektif') {
                $nilaiList = NilaiAfektif::where('kelas_id', $kelas)
                    ->where('guru_id', $guru->id)
                    ->where('tahunajaran_id', $tahunAjaran->idtahunajaran)
                    ->get()
                    ->keyBy('siswa_id');
            } elseif ($nilai == 'psikomotorik') {
                $nilaiList = NilaiPsikomotorik::where('kelas_id', $kelas)
                    ->where('guru_id', $guru->id)
                    ->where('tahunajaran_id', $tahunAjaran->idtahunajaran)
                    ->get()
                    ->keyBy('siswa_id');
            } else {
                return back();
            }

            $data = $siswaList->map(function ($siswa) use ($nilaiList) {
                return (object) [
                    'siswa_id' => $siswa->id,
                    'nis' => $siswa->nis,
                    'nama' => $siswa->name,
                    'kelas' => $siswa->kelas->namakelas,
                    'baik' => $nilaiList[$siswa->id]->is_baik ?? '',
                    'kurangbaik' => $nilaiList[$siswa->id]->is_kurangbaik ?? '',
                    'buruk' => $nilaiList[$siswa->id]->is_buruk ?? '',
                ];
            });
        }

        return view('guru.tambahnilaiafektif', [
            'title' => 'Halaman Nilai Afektif dan Psikimotorik',
            'subtitle' => 'Halaman Nilai AP',
            'tahunAjaran' => $tahunAjaran,
            'data' => $data,
            'kelas' => Kelas::get(),
        ]);
    }

    public function nilaiafektifsimpan(Request $request)
    {
        $data = $request->validate([
            'kelas_id' => ['required', 'numeric'],
            'type' => ['required', 'string', 'in:afektif,psikomotorik'],
            'siswa' => ['required', 'array'],
            'siswa.*.id' => ['required', 'numeric'],
            'siswa.*.status' => ['required', 'string'],
        ]);

        $user = Auth::user();
        $user->load('guru');

        $guru = $user->guru;

        $tahunAjaran = Tahunajaran::where('status', true)->first();

        $totalNilai = NilaiAfektif::where([
            'guru_id' => $guru->id,
            'siswa_id' => $data['siswa'][0]['id'],
            'kelas_id' => $data['kelas_id'],
            'tahunajaran_id' => $tahunAjaran->idtahunajaran,
        ])->count();

        if ($totalNilai == 100) {
            return redirect('guru/nilaiafektif')->with('error', 'Data sudah mencapai batas 100 kali');
        }

        foreach ($data['siswa'] as $siswa) {
            if ($data['type'] == 'afektif') {
                NilaiAfektif::create([
                    'guru_id' => $guru->id,
                    'siswa_id' => $siswa['id'],
                    'kelas_id' => $data['kelas_id'],
                    'tahunajaran_id' => $tahunAjaran->idtahunajaran,
                    'is_baik' => $siswa['status'] == 'baik',
                    'is_kurangbaik' => $siswa['status'] == 'kurangbaik',
                    'is_buruk' => $siswa['status'] == 'buruk',
                ]);
            } else {
                NilaiPsikomotorik::create([
                    'guru_id' => $guru->id,
                    'siswa_id' => $siswa['id'],
                    'kelas_id' => $data['kelas_id'],
                    'tahunajaran_id' => $tahunAjaran->idtahunajaran,
                    'is_baik' => $siswa['status'] == 'baik',
                    'is_kurangbaik' => $siswa['status'] == 'kurangbaik',
                    'is_buruk' => $siswa['status'] == 'buruk',
                ]);
            }
        }

        return redirect('guru/nilaiafektif')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function nilaiafektifklasifikasi(Request $request)
    {
        $user = Auth::user();
        $user->load('guru');

        $guru = $user->guru;

        $tahunAjaran = Tahunajaran::where('status', true)->first();

        $dataTahunAjaran = Tahunajaran::where('tahun', $tahunAjaran->tahun)->get()->keyBy('idtahunajaran');

        $siswaList = [];
        $data = [];

        $dataKelas = Kelas::get();

        $kelas = $request->query('kelas');
        $semester = $request->query('semester', $tahunAjaran->idtahunajaran);
        if ($kelas && $semester) {
            $siswaList = Siswa::with('kelas')
                ->where('kelas_id', $kelas)
                ->get()
                ->keyBy('id');

            $dataAfektif = NilaiAfektif::where('kelas_id', $kelas)
                ->where('guru_id', $guru->id)
                ->where('tahunajaran_id', $semester)
                ->get()
                ->groupBy('siswa_id');

            $dataPsikomotorik = NilaiPsikomotorik::where('kelas_id', $kelas)
                ->where('guru_id', $guru->id)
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

        return view('guru.klasifikasinilaiafektif', [
            'title' => 'Naive Bayes Klasifikasi',
            'subtitle' => 'Naive Bayes Klasifikasi',
            'guru' => $user->guru,
            'tahunAjaran' => $tahunAjaran,
            'data' => $data,
            'dataKelas' => $dataKelas,
            'dataTahunAjaran' => $dataTahunAjaran,
            'titleExport' => sprintf('Klasifikasi Siswa. Tahun %s (%s)', $tahunAjaran->tahun, $dataTahunAjaran[$semester]->semester),
        ]);
    }

    protected function getPenilaian($data, $id)
    {
        $value = $data[$id] ?? collect();
        if (count($value) < 1) {
            return '';
        }

        $nilai = [
            'Baik' => $value->sum('is_baik'),
            'Kurang Baik' => $value->sum('is_kurangbaik'),
            'Buruk' => $value->sum('is_buruk'),
        ];

        return array_search(max($nilai), $nilai);
    }

    public function absensisiswa(Request $request)
    {
        $user = Auth::user();
        $user->load('guru');

        $guru = $user->guru;

        $tahunAjaran = Tahunajaran::where('status', true)->first();

        $dataTahunAjaran = Tahunajaran::where('tahun', $tahunAjaran->tahun)->get()->keyBy('idtahunajaran');

        $siswaList = [];
        $data = [];

        $dataKelas = Kelas::get();

        $kelas = $request->query('kelas');
        $semester = $request->query('semester', $tahunAjaran->idtahunajaran);
        if ($kelas && $semester) {
            $siswaList = Siswa::with('kelas')
                ->where('kelas_id', $kelas)
                ->get()
                ->keyBy('id');

            $data = Absensi::where('kelas_id', $kelas)
                ->where('guru_id', $guru->id)
                ->where('tahunajaran_id', $semester)
                ->get()
                ->groupBy('siswa_id');
        }

        return view('guru.absensisiswa', [
            'title' => 'Halaman Absensi Siswa',
            'subtitle' => 'Halaman Absensi',
            'guru' => $user->guru,
            'tahunAjaran' => $tahunAjaran,
            'siswaList' => $siswaList,
            'data' => $data,
            'dataKelas' => $dataKelas,
            'dataTahunAjaran' => $dataTahunAjaran,
        ]);
    }

    public function tambahabsensi(Request $request)
    {
        $tahunAjaran = Tahunajaran::where('status', true)->first();
        $data = [];

        $user = Auth::user();
        $guru = $user->guru;

        $kelas = $request->query('kelas');
        $tanggal = $request->query('tanggal');
        if ($kelas && $tanggal) {
            $siswaList = Siswa::with('kelas')->where('kelas_id', $kelas)->get();

            $absenList = Absensi::where('kelas_id', $kelas)
                ->where('guru_id', $guru->id)
                ->where('tanggal', $tanggal)
                ->where('tahunajaran_id', $tahunAjaran->idtahunajaran)
                ->get()
                ->keyBy('siswa_id');

            $data = $siswaList->map(function ($siswa) use ($absenList, $guru) {
                $value = $absenList[$siswa->id] ?? null;

                return (object) [
                    'siswa_id' => $siswa->id,
                    'nis' => $siswa->nis,
                    'nama' => $siswa->name,
                    'kelas' => $siswa->kelas->namakelas,
                    'matapelajaran' => $guru->matapelajaran,
                    'is_hadir' => $value->is_hadir ?? 0,
                    'is_alpa' => $value->is_alpa ?? 0,
                    'is_izin' => $value->is_izin ?? 0,
                    'is_sakit' => $value->is_sakit ?? 0,
                    'is_pulang' => $value->is_pulang ?? 0,
                ];
            });
        }

        return view('guru.tambahabsensi', [
            'title' => 'Halaman Tambah Absensi',
            'subtitle' => 'Halaman Tambah',
            'tahunAjaran' => $tahunAjaran,
            'kelas' => Kelas::get(),
            'data' => $data,
        ]);
    }

    public function tambahabsensisimpan(Request $request)
    {
        $data = $request->validate([
            'kelas_id' => ['required', 'numeric'],
            'tanggal' => ['required', 'date'],
            'siswa' => ['required', 'array'],
            'siswa.*.id' => ['required', 'numeric'],
            'siswa.*.status' => ['required', 'string'],
        ]);

        $user = Auth::user();
        $user->load('guru');

        $guru = $user->guru;

        $tahunAjaran = Tahunajaran::where('status', true)->first();

        foreach ($data['siswa'] as $siswa) {
            Absensi::updateOrCreate(
                [
                    'guru_id' => $guru->id,
                    'siswa_id' => $siswa['id'],
                    'kelas_id' => $data['kelas_id'],
                    'tanggal' => $data['tanggal'],
                    'tahunajaran_id' => $tahunAjaran->idtahunajaran,
                ],
                [
                    'is_hadir' => $siswa['status'] == 'hadir',
                    'is_alpa' => $siswa['status'] == 'alpa',
                    'is_izin' => $siswa['status'] == 'izin',
                    'is_sakit' => $siswa['status'] == 'sakit',
                    'is_pulang' => $siswa['status'] == 'pulang',
                ]
            );
        }

        return redirect('guru/absensisiswa')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function editabsensi(Request $request)
    {
        $user = Auth::user();
        $user->load('guru');

        $guru = $user->guru;

        $semester = $request->query('semester');
        $siswa = $request->query('siswa');
        $tanggal = $request->query('tanggal');
        if (!$siswa || !$semester) {
            return redirect('guru/inputnilai');
        }

        $dataSiswa = Siswa::with('kelas')->where('id', $siswa)->first();

        $dataChecked = '';
        if ($tanggal) {
            $dataChecked = Absensi::where('kelas_id', $dataSiswa->kelas_id)
                ->where('siswa_id', $dataSiswa->id)
                ->where('guru_id', $guru->id)
                ->whereDate('tanggal', $tanggal)
                ->where('tahunajaran_id', $semester)
                ->first();

            if (!$dataChecked) {
                return back();
            }
        }

        return view('guru.editabsensi', [
            'title' => 'Halaman Edit Absensi',
            'subtitle' => 'Halaman Edit',
            'dataSiswa' => $dataSiswa,
            'dataSiswa' => $dataSiswa,
            'dataChecked' => $dataChecked,
            'guru' => $guru,
        ]);
    }

    public function editabsensiupdate(Request $request)
    {
        $data = $request->validate([
            'id' => ['nullable', 'numeric'],
            'status' => ['required', 'string'],
        ]);

        $dataAbsen = Absensi::find($data['id']);
        $dataAbsen->is_hadir = $data['status'] == 'hadir';
        $dataAbsen->is_alpa = $data['status'] == 'alpa';
        $dataAbsen->is_izin = $data['status'] == 'izin';
        $dataAbsen->is_sakit = $data['status'] == 'sakit';
        $dataAbsen->is_pulang = $data['status'] == 'pulang';
        $dataAbsen->save();

        return redirect('guru/absensisiswa')->with('success', 'Data Berhasil Diupdate');
    }

    public function rekapabsensi(Request $request)
    {
        $tahunAjaran = Tahunajaran::where('status', true)->first();
        $dataTahunAjaran = Tahunajaran::where('tahun', $tahunAjaran->tahun)->get()->keyBy('idtahunajaran');

        $data = [];

        $user = Auth::user();
        $user->load('guru');

        $guru = $user->guru;

        $semester = $request->query('semester', $tahunAjaran->idtahunajaran);
        $kelas = $request->query('kelas');
        $bulan = $request->query('bulan');
        if ($semester && $kelas && $bulan) {
            $siswaList = Siswa::with('kelas')->where('kelas_id', $kelas)->get();

            $tahun = explode("/", $tahunAjaran->tahun)[0];

            $absenList = Absensi::where('kelas_id', $kelas)
                ->where('guru_id', $guru->id)
                ->whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $bulan)
                ->where('tahunajaran_id', $tahunAjaran->idtahunajaran)
                ->get()
                ->groupBy('siswa_id');

            $data = $siswaList->map(function ($siswa) use ($absenList) {
                $absens = $absenList[$siswa->id] ?? collect();

                $is_hadir = $absens->sum('is_hadir');
                $is_alpa = $absens->sum('is_alpa');
                $is_izin = $absens->sum('is_izin');
                $is_sakit = $absens->sum('is_sakit');
                $is_pulang = $absens->sum('is_pulang');

                $absenPerTanggal = $absens->groupBy(function ($item) {
                    return Carbon::parse($item->tanggal)->format('d');
                });

                return (object) [
                    'siswa_id' => $siswa->id,
                    'nis' => $siswa->nis,
                    'nama' => $siswa->name,
                    'kelas' => $siswa->kelas->namakelas,
                    'tanggal' => $absenPerTanggal,
                    'is_hadir' => $is_hadir,
                    'is_alpa' => $is_alpa,
                    'is_izin' => $is_izin,
                    'is_sakit' => $is_sakit,
                    'is_pulang' => $is_pulang,
                ];
            });
        }

        $bulanList = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];

        return view('guru.rekapabsensi', [
            'title' => 'Halaman Rekap Absensi',
            'subtitle' => 'Halaman Rekap',
            'tahunAjaran' => $tahunAjaran,
            'kelas' => Kelas::get(),
            'data' => $data,
            'bulanList' => $bulanList,
            'dataTahunAjaran' => $dataTahunAjaran,
            'guru' => $guru,
        ]);
    }
}
