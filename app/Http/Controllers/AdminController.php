<?php

namespace App\Http\Controllers;

use App\Models\Jadwalpelajaran;
use App\Models\Matapelajaran;
use App\Models\Tahunajaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\Return_;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function admin()
    {
        $data['admin'] = DB::table('users')
            ->where('role', 'Admin')
            ->where('id', '!=', Auth::user()->id)
            ->get();
        return view('admin.admin', $data);
    }

    public function admintambah()
    {
        return view('admin.admintambah');
    }

    public function adminsimpan(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users,email',
            'username' => 'required|unique:users,username',
            'password' => 'required',
            'nig' => 'required|unique:users,nig',
            'status' => 'required',
        ]);

        DB::table('users')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'nig' => $request->nig,
            'role' => 'Admin',
            'status' => $request->status
        ]);

        return redirect('admin/panel/admin')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function adminedit($id)
    {
        $admin = DB::table('users')->where('id', $id)->first();

        if (!$admin) {
            return redirect('admin/panel/admin')->with('error', 'Data tidak ditemukan.');
        }

        return view('admin.adminedit', compact('admin'));
    }

    public function adminupdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'username' => 'required|unique:users,username,' . $id,
            'nig' => 'required|unique:users,nig,' . $id,
            'status' => 'required',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'nig' => $request->nig,
            'status' => $request->status,
        ];

        // Hanya update password jika diisi
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        DB::table('users')->where('id', $id)->update($data);

        return redirect('admin/panel/admin')->with('success', 'Data berhasil diupdate');
    }

    public function adminhapus($id)
    {
        DB::table('users')->where('id', $id)->delete();
        return redirect('admin/panel/admin')->with('success', 'Data berhasil dihapus');
    }

    // guru
    public function guru()
    {
        $data['guru'] = DB::table('users')
            ->where('role', 'Guru')
            ->where('id', '!=', Auth::user()->id)
            ->get();
        return view('admin.guru', $data);
    }

    public function gurutambah()
    {
        return view('admin.gurutambah');
    }

    public function guruimpan(Request $request)
    {

        $request->validate([
            'name'     => 'required',
            'email'    => 'required|unique:users,email',
            'username' => 'required|unique:users,username',
            'password' => 'required',
            'nig'      => 'required|unique:users,nig',
            'mapel'    => 'required',
        ]);

        DB::table('users')->insert([
            'name'     => $request->name,
            'email'    => $request->email,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'nig'      => $request->nig,
            'matapelajaran'    => $request->mapel,
            'role'     => 'Guru'
        ]);

        return redirect('admin/panel/guru')->with('success', 'Data Guru Berhasil Ditambahkan');
    }

    public function guruedit($id)
    {
        $guru = DB::table('users')->where('id', $id)->where('role', 'Guru')->first();

        if (!$guru) {
            return redirect('admin/panel/guru')->with('error', 'Data guru tidak ditemukan');
        }

        return view('admin.guruedit', compact('guru'));
    }

    public function guruupdate(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email,' . $id,
            'username' => 'required|unique:users,username,' . $id,
            'nig'      => 'required|unique:users,nig,' . $id,
            'mapel'    => 'required',
        ]);

        $data = [
            'name'           => $request->name,
            'email'          => $request->email,
            'username'       => $request->username,
            'nig'            => $request->nig,
            'matapelajaran'  => $request->mapel,
        ];

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        DB::table('users')->where('id', $id)->update($data);

        return redirect('admin/panel/guru')->with('success', 'Data Guru berhasil diperbarui');
    }

    public function guruhapus($id)
    {
        DB::table('users')->where('id', $id)->delete();
        return redirect('admin/panel/guru')->with('success', 'Data Guru berhasil dihapus');
    }

    // walikelas
    public function walikelas()
    {
        $data['walikelas'] = DB::table('users')
            ->where('role', 'Wali Kelas')
            ->where('id', '!=', Auth::user()->id)
            ->get();
        return view('admin.walikelas', $data);
    }

    public function walikelastambah()
    {
        return view('admin.walikelastambah');
    }

    public function walikelassimpan(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email',
            'username' => 'required|unique:users,username',
            'password' => 'required',
            'nig'      => 'required|unique:users,nig',
        ]);

        DB::table('users')->insert([
            'name'     => $request->name,
            'email'    => $request->email,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'nig'      => $request->nig,
            'role'     => 'Wali Kelas'
        ]);

        return redirect('admin/panel/walikelas')->with('success', 'Data Wali Kelas Berhasil Ditambahkan');
    }

    public function walikelasedit($id)
    {
        $walikelas = DB::table('users')->where('id', $id)->first();
        return view('admin.walikelasedit', compact('walikelas'));
    }

    public function walikelasupdate(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email,' . $id,
            'username' => 'required|unique:users,username,' . $id,
            'nig'      => 'required|unique:users,nig,' . $id,
        ]);

        $data = [
            'name'     => $request->name,
            'email'    => $request->email,
            'username' => $request->username,
            'nig'      => $request->nig,
        ];

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        DB::table('users')->where('id', $id)->update($data);

        return redirect('admin/panel/walikelas')->with('success', 'Data Wali Kelas berhasil diperbarui');
    }

    public function walikelashapus($id)
    {
        DB::table('users')->where('id', $id)->delete();
        return redirect('admin/panel/walikelas')->with('success', 'Data Wali Kelas berhasil dihapus');
    }

    // siswa
    public function siswa()
    {
        $data['siswa'] = DB::table('users')
            ->where('role', 'Siswa')
            ->where('id', '!=', Auth::user()->id)
            ->get();
        return view('admin.siswa', $data);
    }

    // Tambah
    public function siswatambah()
    {
        return view('admin.siswatambah');
    }

    // Simpan
    public function siswasimpan(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email',
            'username' => 'required|unique:users,username',
            'password' => 'required',
            'nis'      => 'required|unique:users,nis',
        ]);

        DB::table('users')->insert([
            'name'     => $request->name,
            'email'    => $request->email,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'nis'      => $request->nis,
            'role'     => 'Siswa'
        ]);

        return redirect('admin/panel/siswa')->with('success', 'Data Siswa Berhasil Ditambahkan');
    }

    // Edit
    public function siswaedit($id)
    {
        $siswa = DB::table('users')->where('id', $id)->first();
        return view('admin.siswaedit', compact('siswa'));
    }

    // Update
    public function siswaupdate(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email,' . $id,
            'username' => 'required|unique:users,username,' . $id,
            'nis'      => 'required|unique:users,nis,' . $id,
        ]);

        $data = [
            'name'     => $request->name,
            'email'    => $request->email,
            'username' => $request->username,
            'nis'      => $request->nis,
        ];

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        DB::table('users')->where('id', $id)->update($data);

        return redirect('admin/panel/siswa')->with('success', 'Data Siswa berhasil diperbarui');
    }

    // Hapus
    public function siswahapus($id)
    {
        DB::table('users')->where('id', $id)->delete();
        return redirect('admin/panel/siswa')->with('success', 'Data Siswa berhasil dihapus');
    }

    // datastaff
    public function datastaff()
    {
        $data = DB::table('staff')->get();
        return view('admin.datastaff', compact('data'));
    }

    public function datastafftambah()
    {
        return view('admin.datastafftambah');
    }

    public function datastaffsimpan(Request $request)
    {
        $request->validate([
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nig' => 'required|numeric|unique:staff,nig',
            'name' => 'required|string|max:100',
            'birth_place' => 'required|string|max:100',
            'birth_date' => 'required|date',
            'address' => 'required|string',
            'religion' => 'required|string|max:50',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'phone' => 'required|string|max:20',
            'status' => 'required|in:Staff TU,Bendahara,Sekretaris',
        ]);

        $photoName = null;
        if ($request->hasFile('foto')) {
            $photoName = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('uploads/foto'), $photoName);
        }

        DB::table('staff')->insert([
            'photo' => $photoName,
            'nig' => $request->nig,
            'name' => $request->name,
            'birth_place' => $request->birth_place,
            'birth_date' => $request->birth_date,
            'address' => $request->address,
            'religion' => $request->religion,
            'gender' => $request->gender,
            'phone' => $request->phone,
            'status' => $request->status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('admin/panel/datastaff')->with('success', 'Data staff berhasil disimpan.');
    }

    public function datastaffedit($id)
    {
        $staff = DB::table('staff')->where('id', $id)->first();
        return view('admin.datastaffedit', compact('staff'));
    }

    public function datastaffupdate(Request $request, $id)
    {
        $request->validate([
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nig' => 'required|numeric|unique:staff,nig,' . $id,
            'name' => 'required|string|max:100',
            'birth_place' => 'required|string|max:100',
            'birth_date' => 'required|date',
            'address' => 'required|string',
            'religion' => 'required|string|max:50',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'phone' => 'required|string|max:20',
            'status' => 'required|in:Staff TU,Bendahara,Sekretaris',
        ]);

        $staff = DB::table('staff')->where('id', $id)->first();
        $photoName = $staff->photo;

        if ($request->hasFile('foto')) {
            if ($photoName && file_exists(public_path('uploads/foto/' . $photoName))) {
                unlink(public_path('uploads/foto/' . $photoName));
            }
            $photoName = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('uploads/foto'), $photoName);
        }

        DB::table('staff')->where('id', $id)->update([
            'photo' => $photoName,
            'nig' => $request->nig,
            'name' => $request->name,
            'birth_place' => $request->birth_place,
            'birth_date' => $request->birth_date,
            'address' => $request->address,
            'religion' => $request->religion,
            'gender' => $request->gender,
            'phone' => $request->phone,
            'status' => $request->status,
            'updated_at' => now(),
        ]);

        return redirect('admin/panel/datastaff')->with('success', 'Data staff berhasil diperbarui.');
    }

    public function datastaffhapus($id)
    {
        $staff = DB::table('staff')->where('id', $id)->first();

        if ($staff->photo && file_exists(public_path('uploads/foto/' . $staff->photo))) {
            unlink(public_path('uploads/foto/' . $staff->photo));
        }

        DB::table('staff')->where('id', $id)->delete();

        return redirect('admin/panel/datastaff')->with('success', 'Data staff berhasil dihapus.');
    }

    // dataguru
    public function dataguru()
    {
        $data = DB::table('guru')->get();
        return view('admin.dataguru', ['key' => $data]);
    }

    public function datagurutambah()
    {
        return view('admin.datagurutambah');
    }
    public function gurusimpan(Request $request)
    {
        $request->validate([
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nig' => 'required|numeric|unique:guru,nig',
            'name' => 'required|string|max:100',
            'birth_place' => 'required|string|max:100',
            'birth_date' => 'required|date',
            'address' => 'required|string',
            'religion' => 'required|string|max:50',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'phone' => 'required|string|max:20',
        ]);

        $photoName = null;
        if ($request->hasFile('photo')) {
            $photoName = time() . '.' . $request->photo->extension();
            $request->photo->move(public_path('uploads/photo'), $photoName);
        }

        DB::table('guru')->insert([
            'photo' => $photoName,
            'nig' => $request->nig,
            'name' => $request->name,
            'birth_place' => $request->birth_place,
            'birth_date' => $request->birth_date,
            'address' => $request->address,
            'religion' => $request->religion,
            'gender' => $request->gender,
            'phone' => $request->phone,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('admin/panel/dataguru')->with('success', 'Data guru berhasil disimpan.');
    }
    public function dataguruedit($id)
    {
        $guru = DB::table('guru')->where('id', $id)->first();

        if (!$guru) {
            abort(404);
        }

        return view('admin.dataguruedit', compact('guru'));
    }

    public function dataguruupdate(Request $request, $id)
    {
        $guru = DB::table('guru')->where('id', $id)->first();
        if (!$guru) {
            abort(404);
        }

        $request->validate([
            'nig' => 'required|numeric|unique:guru,nig,' . $id,
            'name' => 'required|string',
            'birth_place' => 'required|string',
            'birth_date' => 'required|date',
            'address' => 'required|string',
            'religion' => 'required|string',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'phone' => 'required|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $photoName = $guru->photo;
        if ($request->hasFile('photo')) {
            if ($guru->photo && file_exists(public_path('uploads/photo/' . $guru->photo))) {
                unlink(public_path('uploads/photo/' . $guru->photo));
            }

            $photoName = time() . '.' . $request->photo->extension();
            $request->photo->move(public_path('uploads/photo'), $photoName);
        }
        DB::table('guru')->where('id', $id)->update([
            'nig' => $request->nig,
            'name' => $request->name,
            'birth_place' => $request->birth_place,
            'birth_date' => $request->birth_date,
            'address' => $request->address,
            'religion' => $request->religion,
            'gender' => $request->gender,
            'phone' => $request->phone,
            'photo' => $photoName,
            'updated_at' => now()
        ]);

        return redirect('admin/panel/dataguru')->with('success', 'Data guru berhasil diperbarui');
    }
    public function dataguruhapus($id)
    {
        $guru = DB::table('guru')->where('id', $id)->first();

        if (!$guru) {
            abort(404);
        }

        if ($guru->photo && file_exists(public_path('uploads/photo/' . $guru->photo))) {
            unlink(public_path('uploads/photo/' . $guru->photo));
        }

        DB::table('guru')->where('id', $id)->delete();

        return redirect('admin/panel/dataguru')->with('success', 'Data guru berhasil dihapus');
    }

    // datawalikelas
    public function datawalikelas()
    {
        $data = DB::table('wali_kelas')->get();

        return view('admin.datawalikelas', ['data' => $data]);
    }

    public function datawalikelastambah()
    {
        $guru = DB::table('guru')->get();
        return view('admin.datawalikelastambah', ['guru' => $guru]);
    }



    public function datawalikelassimpan(Request $request)
    {
        $request->validate([
            "name" => 'required',
            "kelas" => 'required',
            "phone" => 'required',
        ]);

        $guru = DB::table('guru')->where('id', $request->name)->first();

        $name = $guru->name;
        $nig = $guru->nig;

        DB::table('wali_kelas')->insert([
            'name' => $name,
            'nig' => $nig,
            'phone' => $request->phone,
            'kelas' => $request->kelas

        ]);
        return redirect('admin/panel/datawalikelas')->with('success', 'Data Wali Kelas Berhasil Disimpan');
    }
    public function datawalikelasedit($id)
    {
        $data = DB::table('wali_kelas')->where('id', $id)->first();
        $guru = DB::table('guru')->get();
        return view('admin.datawalikelasedit', ['data' => $data, 'guru' => $guru]);
    }
    public function datawalikelasupdate(Request $request, $id)
    {
        $request->validate([
            "name" => 'required',
            "kelas" => 'required',
            "phone" => 'required',
        ]);

        $guru = DB::table('guru')->where('id', $request->name)->first();

        $name = $guru->name;
        $nig = $guru->nig;

        DB::table('wali_kelas')->where('id', $id)->update([
            'name' => $name,
            'nig' => $nig,
            'phone' => $request->phone,
            'kelas' => $request->kelas

        ]);
        return redirect('admin/panel/datawalikelas')->with('success', 'Data Wali Kelas Berhasil Disimpan');
    }
    public function datawalikelashapus($id)
    {
        DB::table('wali_kelas')->where('id', $id)->delete();
        return redirect('admin/panel/datawalikelas')->with('success', 'Data Wali Kelas Berhasil Dihapus');
    }

    // datasiswa
    public function datasiswa()
    {
        $datasiswa = DB::table('siswa')->get();
        return view('admin.datasiswa', compact('datasiswa'));
    }

    // View form tambah siswa
    public function datasiswatambah()
    {
        return view('admin.datasiswatambah');
    }

    // Simpan data siswa
    public function datasiswasimpan(Request $request)
    {
        $photoName = null;
        if ($request->hasFile('photo')) {
            $photoName = 'siswa' . time() . '.' . $request->photo->extension();
            $request->photo->move(public_path('uploads/photo'), $photoName);
        }

        DB::table('siswa')->insert([
            'photo' => $photoName,
            'nis' => $request->nis,
            'nisn' => $request->nisn,
            'nik' => $request->nik,
            'name' => $request->name,
            'birth_place' => $request->birthPlace,
            'birth_date' => $request->birthDate,
            'address' => $request->address,
            'religion' => $request->agama,
            'gender' => $request->gender,
            'ayah' => $request->ayah,
            'pekerjaan_ayah' => $request->pekerjaan_ayah,
            'ibu' => $request->ibu,
            'pekerjaan_ibu' => $request->pekerjaan_ibu,
            'phone' => $request->phone,
            'kelas' => $request->kelas,
            'keterangan' => $request->keterangan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('admin/panel/datasiswa')->with('success', 'Data siswa berhasil disimpan.');
    }

    // Form edit siswa
    public function datasiswaedit($id)
    {
        $data = DB::table('siswa')->where('id', $id)->first();
        return view('admin.datasiswaedit', compact('data'));
    }

    // Update siswa
    public function datasiswaupdate(Request $request, $id)
    {
        $siswa = DB::table('siswa')->where('id', $id)->first();
        if (!$siswa) {
            abort(404);
        }

        $photoName = $siswa->photo;
        if ($request->hasFile('photo')) {
            if ($siswa->photo && file_exists(public_path('uploads/photo/' . $siswa->photo))) {
                unlink(public_path('uploads/photo/' . $siswa->photo));
            }

            $photoName = 'siswa' . time() . '.' . $request->photo->extension();
            $request->photo->move(public_path('uploads/photo'), $photoName);
        }

        DB::table('siswa')->where('id', $id)->update([
            'photo' => $photoName,
            'nis' => $request->nis,
            'nisn' => $request->nisn,
            'nik' => $request->nik,
            'name' => $request->name,
            'birth_place' => $request->birthPlace,
            'birth_date' => $request->birthDate,
            'address' => $request->address,
            'religion' => $request->agama,
            'gender' => $request->gender,
            'ayah' => $request->ayah,
            'pekerjaan_ayah' => $request->pekerjaan_ayah,
            'ibu' => $request->ibu,
            'pekerjaan_ibu' => $request->pekerjaan_ibu,
            'phone' => $request->phone,
            'kelas' => $request->kelas,
            'keterangan' => $request->keterangan,
            'updated_at' => now(),
        ]);

        return redirect('admin/panel/datasiswa')->with('success', 'Data siswa berhasil diperbarui.');
    }

    // Hapus siswa
    public function datasiswahapus($id)
    {
        $data = DB::table('siswa')->where('id', $id)->first();
        if (!$data) {
            abort(404);
        }
        if ($data->photo && file_exists(public_path('uploads/photo/' . $data->photo))) {
            unlink(public_path('uploads/photo/' . $data->photo));
        }
        DB::table('siswa')->where('id', $id)->delete();
        return redirect('admin/panel/datasiswa')->with('success', 'Data siswa berhasil dihapus.');
    }

    // tahunajaran
    public function tahunajaran()
    {
        $tbsm = Tahunajaran::Where('kelasjurusan', 'TBSM')->get();
        $aphp = Tahunajaran::Where('kelasjurusan', 'APHP')->get();
        return view('admin.tahunajaran', [
            'title' => 'Halaman Tahun Ajaran',
            'subtitle' => 'Tahun Ajaran',
            'key' => $tbsm,
            'row' => $aphp,
        ]);
    }

    public function tahunajaranedit($id)
    {
        return view('admin.tahunajaranedit');
    }

    // matapelajaran
    public function matapelajaran()
    {
        $matapljrn = Matapelajaran::all();
        return view('admin.matapelajaran', [
            'key' => $matapljrn,
        ]);
    }

    public function matapelajarantambah()
    {
        $guru = User::Where('role', 'Guru')->get();
        return view('admin.matapelajarantambah', [
            'key' => $guru,
        ]);
    }

    public function matapelajaransimpan(Request $request)
    {
        $request->validate([
            'nig' => 'required|exists:users,nig',
            'mapel' => 'required|string',
            'kelas' => 'required|string',
        ]);

        // Ambil data guru dari tabel users
        $guru = User::where('nig', $request->nig)->first();

        Matapelajaran::create([
            'nig' => $guru->nig,
            'namaguru' => $guru->name,
            'mapel'    => $request->mapel,
            'kelas'    => $request->kelas,
        ]);

        return redirect('admin/panel/matapelajaran')->with('success', 'Berhasil menambahkan Mata Pelajaran');
    }

    public function matapelajaranedit($id)
    {
        $matapelajaran = Matapelajaran::find($id);
        $key = User::Where('role', 'Guru')->get();
        return view('admin.matapelajaranedit', compact('matapelajaran', 'key'));
    }

    public function matapelajaranupdate(Request $request, $id)
    {
        // Ambil data guru dari tabel users
        $guru = User::where('nig', $request->nig)->first();

        Matapelajaran::where('id', $id)->update([
            'nig' => $guru->nig,
            'namaguru' => $guru->name,
            'mapel'    => $request->mapel,
            'kelas'    => $request->kelas,
        ]);

        return redirect('admin/panel/matapelajaran')->with('success', 'Berhasil menambahkan Mata Pelajaran');
    }


    public function matapelajaranhapus($id)
    {
        $matapelajaran = Matapelajaran::find($id);
        $matapelajaran->delete();
        return redirect('admin/panel/matapelajaran')->with('success', 'Berhasil menambahkan Mata Pelajaran');
    }


    // jadwalpelajaran
    public function jadwalpelajaran()
    {
        $jadwal = Jadwalpelajaran::all();
        $mapel = Matapelajaran::get();
        return view('admin.jadwalpelajaran', [
            'key' => $jadwal,
            'mapel' => $mapel
        ]);
    }

    public function jadwalpelajarantambah()
    {
        $matapelajaran = DB::table('matapelajarans')->get();
        $kelas = DB::table('kelas')->get();
        return view('admin.jadwalpelajarantambah', [
            'key' => $matapelajaran,
            'kelas' =>  $kelas
        ]);
    }

    public function jadwalpelajaransimpan(Request $request)
    {
        $kelas = DB::table('matapelajarans')->where('id', $request->matapelajaran)->first();

        $data =  $request->all();
        $data['kelasjurusan'] = $kelas->kelas;
        $data['guru'] = $kelas->namaguru;

        Jadwalpelajaran::create($data);
        return redirect('admin/panel/jadwalpelajaran')->with('success', 'Jadwal Berhasil di tambahkan!');
    }


    public function jadwalpelajaranedit($id)
    {
        $data = Jadwalpelajaran::find($id);
        $mapel = Matapelajaran::get();
        $kelas = DB::table('kelas')->get();

        return view('admin.jadwalpelajaranedit', [
            'data' => $data,
            'key' => $mapel,
            'kelas' => $kelas
        ]);
    }

    public function jadwalpelajaranupdate(Request $request, $id)
    {
        $kelas = DB::table('matapelajarans')->where('id', $request->matapelajaran)->first();
        $data = $request->all();
        $data = $request->except(['_token', '_method']);
        $data['kelasjurusan'] = $kelas->kelas;
        $data['guru'] = $kelas->namaguru;

        Jadwalpelajaran::where('id', $id)->update($data);

        return redirect('admin/panel/jadwalpelajaran')->with('success', 'Jadwal Berhasil diubah!');
    }


    // datakelas
    public function datakelas()
    {
        $kelas = DB::table('kelas')->get();
        return view('admin.datakelas', compact('kelas'));
    }

    public function datakelastambah()
    {
        $siswa = DB::table('siswa')->get();
        return view('admin.datakelastambah', compact('siswa'));
    }

    public function datakelassimpan(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kelas' => 'required',
            'keterangan' => 'required',
        ]);
        $siswa = DB::table('siswa')->where('nis', $request->nama)->first();

        DB::table('kelas')->insert([
            'nis' => $siswa->nis,
            'nama' => $siswa->name,
            'kelas' => $request->kelas,
            'keterangan' => $request->keterangan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return redirect('admin/panel/datakelas')->with('success', 'Data berhasil ditambahkan');
    }

    public function datakelasedit($id)
    {
        $data = DB::table('kelas')->where('id', $id)->first();
        $siswa = DB::table('siswa')->get();
        return view('admin.datakelasedit', compact('data', 'siswa'));
    }

    public function datakelasupdate(Request $request, $id)
    {
        $siswa = DB::table('siswa')->where('nis', $request->nama)->first();
        DB::table('kelas')->where('id', $id)->update([
            'nis' => $siswa->nis,
            'nama' => $siswa->name,
            'kelas' => $request->kelas,
            'keterangan' => $request->keterangan,
            'updated_at' => now(),
        ]);
        return redirect('admin/panel/datakelas')->with('success', 'Data berhasil diperbarui');
    }

    public function datakelashapus($id)
    {
        DB::table('kelas')->where('id', $id)->delete();
        return redirect('admin/panel/datakelas')->with('success', 'Data berhasil dihapus');
    }

    // datappdb

    public function datappdbtambah()
    {
        return view('admin.datappdbtambah');
    }
    public function datappdbsimpan(Request $request)
    {
        $request->validate([
            'foto' => 'required|image',
            'kk' => 'required|file|mimes:jpg,jpeg,png,pdf',
            'akta' => 'required|file|mimes:jpg,jpeg,png,pdf',
            'ijazah' => 'required|file|mimes:jpg,jpeg,png,pdf',
            // Validasi lainnya...
        ]);

        $fotoName = $kkName = $aktaName = $ijazahName = null;
        $timestamp = time();

        // Upload file ke public/uploads/ppdb
        if ($request->hasFile('foto')) {
            $fotoName = 'ppdb_' . $timestamp . '_foto.' . $request->foto->extension();
            $request->foto->move(public_path('uploads/ppdb'), $fotoName);
        }

        if ($request->hasFile('kk')) {
            $kkName = 'ppdb_' . $timestamp . '_kk.' . $request->kk->extension();
            $request->kk->move(public_path('uploads/ppdb'), $kkName);
        }

        if ($request->hasFile('akta')) {
            $aktaName = 'ppdb_' . $timestamp . '_akta.' . $request->akta->extension();
            $request->akta->move(public_path('uploads/ppdb'), $aktaName);
        }

        if ($request->hasFile('ijazah')) {
            $ijazahName = 'ppdb_' . $timestamp . '_ijazah.' . $request->ijazah->extension();
            $request->ijazah->move(public_path('uploads/ppdb'), $ijazahName);
        }

        DB::table('ppdb')->insert([
            'foto' => $fotoName,
            'kk' => $kkName,
            'akta' => $aktaName,
            'ijazah' => $ijazahName,
            'nama' => $request->nama,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama' => $request->agama,
            'nik' => $request->nik,
            'nisn' => $request->nisn,
            'asal_sekolah' => $request->asal_sekolah,
            'jurusan' => $request->jurusan,
            'nama_ayah' => $request->nama_ayah,
            'pekerjaan_ayah' => $request->pekerjaan_ayah,
            'nama_ibu' => $request->nama_ibu,
            'pekerjaan_ibu' => $request->pekerjaan_ibu,
            'no_hp' => $request->no_hp,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('admin/panel/datappdb')->with('success', 'Data berhasil disimpan.');
    }

    public function datappdbupdate(Request $request, $id)
    {
        $data = DB::table('ppdb')->where('id', $id)->first();

        $updateData = [
            'nama' => $request->nama,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama' => $request->agama,
            'nik' => $request->nik,
            'nisn' => $request->nisn,
            'asal_sekolah' => $request->asal_sekolah,
            'jurusan' => $request->jurusan,
            'nama_ayah' => $request->nama_ayah,
            'pekerjaan_ayah' => $request->pekerjaan_ayah,
            'nama_ibu' => $request->nama_ibu,
            'pekerjaan_ibu' => $request->pekerjaan_ibu,
            'no_hp' => $request->no_hp,
            'updated_at' => now(),
        ];

        $timestamp = time();
        $path = public_path('uploads/ppdb');

        // Ganti dan hapus file lama jika upload baru
        if ($request->hasFile('foto')) {
            if ($data->foto && file_exists($path . '/' . $data->foto)) {
                unlink($path . '/' . $data->foto);
            }
            $fotoName = 'ppdb_' . $timestamp . '_foto.' . $request->foto->extension();
            $request->foto->move($path, $fotoName);
            $updateData['foto'] = $fotoName;
        }

        if ($request->hasFile('kk')) {
            if ($data->kk && file_exists($path . '/' . $data->kk)) {
                unlink($path . '/' . $data->kk);
            }
            $kkName = 'ppdb_' . $timestamp . '_kk.' . $request->kk->extension();
            $request->kk->move($path, $kkName);
            $updateData['kk'] = $kkName;
        }

        if ($request->hasFile('akta')) {
            if ($data->akta && file_exists($path . '/' . $data->akta)) {
                unlink($path . '/' . $data->akta);
            }
            $aktaName = 'ppdb_' . $timestamp . '_akta.' . $request->akta->extension();
            $request->akta->move($path, $aktaName);
            $updateData['akta'] = $aktaName;
        }

        if ($request->hasFile('ijazah')) {
            if ($data->ijazah && file_exists($path . '/' . $data->ijazah)) {
                unlink($path . '/' . $data->ijazah);
            }
            $ijazahName = 'ppdb_' . $timestamp . '_ijazah.' . $request->ijazah->extension();
            $request->ijazah->move($path, $ijazahName);
            $updateData['ijazah'] = $ijazahName;
        }

        DB::table('ppdb')->where('id', $id)->update($updateData);

        return redirect('admin/panel/datappdb')->with('success', 'Data berhasil diupdate.');
    }

    public function datappdb()
    {
        $data = DB::table('ppdb')->get();
        return view('admin.datappdb', compact('data'));
    }

    public function datappdbhapus($id)
    {
        $data = DB::table('ppdb')->where('id', $id)->first();
        $path = public_path('uploads/ppdb');

        // Hapus semua file jika ada
        foreach (['foto', 'kk', 'akta', 'ijazah'] as $field) {
            if ($data->$field && file_exists($path . '/' . $data->$field)) {
                unlink($path . '/' . $data->$field);
            }
        }

        DB::table('ppdb')->where('id', $id)->delete();
        return back()->with('success', 'Data berhasil dihapus.');
    }


    // beranda
    public function beranda()
    {
        return view('admin.beranda');
    }

    // profil
    public function profil()
    {
        $profil = DB::table('profil_sekolah')->first();

        return view('admin.profil', compact('profil'));
    }

    public function profiledit()
    {
        $profil = DB::table('profil_sekolah')->first();
        return view('admin.profiledit', compact('profil'));
    }
    public function profilupdate(Request $request)
    {
        $profil = DB::table('profil_sekolah')->first();
        $fotoName = $profil->foto ?? null;

        if ($request->hasFile('foto')) {
            if ($fotoName && file_exists(public_path('uploads/profil/' . $fotoName))) {
                unlink(public_path('uploads/profil/' . $fotoName));
            }

            $fotoName = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('uploads/profil'), $fotoName);
        }

        $data = [
            'foto' => $fotoName,
            'sambutan' => $request->sambutan,
            'kepala_sekolah' => $request->kepala_sekolah,
            'status_ppdb' => $request->status_ppdb,
            'kalimat_ppdb' => $request->kalimat_ppdb,
            'keterangan_ppdb' => $request->keterangan_ppdb,
            'updated_at' => now(),
        ];

        if ($profil) {
            DB::table('profil_sekolah')->where('id', $profil->id)->update($data);
        } else {
            $data['created_at'] = now();
            DB::table('profil_sekolah')->insert($data);
        }

        return redirect('admin/panel/profil')->with('success', 'Profil berhasil disimpan!');
    }

    public function ekstrakurikuler()
    {
        $data = DB::table('ekstrakurikuler')->get();
        return view('admin.ekstrakurikuler', compact('data'));
    }

    public function ekstrakurikulertambah()
    {
        return view('admin.ekstrakurikulertambah');
    }

    public function ekstrakurikulersimpan(Request $request)
    {
        $photoName = null;
        if ($request->hasFile('gambar')) {
            $photoName = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads/ekstrakurikuler'), $photoName);
        }


        DB::table('ekstrakurikuler')->insert([
            'gambar' => $photoName,
            'nama' => $request->nama,
            'keterangan' => $request->keterangan,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect('admin/panel/jurusan');
    }

    public function ekstrakurikuleredit($id)
    {
        $data = DB::table('ekstrakurikuler')->where('id', $id)->first();
        return view('admin.ekstrakurikuleredit', compact('data'));
    }

    public function ekstrakurikulerupdate(Request $request, $id)
    {
        $old = DB::table('ekstrakurikuler')->where('id', $id)->first();
        $photoName = $old->gambar;

        if ($request->hasFile('gambar')) {
            if ($old->gambar && file_exists(public_path('uploads/ekstrakurikuler/' . $old->gambar))) {
                unlink(public_path('uploads/ekstrakurikuler/' . $old->gambar));
            }
            $photoName = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads/ekstrakurikuler'), $photoName);
        }

        DB::table('ekstrakurikuler')->where('id', $id)->update([
            'gambar' => $photoName,
            'nama' => $request->nama,
            'keterangan' => $request->keterangan,
            'updated_at' => now()
        ]);

        return redirect('panel/ekstrakurikuler');
    }

    public function ekstrakurikulerhapus($id)
    {
        $data = DB::table('ekstrakurikuler')->where('id', $id)->first();
        if ($data->gambar && file_exists(public_path('uploads/ekstrakurikuler/' . $data->gambar))) {
            unlink(public_path('uploads/ekstrakurikuler/' . $data->gambar));
        }
        DB::table('ekstrakurikuler')->where('id', $id)->delete();

        return redirect('admin/panel/jurusan');
    }

    // GALERY
    public function galery()
    {
        $data = DB::table('galery')->get();
        return view('admin.galery', compact('data'));
    }

    public function galerytambah()
    {
        return view('admin.galerytambah');
    }

    public function galerysimpan(Request $request)
    {
        $photoName = null;
        if ($request->hasFile('gambar')) {
            $photoName = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads/galery'), $photoName);
        }

        DB::table('galery')->insert([
            'gambar' => $photoName,
            'judul' => $request->judul,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect('admin/panel/jurusan');
    }

    public function galeryedit($id)
    {
        $data = DB::table('galery')->where('id', $id)->first();
        return view('admin.galeryedit', compact('data'));
    }

    public function galeryupdate(Request $request, $id)
    {
        $old = DB::table('galery')->where('id', $id)->first();
        $photoName = $old->gambar;

        if ($request->hasFile('gambar')) {
            if ($old->gambar && file_exists(public_path('uploads/galery/' . $old->gambar))) {
                unlink(public_path('uploads/galery/' . $old->gambar));
            }
            $photoName = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads/galery'), $photoName);
        }

        DB::table('galery')->where('id', $id)->update([
            'gambar' => $photoName,
            'judul' => $request->judul,
            'updated_at' => now()
        ]);

        return redirect('admin/panel/jurusan');
    }

    public function galeryhapus($id)
    {
        $data = DB::table('galery')->where('id', $id)->first();
        if ($data->gambar && file_exists(public_path('uploads/galery/' . $data->gambar))) {
            unlink(public_path('uploads/galery/' . $data->gambar));
        }

        DB::table('galery')->where('id', $id)->delete();
        return redirect('admin/panel/jurusan');
    }

    // jurusan
    public function jurusan()
    {
        $ekstra = DB::table('ekstrakurikuler')->get();
        $galery = DB::table('galery')->get();
        return view('admin.jurusan', compact('ekstra', 'galery'));
    }

    // ppdb
    public function ppdb()
    {
        return view('admin.ppdb');
    }
}
