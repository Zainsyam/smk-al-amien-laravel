<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\Guru;
use App\Models\Jadwalpelajaran;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Matapelajaran;
use App\Models\Nilai;
use App\Models\NilaiAfektif;
use App\Models\NilaiPsikomotorik;
use App\Models\Ppdb;
use App\Models\ProfilSekolah;
use App\Models\Siswa;
use App\Models\Staff;
use App\Models\StaffSekolah;
use App\Models\Tahunajaran;
use App\Models\Tentang;
use App\Models\User;
use App\Models\WaliKelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        if ($user->guru) {
            return redirect('guru/jadwalmengajar');
        }

        $tahunAjaran = null;
        $role = $user->role;
        $isAdmin = $role === 'Admin';
        if ($user->siswa || $user->walikelas || $isAdmin) {
            $tahunAjaran = Tahunajaran::where('status', true)->first();
        }

        if ($isAdmin) {
            $siswa = Siswa::count();

            $siswaTbsm = Siswa::whereHas('kelas', function ($q) {
                $q->where('kategori', 'TBSM');
            })->count();

            $siswaAphp = Siswa::whereHas('kelas', function ($q) {
                $q->where('kategori', 'APHP');
            })->count();

            $guru = Guru::count();
            $ppdb = Ppdb::count();

            return view('admin.dashboard', compact('role', 'tahunAjaran', 'siswa', 'siswaTbsm', 'siswaAphp', 'guru', 'ppdb'));
        }

        return view('admin.dashboard', compact('role', 'tahunAjaran'));
    }

    public function admin(Request $request)
    {
        $query = Staff::with('user')->where('user_id', '!=', Auth::id());

        $status = $request->query('status');
        if ($status) {
            $query->where('status', $status);
        }

        $data['admin'] = $query->get();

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

    public function adminupdate(Request $request, USer $user)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'nullable|string',
        ]);

        if (isset($data['password'])) {
            $data['password'] = bcrypt($password = $data['password']);
            $data['password_plain'] = $password;
        }

        $user->update($data);

        return redirect('admin/panel/admin')->with('success', 'Data berhasil diupdate');
    }

    public function adminhapus(Staff $staff)
    {
        $user = User::find($staff->user_id);
        if (!$user) {
            return redirect('admin/panel/admin')->with('failed', 'Data Staff tidak ditemukan');
        }

        $user->delete();

        return redirect('admin/panel/admin')->with('success', 'Data berhasil dihapus');
    }

    // guru
    public function guru()
    {
        $data['guru'] = Guru::with('user')->get();
        $data['titleExport'] = 'Data Guru';
        return view('admin.guru', $data);
    }

    public function gurutambah()
    {
        return view('admin.gurutambah');
    }

    public function guruimpan(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users,email',
            'username' => 'required|unique:users,username',
            'password' => 'required',
            'nig' => 'required|unique:users,nig',
            'mapel' => 'required',
        ]);

        DB::table('users')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'nig' => $request->nig,
            'matapelajaran' => $request->mapel,
            'role' => 'Guru',
        ]);

        return redirect('admin/panel/guru')->with('success', 'Data Guru Berhasil Ditambahkan');
    }

    public function guruedit($id)
    {
        $guru = Guru::find($id);
        return view('admin.guruedit', compact('guru'));
    }

    public function guruupdate(Request $request, User $user)
    {
        $data = $request->validate([
            'username' => 'required',
            'password' => 'nullable|string',
        ]);

        if (isset($data['password'])) {
            $data['password'] = bcrypt($password = $data['password']);
            $data['password_plain'] = $password;
        }

        $user->update($data);

        return redirect('admin/panel/guru')->with('success', 'Data Guru berhasil diperbarui');
    }

    public function guruhapus(Guru $guru)
    {
        $user = User::find($guru->user_id);
        if (!$user) {
            return redirect('admin/panel/guru')->with('failed', 'Data Guru tidak ditemukan');
        }

        $user->delete();

        return redirect('admin/panel/guru')->with('success', 'Data Guru berhasil dihapus');
    }

    // walikelas
    public function walikelas(Request $request)
    {
        $query = WaliKelas::with('user', 'kelas');

        $kelas = $request->query('kelas');
        if ($kelas) {
            $query->where('kelas_id', $kelas);
        }

        $data['walikelas'] = $query->get();
        $data['dataKelas'] = Kelas::get();
        $data['titleExport'] = 'Data Wali Kelas';
        return view('admin.walikelas', $data);
    }

    public function walikelastambah()
    {
        return view('admin.walikelastambah');
    }

    public function walikelassimpan(Request $request)
    {
        $data = $request->validate([
            'nig' => 'required|exists:guru,nig',
            'name' => 'required',
            'username' => 'required|unique:users,username',
            'password' => 'required',
        ]);

        $data['role'] = 'Wali Kelas';
        $data['password_plain'] = $data['password'];

        DB::transaction(function () use ($data) {
            $user = User::create($data);

            WaliKelas::create([
                'user_id' => $user->id,
                'nig' => $data['nig'],
                'name' => $data['name'],
            ]);
        });

        return redirect('admin/panel/walikelas')->with('success', 'Data Wali Kelas Berhasil Ditambahkan');
    }

    public function walikelasedit($id)
    {
        $walikelas = WaliKelas::find($id);
        return view('admin.walikelasedit', compact('walikelas'));
    }

    public function walikelasupdate(Request $request, User $user)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'nullable|string',
        ]);

        if (isset($data['password'])) {
            $data['password'] = bcrypt($password = $data['password']);
            $data['password_plain'] = $password;
        }

        $user->update($data);

        return redirect('admin/panel/walikelas')->with('success', 'Data Wali Kelas berhasil diperbarui');
    }

    public function walikelashapus(WaliKelas $walikelas)
    {
        $user = User::find($walikelas->user_id);
        if (!$user) {
            return redirect('admin/panel/walikelas')->with('failed', 'Data Wali Kelas tidak ditemukan');
        }

        $user->delete();
        return redirect('admin/panel/walikelas')->with('success', 'Data Wali Kelas berhasil dihapus');
    }

    // siswa
    public function siswa(Request $request)
    {
        $query = Siswa::with('user');

        $kelas = $request->query('kelas');
        if ($kelas) {
            $query->where('kelas_id', $kelas);
        }

        $data['siswa'] = $query->get();
        $data['dataKelas'] = Kelas::get();
        $data['titleExport'] = 'Data Siswa';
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
        $data = $request->validate([
            'nis' => 'required|unique:siswa,nis',
            'name' => 'required',
            'username' => 'required|unique:users,username',
            'password' => 'required',
        ]);

        $data['role'] = 'Siswa';
        $data['password_plain'] = $data['password'];

        DB::transaction(function () use ($data) {
            $user = User::create($data);

            Siswa::create([
                'user_id' => $user->id,
                'nis' => $data['nis'],
                'name' => $data['name'],
            ]);
        });

        return redirect('admin/panel/siswa')->with('success', 'Data Siswa Berhasil Ditambahkan');
    }

    // Edit
    public function siswaedit($id)
    {
        $siswa = Siswa::find($id);
        return view('admin.siswaedit', compact('siswa'));
    }

    // Update
    public function siswaupdate(Request $request, User $user)
    {
        $data = $request->validate([
            'username' => 'required',
            'password' => 'nullable|string',
        ]);

        if (isset($data['password'])) {
            $data['password'] = bcrypt($password = $data['password']);
            $data['password_plain'] = $password;
        }

        $user->update($data);

        return redirect('admin/panel/siswa')->with('success', 'Data Siswa berhasil diperbarui');
    }

    // Hapus
    public function siswahapus(Siswa $siswa)
    {
        $user = User::find($siswa->user_id);
        if (!$user) {
            return redirect('admin/panel/siswa')->with('failed', 'Data Siswa tidak ditemukan');
        }

        $user->delete();

        return redirect('admin/panel/siswa')->with('success', 'Data Siswa berhasil dihapus');
    }

    // datastaff
    public function datastaff()
    {
        $data = DB::table('staff')->get();
        $titleExport = 'Data Master Staff';
        return view('admin.datastaff', compact('data', 'titleExport'));
    }

    public function datastafftambah()
    {
        return view('admin.datastafftambah');
    }

    public function datastaffsimpan(Request $request)
    {
        $data = $request->validate([
            'nig' => 'required|unique:staff,nig',
            'name' => 'required',
            'status' => 'required',
            'username' => 'required|string',
            'birth_place' => 'required|string|max:100',
            'birth_date' => 'required|date',
            'address' => 'required|string',
            'religion' => 'required|string|max:50',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'phone' => 'required|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data['role'] = 'Admin';
        $data['password'] = $data['status'];
        $data['password_plain'] = $data['status'];

        DB::transaction(function () use ($data, $request) {
            $user = User::create($data);

            $photoName = null;
            if ($request->hasFile('photo')) {
                $foto = $request->file('photo');
                $photoName = time() . '.' . $foto->extension();
                $foto->move(public_path('uploads/foto'), $photoName);
            }

            Staff::create([
                'user_id' => $user->id,
                'nig' => $data['nig'],
                'name' => $data['name'],
                'birth_place' => $data['birth_place'],
                'birth_date' => $data['birth_date'],
                'address' => $data['address'],
                'religion' => $data['religion'],
                'gender' => $data['gender'],
                'phone' => $data['phone'],
                'status' => $data['status'],
                'photo' => $photoName,
            ]);
        });

        return redirect('admin/panel/datastaff')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function datastaffedit($id)
    {
        $staff = Staff::find($id);
        return view('admin.datastaffedit', compact('staff'));
    }

    public function datastaffupdate(Request $request, Staff $staff)
    {
        $data = $request->validate([
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'name' => 'required',
            'birth_place' => 'required|string|max:100',
            'birth_date' => 'required|date',
            'address' => 'required|string',
            'religion' => 'required|string|max:50',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'phone' => 'required|string|max:20',
        ]);

        $photoName = $staff->photo;
        if ($request->hasFile('photo')) {
            $foto = $data['photo'];
            if ($photoName && file_exists(public_path('uploads/foto/' . $photoName))) {
                unlink(public_path('uploads/foto/' . $photoName));
            }

            $photoName = time() . '.' . $foto->extension();
            $foto->move(public_path('uploads/foto'), $photoName);

            $data['photo'] = $photoName;
        }

        $staff->update($data);

        return redirect('admin/panel/datastaff')->with('success', 'Data staff berhasil diperbarui.');
    }

    public function datastaffhapus(Staff $staff)
    {
        if ($staff->photo && file_exists(public_path('uploads/foto/' . $staff->photo))) {
            unlink(public_path('uploads/foto/' . $staff->photo));
        }

        $user = User::find($staff->user_id);
        if ($user) {
            $user->delete();
        }

        $staff->delete();

        return redirect('admin/panel/datastaff')->with('success', 'Data staff berhasil dihapus.');
    }

    // dataguru
    public function dataguru()
    {
        $data = DB::table('guru')->get();
        $titleExport = 'Data Master Guru';
        return view('admin.dataguru', ['key' => $data, 'titleExport' => $titleExport]);
    }

    public function datagurutambah()
    {
        return view('admin.datagurutambah');
    }

    public function gurusimpan(Request $request)
    {
        $data = $request->validate([
            'nig' => 'required|unique:guru,nig',
            'name' => 'required',
            'mapel' => 'required',
            'username' => 'required|unique:users,username',
            'password' => 'required',
        ]);

        $data['role'] = 'Guru';
        $data['password_plain'] = $data['password'];

        DB::transaction(function () use ($data) {
            $user = User::create($data);

            Guru::create([
                'user_id' => $user->id,
                'nig' => $data['nig'],
                'name' => $data['name'],
                'matapelajaran' => $data['mapel'],
            ]);
        });

        return redirect('admin/panel/guru')->with('success', 'Data guru berhasil disimpan.');
    }

    public function datagurusimpan(Request $request)
    {
        $data = $request->validate([
            'birth_place' => 'required|string',
            'birth_date' => 'required|date',
            'address' => 'required|string',
            'religion' => 'required|string',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'phone' => 'required|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'name' => 'required|string',
            'nig' => 'required|string',
            'username' => 'required|string',
            'matapelajaran' => 'required|string',
        ]);

        if ($request->hasFile('photo')) {
            $photoName = time() . '.' . $request->photo->extension();
            $request->photo->move(public_path('uploads/photo'), $photoName);
            $data['photo'] = $photoName;
        }

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'username' => $data['username'],
                'password' => $data['phone'],
                'password_plain' => $data['phone'],
                'role' => 'Guru',
            ]);

            $user->guru()->create($data);
        });

        return redirect('admin/panel/dataguru')->with('success', 'Data guru berhasil diperbarui');
    }

    public function dataguruedit($id)
    {
        $guru = DB::table('guru')->where('id', $id)->first();

        if (!$guru) {
            abort(404);
        }

        return view('admin.dataguruedit', compact('guru'));
    }

    public function dataguruupdate(Request $request, Guru $guru)
    {
        $data = $request->validate([
            'birth_place' => 'required|string',
            'birth_date' => 'required|date',
            'address' => 'required|string',
            'religion' => 'required|string',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'phone' => 'required|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'matapelajaran' => 'required|string',
        ]);

        if ($request->hasFile('photo')) {
            if ($guru->photo && file_exists(public_path('uploads/photo/' . $guru->photo))) {
                unlink(public_path('uploads/photo/' . $guru->photo));
            }

            $photoName = time() . '.' . $request->photo->extension();
            $request->photo->move(public_path('uploads/photo'), $photoName);
            $data['photo'] = $photoName;
        }

        $guru->update($data);

        return redirect('admin/panel/dataguru')->with('success', 'Data guru berhasil diperbarui');
    }

    public function dataguruhapus(Guru $guru)
    {
        if ($guru->photo && file_exists(public_path('uploads/photo/' . $guru->photo))) {
            unlink(public_path('uploads/photo/' . $guru->photo));
        }

        $user = User::find($guru->user_id);
        if ($user) {
            $user->delete();
        }

        $guru->delete();

        return redirect('admin/panel/dataguru')->with('success', 'Data guru berhasil dihapus');
    }

    // datawalikelas
    public function datawalikelas()
    {
        $data = WaliKelas::with('guru', 'kelas')->get();
        return view('admin.datawalikelas', ['data' => $data]);
    }

    public function datawalikelastambah()
    {
        $guru = DB::table('guru')->get();
        $kelas = Kelas::get();
        return view('admin.datawalikelastambah', compact('guru', 'kelas'));
    }

    public function datawalikelassimpan(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'kelas' => 'required',
            'username' => 'required|string',
        ]);

        $guru = DB::table('guru')->where('id', $request->name)->first();
        if (!$guru) {
            throw ValidationException::withMessages([
                'name' => 'guru tidak ditemukan'
            ]);
        }

        $kelas = Kelas::find($request->kelas);
        if (!$kelas) {
            throw ValidationException::withMessages([
                'name' => 'kelas tidak ditemukan'
            ]);
        }

        DB::transaction(function () use ($guru, $kelas, $request) {
            $user = User::create([
                'name' => $guru->name,
                'username' => $request->input('username'),
                'password' => $guru->phone,
                'password_plain' => $guru->phone,
                'role' => 'Wali Kelas'
            ]);

            $user->walikelas()->create([
                'nig' => $guru->nig,
                'name' => $guru->name,
                'kelas_id' => $kelas->id,
            ]);
        });

        return redirect('admin/panel/datawalikelas')->with('success', 'Data Wali Kelas Berhasil Disimpan');
    }
    public function datawalikelasedit($id)
    {
        $data = WaliKelas::find($id);
        $guru = Guru::get();
        $kelas = Kelas::get();
        return view('admin.datawalikelasedit', ['data' => $data, 'guru' => $guru, 'kelas' => $kelas]);
    }
    public function datawalikelasupdate(Request $request, WaliKelas $walikelas)
    {
        $data = $request->validate([
            'name' => 'required|exists:guru,id',
            'kelas' => 'required|exists:kelas,id',
        ]);

        $guru = Guru::find($data['name']);

        $walikelas->update([
            'name' => $guru->name,
            'nig' => $guru->nig,
            'kelas_id' => $data['kelas'],
        ]);

        return redirect('admin/panel/datawalikelas')->with('success', 'Data Wali Kelas Berhasil Disimpan');
    }
    public function datawalikelashapus(WaliKelas $walikelas)
    {
        $walikelas->delete();

        return redirect('admin/panel/datawalikelas')->with('success', 'Data Wali Kelas Berhasil Dihapus');
    }

    // datasiswa
    public function datasiswa()
    {
        $datasiswa = Siswa::with('kelas')->get();
        $titleExport = 'Data Master Siswa';
        return view('admin.datasiswa', compact('datasiswa', 'titleExport'));
    }

    // View form tambah siswa
    public function datasiswatambah()
    {
        $kelas = Kelas::get();
        return view('admin.datasiswatambah', compact('kelas'));
    }

    // Simpan data siswa
    public function datasiswasimpan(Request $request)
    {
        $data = $request->validate([
            'kelas' => ['required', 'exists:kelas,id']
        ]);

        $photoName = null;
        if ($request->hasFile('photo')) {
            $photoName = 'siswa' . time() . '.' . $request->photo->extension();
            $request->photo->move(public_path('uploads/photo'), $photoName);
        }

        $user = User::create([
            'name' => $request->name,
            'username' => strtolower(str_replace(' ', '', $request->name)),
            'password' => $request->nis,
            'password_plain' => $request->nis,
            'role' => 'Siswa'
        ]);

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
            'kelas_id' => $data['kelas'],
            'status' => $request->status == '1' ? 1 : 0,
            'created_at' => now(),
            'updated_at' => now(),
            'user_id' => $user->id,
        ]);

        return redirect('admin/panel/datasiswa')->with('success', 'Data siswa berhasil disimpan.');
    }

    // Form edit siswa
    public function datasiswaedit($id)
    {
        $data = Siswa::find($id);
        $kelas = Kelas::get();
        return view('admin.datasiswaedit', compact('data', 'kelas'));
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

        if (isset($request->nis)) {
            $user = User::find($siswa->user_id);
            $user->update([
                'password' => bcrypt($request->nis),
                'password_plain' => $request->nis,
            ]);
        }

        DB::table('siswa')
            ->where('id', $id)
            ->update([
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
                'kelas_id' => $request->kelas,
                'status' => $request->status == '1' ? 1 : 0,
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
        $tahunAjaran = Tahunajaran::where('status', true)->first();
        $kelas = Kelas::get();

        $fromOptions = [];
        $toOptions = [];

        $grouped = $kelas->groupBy(function ($item) {
            $parts = explode(' ', $item->namakelas, 2);
            return $parts[1];
        });

        foreach ($grouped as $jurusan => $kelasList) {
            $map = $kelasList->keyBy(function ($item) {
                return explode(' ', $item->namakelas)[0];
            });

            $from = collect();
            $to = collect();

            if ($map->has('X') && $map->has('XI')) {
                $from->push($map['X']);
                $to->push($map['XI']);
            }

            if ($map->has('XI') && $map->has('XII')) {
                $from->push($map['XI']);
                $to->push($map['XII']);
            }

            $fromOptions[$jurusan] = $from;
            $toOptions[$jurusan] = $to;
        }

        return view('admin.tahunajaran', [
            'title' => 'Halaman Tahun Ajaran',
            'subtitle' => 'Tahun Ajaran',
            'data' => $tahunAjaran,
            'fromOptions' => $fromOptions,
            'toOptions' => $toOptions,
        ]);
    }

    public function tahunajaranedit()
    {
        $data = Tahunajaran::where('status', true)->first();
        return view('admin.tahunajaranedit', compact('data'));
    }

    public function tahunajaranupdate(Request $request)
    {
        $data = $request->validate([
            'tahun' => ['required'],
            'semester' => ['required'],
        ]);

        Tahunajaran::where('status', true)->update([
            'status' => false,
        ]);

        DB::transaction(function () use ($data) {
            $tahunAjaran = Tahunajaran::where('tahun', $data['tahun'])->where('semester', $data['semester'])->first();
            if ($tahunAjaran) {
                $tahunAjaran->status = true;
                $tahunAjaran->save();
            } else {
                $data['status'] = true;
                Tahunajaran::create($data);
            }

            Siswa::where('naik_kelas', 1)->update(['naik_kelas' => 0]);
        });

        return redirect('admin/panel/tahunajaran')->with('success', 'Berhasil update status tahun ajaran');
    }

    public function tahunajaranupdatesiswa(Request $request)
    {
        $data = $request->validate([
            'from' => ['required', 'numeric'],
            'to' => ['required', 'numeric'],
        ]);

        Siswa::where('kelas_id', $data['from'])
            ->where('naik_kelas', 0)
            ->update([
                'kelas_id' => $data['to'],
                'naik_kelas' => 1,
            ]);

        return response()->json([
            'message' => 'Berhasil memperbarui kelas',
        ]);
    }

    public function tahunajaranhapus()
    {
        $tahun = Tahunajaran::where('status', true)->first();
        if (!$tahun) {
            return back();
        }

        DB::transaction(function () use ($tahun) {
            Absensi::where('tahunajaran_id', $tahun->idtahunajaran)->delete();
            Nilai::where('tahunajaran_id', $tahun->idtahunajaran)->delete();
            NilaiAfektif::where('tahunajaran_id', $tahun->idtahunajaran)->delete();
            NilaiPsikomotorik::where('tahunajaran_id', $tahun->idtahunajaran)->delete();
        });

        return redirect('admin/panel/tahunajaran')->with('success', 'Berhasil hapus data absensi dan nilai');
    }

    // matapelajaran
    public function matapelajaran()
    {
        $matapljrn = Matapelajaran::with('guru', 'kelas')->get();
        return view('admin.matapelajaran', [
            'key' => $matapljrn,
        ]);
    }

    public function matapelajaranbykelas($kelas)
    {
        $mapelList = Matapelajaran::where('kelas_id', $kelas)->get();
        return view('admin.matapelajarankelas', compact('mapelList'));
    }

    public function matapelajarantambah()
    {
        $guru = Guru::get();
        $kelas = Kelas::get();

        return view('admin.matapelajarantambah', [
            'key' => $guru,
            'kelas' => $kelas,
        ]);
    }

    public function matapelajaransimpan(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|exists:guru,id',
            'kelas' => 'required|exists:kelas,id',
        ]);

        Matapelajaran::updateOrCreate(
            [
                'guru_id' => $data['id'],
                'kelas_id' => $data['kelas'],
            ],
            [
                'guru_id' => $data['id'],
                'kelas_id' => $data['kelas'],
            ],
        );

        return redirect('admin/panel/matapelajaran')->with('success', 'Berhasil menambahkan Mata Pelajaran');
    }

    public function matapelajaranedit($id)
    {
        $matapelajaran = Matapelajaran::find($id);
        $kelas = Kelas::get();
        $key = Guru::get();
        return view('admin.matapelajaranedit', compact('matapelajaran', 'key', 'kelas'));
    }

    public function matapelajaranupdate(Request $request, Matapelajaran $matapelajaran)
    {
        $data = $request->validate([
            'guru_id' => 'required|exists:guru,id',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        $matapelajaran->update($data);

        return redirect('admin/panel/matapelajaran')->with('success', 'Berhasil update Mata Pelajaran');
    }

    public function matapelajaranhapus(Matapelajaran $matapelajaran)
    {
        $matapelajaran->delete();
        return redirect('admin/panel/matapelajaran')->with('success', 'Berhasil menghapus Mata Pelajaran');
    }

    // jadwalpelajaran
    public function jadwalpelajaran(Request $request)
    {
        $kelas = $request->query('kelas');
        $hari = $request->query('hari');

        $jadwal = [];
        if ($kelas && $hari) {
            $jadwal = Jadwalpelajaran::where('kelas_id', $kelas)->where('hari', ucfirst($hari))->orderBy('jam', 'asc')->get();
        }

        $kelas = Kelas::get()->keyBy('id');

        return view('admin.jadwalpelajaran', [
            'key' => $jadwal,
            'kelas' => $kelas,
        ]);
    }

    public function jadwalpelajarantambah()
    {
        $matapelajaran = Matapelajaran::get();
        $kelas = Kelas::get();
        return view('admin.jadwalpelajarantambah', [
            'key' => $matapelajaran,
            'kelas' => $kelas,
        ]);
    }

    public function jadwalpelajaransimpan(Request $request)
    {
        $data = $request->validate([
            'hari' => ['required', 'string'],
            'jam' => ['required', 'numeric'],
            'matapelajaran' => ['required', 'numeric'],
        ]);

        $mapel = Matapelajaran::find($data['matapelajaran']);

        $dataList = [
            '1' => '07:00 - 07:40',
            '2' => '07:40 - 08:20',
            '3' => '08:20 - 09:00',
            '4' => '09:00 - 09:40',
            '5' => '10:00 - 10:40',
            '6' => '10:40 - 11:20',
            '7' => '11:20 - 12:00',
            '8' => '12:00 - 12:40',
        ];

        if (!isset($dataList[$data['jam']])) {
            throw ValidationException::withMessages([
                'jam' => 'jam tidak ditemukan',
            ]);
        }

        Jadwalpelajaran::updateOrCreate(
            [
                'kelas_id' => $mapel->kelas_id,
                'guru_id' => $mapel->guru_id,
                'jam' => $data['jam'],
                'hari' => ucfirst($data['hari']),
            ],
            [
                'waktu' => $dataList[$data['jam']],
            ],
        );

        return redirect('admin/panel/jadwalpelajaran')->with('success', 'Jadwal Berhasil di tambahkan!');
    }

    public function jadwalpelajaranhapus(Jadwalpelajaran $jadwalpelajaran)
    {
        $jadwalpelajaran->delete();
        return redirect('admin/panel/jadwalpelajaran')->with('success', 'Jadwal Berhasil di hapus!');
    }

    public function jadwalpelajaranhapussemua(Request $request)
    {
        $kelas = $request->query('kelas');
        $hari = $request->query('hari');

        $query = Jadwalpelajaran::query();
        if ($kelas && $hari) {
            $query->where('kelas_id', $kelas)->where('hari', ucfirst($hari));
        }

        $query->delete();

        return redirect('admin/panel/jadwalpelajaran')->with('success', 'Jadwal Berhasil di hapus!');
    }

    // datakelas
    public function datakelas(Request $request)
    {
        $query = Siswa::with('kelas');

        $kelas = $request->query('kelas');
        if ($kelas) {
            $query->where('kelas_id', $kelas);
        }

        $siswas = $query->get();
        $kelas = Kelas::get();

        return view('admin.datakelas', compact('siswas', 'kelas'));
    }

    public function datakelastambah()
    {
        $siswa = DB::table('siswa')->get();
        return view('admin.datakelastambah', compact('siswa'));
    }

    public function datakelassimpan(Request $request)
    {
        $data = $request->validate([
            'namakelas' => 'required',
        ]);

        Kelas::create($data);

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
        DB::table('kelas')
            ->where('id', $id)
            ->update([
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
        $data = $request->validate([
            'nama' => ['required', 'string'],
            'tempat_lahir' => ['required', 'string'],
            'tanggal_lahir' => ['required', 'string', 'date'],
            'alamat' => ['required', 'string'],
            'jenis_kelamin' => ['required', 'string'],
            'agama' => ['required', 'string'],
            'nik' => ['required', 'numeric', 'unique:ppdb,nik'],
            'nisn' => ['required', 'numeric', 'unique:ppdb,nisn'],
            'asal_sekolah' => ['required', 'string'],
            'jurusan' => ['required', 'string'],
            'nama_ayah' => ['required', 'string'],
            'pekerjaan_ayah' => ['required', 'string'],
            'nama_ibu' => ['required', 'string'],
            'pekerjaan_ibu' => ['required', 'string'],
            'no_hp' => ['required', 'numeric'],
            'foto' => 'required|image|mimes:jpg,jpeg,png',
            'kk' => 'required|file|mimes:jpg,jpeg,png,pdf',
            'akta' => 'required|file|mimes:jpg,jpeg,png,pdf',
            'ijazah' => 'required|file|mimes:jpg,jpeg,png,pdf',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $data['foto']->store('ppdb/foto', 'public');
        }

        if ($request->hasFile('kk')) {
            $data['kk'] = $data['kk']->store('ppdb/kk', 'public');
        }

        if ($request->hasFile('akta')) {
            $data['akta'] = $data['akta']->store('ppdb/akta', 'public');
        }

        if ($request->hasFile('ijazah')) {
            $data['ijazah'] = $data['ijazah']->store('ppdb/ijazah', 'public');
        }

        $data['register_id'] = time();

        Ppdb::create($data);

        return redirect('admin/panel/datappdb')->with('success', 'Data berhasil disimpan.');
    }

    public function datappdbupdate(Request $request, Ppdb $ppdb)
    {
        $data = $request->validate([
            'nama' => ['required', 'string'],
            'tempat_lahir' => ['required', 'string'],
            'tanggal_lahir' => ['required', 'string', 'date'],
            'alamat' => ['required', 'string'],
            'jenis_kelamin' => ['required', 'string'],
            'agama' => ['required', 'string'],
            'nik' => ['required', 'numeric', 'unique:ppdb,nik'],
            'nisn' => ['required', 'numeric', 'unique:ppdb,nisn'],
            'asal_sekolah' => ['required', 'string'],
            'jurusan' => ['required', 'string'],
            'nama_ayah' => ['required', 'string'],
            'pekerjaan_ayah' => ['required', 'string'],
            'nama_ibu' => ['required', 'string'],
            'pekerjaan_ibu' => ['required', 'string'],
            'no_hp' => ['required', 'numeric'],
            'foto' => 'nullable|image|mimes:jpg,jpeg,png',
            'kk' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'akta' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'ijazah' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
        ]);

        if ($request->hasFile('foto')) {
            if ($ppdb->foto && Storage::disk('public')->exists($ppdb->foto)) {
                Storage::disk('public')->delete($ppdb->foto);
            }

            $data['foto'] = $data['foto']->store('ppdb/foto', 'public');
        }

        if ($request->hasFile('kk')) {
            if ($ppdb->kk && Storage::disk('public')->exists($ppdb->kk)) {
                Storage::disk('public')->delete($ppdb->kk);
            }

            $data['kk'] = $data['kk']->store('ppdb/kk', 'public');
        }

        if ($request->hasFile('akta')) {
            if ($ppdb->akta && Storage::disk('public')->exists($ppdb->akta)) {
                Storage::disk('public')->delete($ppdb->akta);
            }

            $data['akta'] = $data['akta']->store('ppdb/akta', 'public');
        }

        if ($request->hasFile('ijazah')) {
            if ($ppdb->ijazah && Storage::disk('public')->exists($ppdb->ijazah)) {
                Storage::disk('public')->delete($ppdb->ijazah);
            }

            $data['ijazah'] = $data['ijazah']->store('ppdb/ijazah', 'public');
        }

        $ppdb->update($data);

        return redirect('admin/panel/datappdb')->with('success', 'Data berhasil diupdate.');
    }

    public function datappdb()
    {
        $data = DB::table('ppdb')->get();
        return view('admin.datappdb', compact('data'));
    }

    public function datappdbhapus($id = null)
    {
        if (is_null($id)) {
            $data = DB::table('ppdb')->get();
        } else {
            $data = DB::table('ppdb')->where('id', $id)->get();
        }

        $path = public_path('uploads/ppdb');

        foreach ($data as $item) {
            // Hapus semua file jika ada
            foreach (['foto', 'kk', 'akta', 'ijazah'] as $field) {
                if ($item->$field && file_exists($path . '/' . $item->$field)) {
                    unlink($path . '/' . $item->$field);
                }
            }

            DB::table('ppdb')->where('id', $item->id)->delete();
        }

        return back()->with('success', 'Data berhasil dihapus.');
    }

    public function datappdbverifikasi(Ppdb $ppdb)
    {
        $photoName = null;
        if ($ppdb->foto && Storage::disk('public')->exists($ppdb->foto)) {
            $extension = pathinfo($ppdb->foto, PATHINFO_EXTENSION);

            // Nama baru untuk disalin
            $photoName = 'siswa' . time() . '.' . $extension;

            // Path tujuan di folder public
            $destinationPath = public_path('uploads/photo/' . $photoName);

            // Ambil isi file dari storage dan simpan ke folder public
            $fileContent = Storage::disk('public')->get($ppdb->foto);
            file_put_contents($destinationPath, $fileContent);
        }

        DB::transaction(function () use ($ppdb, $photoName) {
            $user = User::create([
                'name' => $ppdb->nama,
                'username' => strtolower(str_replace(' ', '', $ppdb->nama)),
                'password' => '',
                'password_plain' => '',
                'role' => 'Siswa',
            ]);

            $kelas = Kelas::where('namakelas', sprintf('X %s', $ppdb->jurusan))->first();

            Siswa::create([
                'user_id' => $user->id,
                'photo' => $photoName,
                'nisn' => $ppdb->nisn,
                'nik' => $ppdb->nik,
                'name' => $ppdb->nama,
                'birth_place' => $ppdb->tempat_lahir,
                'birth_date' => $ppdb->tanggal_lahir,
                'address' => $ppdb->alamat,
                'religion' => $ppdb->agama,
                'gender' => $ppdb->jenis_kelamin,
                'ayah' => $ppdb->nama_ayah,
                'pekerjaan_ayah' => $ppdb->pekerjaan_ayah,
                'ibu' => $ppdb->nama_ibu,
                'pekerjaan_ibu' => $ppdb->pekerjaan_ibu,
                'phone' => $ppdb->no_hp,
                'kelas_id' => $kelas->id ?? null,
            ]);

            $ppdb->status = 1;
            $ppdb->save();
        });

        return redirect('admin/panel/datappdb')->with('success', 'Data berhasil diverifikasi.');
    }

    // beranda
    public function beranda()
    {
        $beritas = Berita::latest()->get();
        $fasilitases = Fasilitas::latest()->get();
        $tentang = Tentang::first();
        return view('admin.beranda', compact('beritas', 'fasilitases', 'tentang'));
    }

    // profil
    public function profil()
    {
        $profil = ProfilSekolah::first();
        $staffs = StaffSekolah::get();
        return view('admin.profil', compact('profil', 'staffs'));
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
            'updated_at' => now(),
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

        DB::table('ekstrakurikuler')
            ->where('id', $id)
            ->update([
                'gambar' => $photoName,
                'nama' => $request->nama,
                'keterangan' => $request->keterangan,
                'updated_at' => now(),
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
            'updated_at' => now(),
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

        DB::table('galery')
            ->where('id', $id)
            ->update([
                'gambar' => $photoName,
                'judul' => $request->judul,
                'updated_at' => now(),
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
        $jurusans = Jurusan::get();
        $ekstra = DB::table('ekstrakurikuler')->get();
        $galery = DB::table('galery')->get();
        return view('admin.jurusan', compact('ekstra', 'galery', 'jurusans'));
    }

    public function jurusanedit(Jurusan $jurusan)
    {
        return view('admin.jurusanedit', compact('jurusan'));
    }

    public function jurusanupdate(Request $request, Jurusan $jurusan)
    {
        $data = $request->validate([
            'namajurusan' => ['required', 'string'],
            'deskripsi' => ['required', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if (isset($data['foto'])) {
            if ($jurusan->foto && Storage::disk('public')->exists($jurusan->foto)) {
                Storage::disk('public')->delete($jurusan->foto);
            }

            $data['foto'] = $data['foto']->store('jurusan', 'public');
        }

        $jurusan->update($data);

        return redirect('admin/panel/jurusan')->with('success', 'Jurusan berhasil diupdate!');
    }

    // ppdb
    public function ppdb()
    {
        $profil = ProfilSekolah::first();
        return view('admin.ppdb', compact('profil'));
    }

    public function ppdbstatus(Request $request)
    {
        $data = $request->validate([
            'status_ppdb' => ['required'],
        ]);

        $profil = ProfilSekolah::first();
        if ($profil) {
            $profil->update($data);
        } else {
            ProfilSekolah::create($data);
        }

        return response()->json([
            'success' => true,
        ]);
    }

    public function ppdbedit()
    {
        $profil = ProfilSekolah::first();
        return view('admin.ppdbedit', compact('profil'));
    }

    public function ppdbupdate(Request $request)
    {
        $data = $request->validate([
            'kalimat_ppdb' => ['required', 'string'],
            'keterangan_ppdb' => ['required', 'string'],
        ]);

        $profil = ProfilSekolah::first();
        if ($profil) {
            $profil->update($data);
        } else {
            ProfilSekolah::create($data);
        }

        return redirect('admin/panel/ppdb')->with('success', 'PPDB berhasil diupdate!');
    }

    public function berita()
    {
        return view('admin.berita');
    }

    public function beritasimpan(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'string'],
            'keterangan' => ['required', 'string'],
            'tanggal' => ['required', 'date'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $data['foto'] = $data['foto']->store('berita', 'public');

        Berita::create($data);

        return redirect('admin/panel/beranda')->with('success', 'Berita berhasil disimpan!');
    }

    public function beritaedit(Berita $berita)
    {
        return view('admin.beritaedit', compact('berita'));
    }

    public function beritaupdate(Request $request, Berita $berita)
    {
        $data = $request->validate([
            'judul' => ['required', 'string'],
            'keterangan' => ['required', 'string'],
            'tanggal' => ['required', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if (isset($data['foto'])) {
            if ($berita->foto && Storage::disk('public')->exists($berita->foto)) {
                Storage::disk('public')->delete($berita->foto);
            }

            $data['foto'] = $data['foto']->store('berita', 'public');
        }

        $berita->update($data);

        return redirect('admin/panel/beranda')->with('success', 'Berita berhasil diupdate!');
    }

    public function beritahapus(Berita $berita)
    {
        if ($berita->foto && Storage::disk('public')->exists($berita->foto)) {
            Storage::disk('public')->delete($berita->foto);
        }

        $berita->delete();

        return redirect('admin/panel/beranda')->with('success', 'Berita berhasil dihapus!');
    }

    public function fasilitas()
    {
        return view('admin.fasilitas');
    }

    public function fasilitassimpan(Request $request)
    {
        $data = $request->validate([
            'namafasilitas' => ['required', 'string'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $data['foto'] = $data['foto']->store('fasilitas', 'public');

        Fasilitas::create($data);

        return redirect('admin/panel/beranda')->with('success', 'Fasilitas berhasil disimpan!');
    }

    public function fasilitashapus(Fasilitas $fasilitas)
    {
        if ($fasilitas->foto && Storage::disk('public')->exists($fasilitas->foto)) {
            Storage::disk('public')->delete($fasilitas->foto);
        }

        $fasilitas->delete();

        return redirect('admin/panel/beranda')->with('success', 'Fasilitas berhasil dihapus!');
    }

    public function tentang()
    {
        $tentang = Tentang::first();
        return view('admin.tentang', compact('tentang'));
    }

    public function tentangsimpan(Request $request)
    {
        $data = $request->validate([
            'deskripsi' => ['required', 'string'],
            'fb' => ['required', 'string'],
            'twitter' => ['required', 'string'],
            'instagram' => ['required', 'string'],
            'youtube' => ['required', 'string'],
            'alamat' => ['required', 'string'],
            'nohp' => ['required', 'string'],
            'email' => ['required', 'string'],
            'waktu' => ['required', 'string'],
            'gmaps' => ['required', 'string'],
        ]);

        $tentang = Tentang::first();
        if ($tentang) {
            $tentang->update($data);
        } else {
            Tentang::create($data);
        }

        return redirect('admin/panel/beranda')->with('success', 'Tentang berhasil disimpan!');
    }

    public function visi()
    {
        $profil = ProfilSekolah::first();
        return view('admin.visi', compact('profil'));
    }

    public function visisimpan(Request $request)
    {
        $data = $request->validate([
            'visi' => ['required', 'string'],
            'misi' => ['required', 'array'],
            'misi.*' => ['required', 'string'],
        ]);

        $profil = ProfilSekolah::first();
        if ($profil) {
            $profil->update($data);
        } else {
            ProfilSekolah::create($data);
        }

        return redirect('admin/panel/profil')->with('success', 'Visi Misi berhasil disimpan!');
    }

    public function motto()
    {
        $profil = ProfilSekolah::first();
        return view('admin.motto', compact('profil'));
    }

    public function mottosimpan(Request $request)
    {
        $data = $request->validate([
            'motto' => ['required', 'string'],
        ]);

        $profil = ProfilSekolah::first();
        if ($profil) {
            $profil->update($data);
        } else {
            ProfilSekolah::create($data);
        }

        return redirect('admin/panel/profil')->with('success', 'Motto berhasil disimpan!');
    }

    public function staffsekolah()
    {
        return view('admin.staffsekolah');
    }

    public function staffsekolahsimpan(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string'],
            'jabatan' => ['required', 'string'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $data['foto'] = $data['foto']->store('staffsekolah', 'public');

        StaffSekolah::create($data);

        return redirect('admin/panel/profil')->with('success', 'Staff sekolah berhasil disimpan!');
    }

    public function staffsekolahedit(StaffSekolah $staffsekolah)
    {
        return view('admin.staffsekolahedit', compact('staffsekolah'));
    }

    public function staffsekolahupdate(Request $request, StaffSekolah $staffsekolah)
    {
        $data = $request->validate([
            'nama' => ['required', 'string'],
            'jabatan' => ['required', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if (isset($data['foto'])) {
            if ($staffsekolah->foto && Storage::disk('public')->exists($staffsekolah->foto)) {
                Storage::disk('public')->delete($staffsekolah->foto);
            }

            $data['foto'] = $data['foto']->store('staffsekolah', 'public');
        }

        $staffsekolah->update($data);

        return redirect('admin/panel/profil')->with('success', 'Staff sekolah berhasil diupdate!');
    }

    public function staffsekolahhapus(StaffSekolah $staffsekolah)
    {
        if ($staffsekolah->foto && Storage::disk('public')->exists($staffsekolah->foto)) {
            Storage::disk('public')->delete($staffsekolah->foto);
        }

        $staffsekolah->delete();

        return redirect('admin/panel/profil')->with('success', 'Staff sekolah berhasil dihapus!');
    }
}
