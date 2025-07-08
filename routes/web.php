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
        Route::put('panel/adminupdate/{id}', 'adminupdate');
        Route::delete('panel/adminhapus/{id}', 'adminhapus');

        // guru
        Route::get('panel/guru', 'guru');
        Route::get('panel/gurutambah', 'gurutambah');
        Route::post('panel/gurusimpan', 'gurusimpan');
        Route::get('panel/guruedit/{id}', 'guruedit');
        Route::put('panel/guruupdate/{id}', 'guruupdate');
        Route::delete('panel/guruhapus/{id}', 'guruhapus');

        // walikelas
        Route::get('panel/walikelas', 'walikelas');
        Route::get('panel/walikelastambah', 'walikelastambah');
        Route::post('panel/walikelassimpan', 'walikelassimpan');
        Route::get('panel/walikelasedit/{id}', 'walikelasedit');
        Route::put('panel/walikelasupdate/{id}', 'walikelasupdate');
        Route::delete('panel/walikelashapus/{id}', 'walikelashapus');

        // siswa
        Route::get('panel/siswa', 'siswa');
        Route::get('panel/siswatambah', 'siswatambah');
        Route::post('panel/siswasimpan', 'siswasimpan');
        Route::get('panel/siswaedit/{id}', 'siswaedit');
        Route::put('panel/siswaupdate/{id}', 'siswaupdate');
        Route::delete('panel/siswahapus/{id}', 'siswahapus');

        // datastaff
        Route::get('panel/datastaff', 'datastaff');
        Route::get('panel/datastafftambah', 'datastafftambah');
        Route::post('panel/datastaffsimpan', 'datastaffsimpan');
        Route::get('panel/datastaffedit/{id}', 'datastaffedit');
        Route::put('panel/datastaffupdate/{id}', 'datastaffupdate');
        Route::delete('panel/datastaffhapus/{id}', 'datastaffhapus');

        // dataguru
        Route::get('panel/dataguru', 'dataguru');
        Route::get('panel/datagurutambah', 'datagurutambah');
        Route::post('panel/datagurusimpan', 'datagurusimpan');
        Route::get('panel/dataguruedit/{id}', 'dataguruedit');
        Route::put('panel/dataguruupdate/{id}', 'dataguruupdate');
        Route::delete('panel/dataguruhapus/{id}', 'dataguruhapus');

        // datawalikelas
        Route::get('panel/datawalikelas', 'datawalikelas');
        Route::get('panel/datawalikelastambah', 'datawalikelastambah');
        Route::post('panel/datawalikelassimpan', 'datawalikelassimpan');
        Route::get('panel/datawalikelasedit/{id}', 'datawalikelasedit');
        Route::put('panel/datawalikelasupdate/{id}', 'datawalikelasupdate');
        Route::delete('panel/datawalikelashapus/{id}', 'datawalikelashapus');

        // datasiswa
        Route::get('panel/datasiswa', 'datasiswa');
        Route::get('panel/datasiswatambah', 'datasiswatambah');
        Route::post('panel/datasiswasimpan', 'datasiswasimpan');
        Route::get('panel/datasiswaedit/{id}', 'datasiswaedit');
        Route::put('panel/datasiswaupdate/{id}', 'datasiswaupdate');
        Route::delete('panel/datasiswahapus/{id}', 'datasiswahapus');

        // tahunajaran
        Route::get('panel/tahunajaran', 'tahunajaran');
        Route::get('panel/tahunajarantambah', 'tahunajarantambah');
        Route::post('panel/tahunajaransimpan', 'tahunajaransimpan');
        Route::get('panel/tahunajaranedit/{id}', 'tahunajaranedit');
        Route::put('panel/tahunajaranupdate/{id}', 'tahunajaranupdate');
        Route::delete('panel/tahunajaranhapus/{id}', 'tahunajaranhapus');

        // matapelajaran
        Route::get('panel/matapelajaran', 'matapelajaran');
        Route::get('panel/matapelajarantambah', 'matapelajarantambah');
        Route::post('panel/matapelajaransimpan', 'matapelajaransimpan');
        Route::get('panel/matapelajaranedit/{id}', 'matapelajaranedit');
        Route::put('panel/matapelajaranupdate/{id}', 'matapelajaranupdate');
        Route::delete('panel/matapelajaranhapus/{id}', 'matapelajaranhapus');

        // jadwalpelajaran
        Route::get('panel/jadwalpelajaran', 'jadwalpelajaran');
        Route::get('panel/jadwalpelajarantambah', 'jadwalpelajarantambah');
        Route::post('panel/jadwalpelajaransimpan', 'jadwalpelajaransimpan');
        Route::get('panel/jadwalpelajaranedit/{id}', 'jadwalpelajaranedit');
        Route::put('panel/jadwalpelajaranupdate/{id}', 'jadwalpelajaranupdate');
        Route::delete('panel/jadwalpelajaranhapus/{id}', 'jadwalpelajaranhapus');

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
        Route::put('panel/datappdbupdate/{id}', 'datappdbupdate');
        Route::delete('panel/datappdbhapus/{id}', 'datappdbhapus');

        // beranda
        Route::get('panel/beranda', 'beranda');
        Route::get('panel/berandatambah', 'berandatambah');
        Route::post('panel/berandasimpan', 'berandasimpan');
        Route::get('panel/berandaedit/{id}', 'berandaedit');
        Route::put('panel/berandaupdate/{id}', 'berandaupdate');
        Route::delete('panel/berandahapus/{id}', 'berandahapus');

        // profil
        Route::get('panel/profil', 'profil');
        Route::get('panel/profilupdate', 'profiledit');
        Route::post('panel/profilupdate', 'profilupdate');

        // jurusan
        Route::get('panel/jurusan', 'jurusan');
        Route::get('panel/jurusantambah', 'jurusantambah');
        Route::post('panel/jurusansimpan', 'jurusansimpan');
        Route::get('panel/jurusanedit/{id}', 'jurusanedit');
        Route::put('panel/jurusanupdate/{id}', 'jurusanupdate');
        Route::delete('panel/jurusanhapus/{id}', 'jurusanhapus');

        // ppdb
        Route::get('panel/ppdb', 'ppdb');
        Route::get('panel/ppdbtambah', 'ppdbtambah');
        Route::post('panel/ppdbsimpan', 'ppdbsimpan');
        Route::get('panel/ppdbedit/{id}', 'ppdbedit');
        Route::put('panel/ppdbupdate/{id}', 'ppdbupdate');
        Route::delete('panel/ppdbhapus/{id}', 'ppdbhapus');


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
        Route::get('/tambahnilai', [GuruController::class, 'tambahnilai'])->name('tambahnilai');
        Route::get('/nilaiafektif', [GuruController::class, 'nilaiafektif'])->name('nilaiafektif');
        Route::get('/absensisiswa', [GuruController::class, 'absensisiswa'])->name('absensisiswa');
        Route::get('/tambahabsensi', [GuruController::class, 'tambahabsensi'])->name('tambahabsensi');
    });

    Route::prefix('siswa')->middleware('role:Siswa')->group(function () {
        Route::get('/', [SiswaController::class, 'index'])->name('dashboardSiswa');
        Route::get('/datapribadi', [SiswaController::class, 'datapribadi'])->name('datapribadi');
        Route::get('/rekapabsensi', [SiswaController::class, 'rekapabsensi'])->name('rekapabsensi');
        Route::get('/jadwal', [SiswaController::class, 'jadwal'])->name('jadwal');
    });


    Route::prefix('walikelas')->middleware('role:Wali Kelas')->group(function () {
        Route::get('/', [WalikelasController::class, 'index'])->name('dashboardWalikelas');
        Route::get('/rekapwalikelas', [WalikelasController::class, 'rekapwalikelas'])->name('rekapwalikelas');
        Route::get('/nilaisiswa', [WalikelasController::class, 'nilaisiswa'])->name('nilaisiswa');
        Route::get('/afektifpsikomotorik', [WalikelasController::class, 'afektifpsikomotorik'])->name('afektifpsikomotorik');
    });
});
