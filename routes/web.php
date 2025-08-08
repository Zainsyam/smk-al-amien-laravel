<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Guru\GuruController;
use App\Http\Controllers\Siswa\SiswaController;
use App\Http\Controllers\Walikelas\WalikelasController;


// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [HomeController::class, 'index']);
Route::get('profil', [HomeController::class, 'profil']);
Route::get('jurusan', [HomeController::class, 'jurusan']);
Route::get('ppdb', [HomeController::class, 'ppdb']);
Route::get('ppdb/daftar', [HomeController::class, 'ppdbdaftar']);
Route::post('ppdb/simpan', [HomeController::class, 'ppdbsimpan']);
Route::get('ppdb/{ppdb:register_id}', [HomeController::class, 'ppdbdetail']);

// auth
Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('loginproses', [AuthController::class, 'loginproses']);

Route::get('logout', [AuthController::class, 'logout']);

Route::middleware(['auth'])->controller(AdminController::class)->group(function () {
    Route::get('panel', 'dashboard')->name('panel');

    Route::prefix('admin')->middleware('role:Admin')->group(function () {
        Route::get('panel/admin', 'admin');
        Route::get('panel/admintambah', 'admintambah');
        Route::post('panel/adminsimpan', 'adminsimpan');
        Route::get('panel/adminedit/{id}', 'adminedit');
        Route::put('panel/adminupdate/{user}', 'adminupdate');
        Route::delete('panel/adminhapus/{staff}', 'adminhapus');

        // guru
        Route::get('panel/guru', 'guru');
        Route::get('panel/gurutambah', 'gurutambah');
        Route::post('panel/gurusimpan', 'gurusimpan');
        Route::get('panel/guruedit/{id}', 'guruedit');
        Route::put('panel/guruupdate/{user}', 'guruupdate');
        Route::delete('panel/guruhapus/{guru}', 'guruhapus');

        // walikelas
        Route::get('panel/walikelas', 'walikelas');
        Route::get('panel/walikelastambah', 'walikelastambah');
        Route::post('panel/walikelassimpan', 'walikelassimpan');
        Route::get('panel/walikelasedit/{id}', 'walikelasedit');
        Route::put('panel/walikelasupdate/{user}', 'walikelasupdate');
        Route::delete('panel/walikelashapus/{walikelas}', 'walikelashapus');

        // siswa
        Route::get('panel/siswa', 'siswa');
        Route::get('panel/siswatambah', 'siswatambah');
        Route::post('panel/siswasimpan', 'siswasimpan');
        Route::get('panel/siswaedit/{id}', 'siswaedit');
        Route::put('panel/siswaupdate/{user}', 'siswaupdate');
        Route::delete('panel/siswahapus/{siswa}', 'siswahapus');

        // datastaff
        Route::get('panel/datastaff', 'datastaff');
        Route::get('panel/datastafftambah', 'datastafftambah');
        Route::post('panel/datastaffsimpan', 'datastaffsimpan');
        Route::get('panel/datastaffedit/{id}', 'datastaffedit');
        Route::put('panel/datastaffupdate/{staff}', 'datastaffupdate');
        Route::delete('panel/datastaffhapus/{staff}', 'datastaffhapus');

        // dataguru
        Route::get('panel/dataguru', 'dataguru');
        Route::get('panel/datagurutambah', 'datagurutambah');
        Route::post('panel/datagurusimpan', 'datagurusimpan');
        Route::get('panel/dataguruedit/{id}', 'dataguruedit');
        Route::put('panel/dataguruupdate/{guru}', 'dataguruupdate');
        Route::delete('panel/dataguruhapus/{guru}', 'dataguruhapus');

        // datawalikelas
        Route::get('panel/datawalikelas', 'datawalikelas');
        Route::get('panel/datawalikelastambah', 'datawalikelastambah');
        Route::post('panel/datawalikelassimpan', 'datawalikelassimpan');
        Route::get('panel/datawalikelasedit/{id}', 'datawalikelasedit');
        Route::put('panel/datawalikelasupdate/{walikelas}', 'datawalikelasupdate');
        Route::delete('panel/datawalikelashapus/{walikelas}', 'datawalikelashapus');

        // datasiswa
        Route::get('panel/datasiswa', 'datasiswa');
        Route::get('panel/datasiswatambah', 'datasiswatambah');
        Route::post('panel/datasiswasimpan', 'datasiswasimpan');
        Route::get('panel/datasiswaedit/{id}', 'datasiswaedit');
        Route::put('panel/datasiswaupdate/{siswa}', 'datasiswaupdate');
        Route::delete('panel/datasiswahapus/{siswa}', 'datasiswahapus');

        // tahunajaran
        Route::get('panel/tahunajaran', 'tahunajaran');
        Route::get('panel/tahunajarantambah', 'tahunajarantambah');
        Route::post('panel/tahunajaransimpan', 'tahunajaransimpan');
        Route::get('panel/tahunajaranedit', 'tahunajaranedit');
        Route::post('panel/tahunajaranupdate', 'tahunajaranupdate');
        Route::delete('panel/tahunajaranhapus', 'tahunajaranhapus');
        Route::put('panel/tahunajaranupdatesiswa', 'tahunajaranupdatesiswa');

        // matapelajaran
        Route::get('panel/matapelajaran', 'matapelajaran');
        Route::get('panel/matapelajaran/{kelas}', 'matapelajaranbykelas');
        Route::get('panel/matapelajarantambah', 'matapelajarantambah');
        Route::post('panel/matapelajaransimpan', 'matapelajaransimpan');
        Route::get('panel/matapelajaranedit/{id}', 'matapelajaranedit');
        Route::put('panel/matapelajaranupdate/{matapelajaran}', 'matapelajaranupdate');
        Route::delete('panel/matapelajaranhapus/{matapelajaran}', 'matapelajaranhapus');

        // jadwalpelajaran
        Route::get('panel/jadwalpelajaran', 'jadwalpelajaran');
        Route::get('panel/jadwalpelajarantambah', 'jadwalpelajarantambah');
        Route::post('panel/jadwalpelajaransimpan', 'jadwalpelajaransimpan');
        Route::delete('panel/jadwalpelajaranhapus/{jadwalpelajaran}', 'jadwalpelajaranhapus');
        Route::delete('panel/jadwalpelajaranhapus', 'jadwalpelajaranhapussemua');

        // datakelas
        Route::get('panel/datakelas', 'datakelas');
        Route::get('panel/datakelastambah', 'datakelastambah');
        Route::post('panel/datakelassimpan', 'datakelassimpan');
        Route::get('panel/datakelasedit/{id}', 'datakelasedit');
        Route::put('panel/datakelasupdate/{id}', 'datakelasupdate');
        Route::delete('panel/datakelashapus/{id}', 'datakelashapus');

        // datappdb
        Route::get('panel/datappdb', 'datappdb');
        Route::get('panel/datappdbtambah', 'datappdbtambah');
        Route::post('panel/datappdbsimpan', 'datappdbsimpan');
        Route::get('panel/datappdbedit/{id}', 'datappdbedit');
        Route::put('panel/datappdbupdate/{ppdb}', 'datappdbupdate');
        Route::delete('panel/datappdbhapus', 'datappdbhapus');
        Route::delete('panel/datappdbhapus/{id}', 'datappdbhapus');
        Route::get('panel/datappdbverifikasi/{ppdb}', 'datappdbverifikasi');

        // beranda
        Route::get('panel/beranda', 'beranda');
        Route::get('panel/berandatambah', 'berandatambah');
        Route::post('panel/berandasimpan', 'berandasimpan');
        Route::get('panel/berandaedit/{id}', 'berandaedit');
        Route::put('panel/berandaupdate/{id}', 'berandaupdate');
        Route::delete('panel/berandahapus/{id}', 'berandahapus');

        // berita
        Route::get('panel/berita', 'berita');
        Route::post('panel/beritasimpan', 'beritasimpan');
        Route::get('panel/beritaedit/{berita}', 'beritaedit');
        Route::put('panel/beritaupdate/{berita}', 'beritaupdate');
        Route::delete('panel/beritahapus/{berita}', 'beritahapus');

        // fasilitas
        Route::get('panel/fasilitas', 'fasilitas');
        Route::post('panel/fasilitassimpan', 'fasilitassimpan');
        Route::delete('panel/fasilitashapus/{fasilitas}', 'fasilitashapus');

        // tentang
        Route::get('panel/tentang', 'tentang');
        Route::post('panel/tentangsimpan', 'tentangsimpan');

        // profil
        Route::get('panel/profil', 'profil');
        Route::get('panel/profilupdate', 'profiledit');
        Route::post('panel/profilupdate', 'profilupdate');

        // visi
        Route::get('panel/visi', 'visi');
        Route::post('panel/visisimpan', 'visisimpan');

        // motto
        Route::get('panel/motto', 'motto');
        Route::post('panel/mottosimpan', 'mottosimpan');

        // staff-sekolah
        Route::get('panel/staffsekolah', 'staffsekolah');
        Route::post('panel/staffsekolahsimpan', 'staffsekolahsimpan');
        Route::get('panel/staffsekolahedit/{staffsekolah}', 'staffsekolahedit');
        Route::put('panel/staffsekolahupdate/{staffsekolah}', 'staffsekolahupdate');
        Route::delete('panel/staffsekolahhapus/{staffsekolah}', 'staffsekolahhapus');

        // jurusan
        Route::get('panel/jurusan', 'jurusan');
        Route::get('panel/jurusanedit/{jurusan}', 'jurusanedit');
        Route::put('panel/jurusanupdate/{jurusan}', 'jurusanupdate');
        Route::delete('panel/jurusanhapus/{jurusan}', 'jurusanhapus');

        // ppdb
        Route::get('panel/ppdb', 'ppdb');
        Route::post('panel/ppdbstatus', 'ppdbstatus');
        Route::get('panel/ppdbedit', 'ppdbedit');
        Route::put('panel/ppdbupdate', 'ppdbupdate');

        // Ekstrakurikuler
        Route::get('panel/ekstrakurikuler', 'ekstrakurikuler');
        Route::get('panel/ekstrakurikulertambah', 'ekstrakurikulertambah');
        Route::post('panel/ekstrakurikulersimpan', 'ekstrakurikulersimpan');
        Route::get('panel/ekstrakurikuleredit/{id}', 'ekstrakurikuleredit');
        Route::put('panel/ekstrakurikulerupdate/{id}', 'ekstrakurikulerupdate');
        Route::delete('panel/ekstrakurikulerhapus/{id}', 'ekstrakurikulerhapus');

        // Galery
        Route::get('panel/galery', 'galery');
        Route::get('panel/galerytambah', 'galerytambah');
        Route::post('panel/galerysimpan', 'galerysimpan');
        Route::get('panel/galeryedit/{id}', 'galeryedit');
        Route::put('panel/galeryupdate/{id}', 'galeryupdate');
        Route::delete('panel/galeryhapus/{id}', 'galeryhapus');
    });

    Route::prefix('guru')->middleware('role:Guru')->group(function () {
        Route::get('/', [GuruController::class, 'index'])->name('dashboardGuru');

        Route::get('/jadwalmengajar', [GuruController::class, 'jadwalmengajar'])->name('jadwalmangajar');
        Route::get('/inputnilai', [GuruController::class, 'inputnilai'])->name('inputnilai');
        Route::get('/inputnilai/tambah', [GuruController::class, 'tambahnilai'])->name('tambahnilai');
        Route::get('/inputnilai/edit', [GuruController::class, 'editnilai'])->name('editnilai');
        Route::post('inputnilai/simpan', [GuruController::class, 'tambahnilaisimpan'])->name('tambahnilaisimpan');
        Route::post('inputnilai/update', [GuruController::class, 'tambahnilaiupdate'])->name('tambahnilaiupdate');
        Route::get('/nilaiafektif', [GuruController::class, 'nilaiafektif'])->name('nilaiafektif');
        Route::get('/nilaiafektif/tambah', [GuruController::class, 'nilaiafektiftambah'])->name('tambahnilaiafektif');
        Route::post('/nilaiafektif/simpan', [GuruController::class, 'nilaiafektifsimpan'])->name('nilaiafektifsimpan');
        Route::get('/nilaiafektif/klasifikasi', [GuruController::class, 'nilaiafektifklasifikasi'])->name('klasifikasinilaiafektif');
        Route::get('/absensisiswa', [GuruController::class, 'absensisiswa'])->name('absensisiswa');
        Route::get('/absensisiswa/tambah', [GuruController::class, 'tambahabsensi'])->name('tambahabsensi');
        Route::post('/absensisiswa/simpan', [GuruController::class, 'tambahabsensisimpan'])->name('tambahabsensisimpan');
        Route::get('/absensisiswa/edit', [GuruController::class, 'editabsensi'])->name('editabsensi');
        Route::post('/absensisiswa/update', [GuruController::class, 'editabsensiupdate'])->name('editabsensiupdate');
        Route::get('/absensisiswa/rekap', [GuruController::class, 'rekapabsensi'])->name('tambahabsensi');
    });

    Route::prefix('siswa')->middleware('role:Siswa')->group(function () {
        Route::get('/', [SiswaController::class, 'index'])->name('dashboardSiswa');
        Route::get('/datapribadi', [SiswaController::class, 'datapribadi'])->name('datapribadi');
        Route::get('/rekapabsensi', [SiswaController::class, 'rekapabsensi'])->name('rekapabsensi');
        Route::get('/jadwal', [SiswaController::class, 'jadwal'])->name('jadwal');
    });

    Route::prefix('walikelas')->middleware('role:Wali Kelas')->group(function () {
        Route::get('/', [WalikelasController::class, 'index'])->name('dashboardWalikelas');
        Route::get('/rekapabsensi', [WalikelasController::class, 'rekapabsensi'])->name('rekapwalikelas');
        Route::get('/nilaisiswa', [WalikelasController::class, 'nilaisiswa'])->name('nilaisiswa');
        Route::get('/nilaisiswa/{siswa}', [WalikelasController::class, 'nilaisiswadetail'])->name('nilaisiswadetail');
        Route::get('/afektifpsikomotorik', [WalikelasController::class, 'afektifpsikomotorik'])->name('afektifpsikomotorik');
        Route::get('/afektifpsikomotorik/klasifikasi', [WalikelasController::class, 'klasifikasi'])->name('klasifikasi');
    });
});
