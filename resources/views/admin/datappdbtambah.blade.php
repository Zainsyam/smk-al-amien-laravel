@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Tambah Data PPDB</h1>
        </div>

        <div class="form-container">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">
                    <button class="btn btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <a href="{{ url('admin/panel/datappdb') }}" style="text-decoration: none; color: white;">Kembali</a>
                    </button>
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li class="text-danger">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                    <form action="{{ url('admin/panel/datappdbsimpan') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Foto -->
                        <div class="form-group">
                            <label class="form-label">Foto</label>
                            <input type="file" name="foto" class="form-control" accept="image/*" required>
                        </div>

                        <!-- Nama -->
                        <div class="form-group">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>

                        <!-- Tempat, Tanggal Lahir -->
                        <div class="form-group">
                            <label class="form-label">Tempat, Tanggal Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control" placeholder="Tempat" required>
                            <input type="date" name="tanggal_lahir" class="form-control" required>
                        </div>

                        <!-- Alamat -->
                        <div class="form-group">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2" required></textarea>
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="form-group">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control" required>
                                <option value="">Pilih</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>

                        <!-- Agama -->
                        <div class="form-group">
                            <label class="form-label">Agama</label>
                            <input type="text" name="agama" class="form-control" required>
                        </div>

                        <!-- NIK -->
                        <div class="form-group">
                            <label class="form-label">NIK</label>
                            <input type="text" name="nik" class="form-control" required>
                        </div>

                        <!-- NISN -->
                        <div class="form-group">
                            <label class="form-label">NISN</label>
                            <input type="text" name="nisn" class="form-control" required>
                        </div>

                        <!-- Asal Sekolah -->
                        <div class="form-group">
                            <label class="form-label">Asal Sekolah</label>
                            <input type="text" name="asal_sekolah" class="form-control" required>
                        </div>

                        <!-- Jurusan -->
                        <div class="form-group">
                            <label class="form-label">Jurusan Pilihan</label>
                            <input type="text" name="jurusan" class="form-control" required>
                        </div>

                        <!-- Ayah dan Pekerjaan -->
                        <div class="form-group">
                            <label class="form-label">Nama Ayah</label>
                            <input type="text" name="nama_ayah" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Pekerjaan Ayah</label>
                            <input type="text" name="pekerjaan_ayah" class="form-control" required>
                        </div>

                        <!-- Ibu dan Pekerjaan -->
                        <div class="form-group">
                            <label class="form-label">Nama Ibu</label>
                            <input type="text" name="nama_ibu" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Pekerjaan Ibu</label>
                            <input type="text" name="pekerjaan_ibu" class="form-control" required>
                        </div>

                        <!-- No HP -->
                        <div class="form-group">
                            <label class="form-label">No HP</label>
                            <input type="text" name="no_hp" class="form-control" required>
                        </div>

                        <!-- Upload Dokumen -->
                        <div class="form-group">
                            <label class="form-label">Scan KK</label>
                            <input type="file" name="kk" class="form-control" accept=".pdf,.jpg,.png" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Scan Akta</label>
                            <input type="file" name="akta" class="form-control" accept=".pdf,.jpg,.png" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Ijazah/SKL</label>
                            <input type="file" name="ijazah" class="form-control" accept=".pdf,.jpg,.png" required>
                        </div>

                        <!-- Tombol Simpan -->
                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </main>
@endsection
