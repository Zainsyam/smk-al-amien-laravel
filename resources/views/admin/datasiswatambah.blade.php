@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Tambah Data Siswa</h1>
        </div>

        <div class="form-container">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">

                    <button class="btn btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <a href="{{ url('admin/panel/datasiswa') }}" style="text-decoration: none; color: white;">Kembali</a>
                    </button>

                    <form id="datasiswaForm" action="/admin/panel/datasiswasimpan" method="post"
                        enctype="multipart/form-data">
                        @csrf
                        <!-- Foto -->
                        <div class="form-group">
                            <label class="form-label">Foto</label>
                            <div class="file-input-container">
                                <input type="file" id="photo" name="photo" class="file-input" accept="image/*">
                                <label for="photo" class="file-input-label">
                                    <i class="fas fa-camera"></i>
                                    <span>Pilih Foto</span>
                                    <span id="fileName" name="fileName" class="file-name">Belum ada file dipilih</span>
                                </label>
                            </div>
                        </div>

                        <!-- NIS -->
                        <div class="form-group">
                            <label for="nis" class="form-label">NIS</label>
                            <input type="text" id="nis" name="nis" class="form-control"
                                placeholder="Masukkan NIS" required>
                            @error('nis')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- NISN -->
                        <div class="form-group">
                            <label for="nisn" class="form-label">NISN</label>
                            <input type="text" id="nisn" name="nisn" class="form-control"
                                placeholder="Masukkan NISN" required>
                            @error('nisn')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- NIK -->
                        <div class="form-group">
                            <label for="nik" class="form-label">NIK</label>
                            <input type="text" id="nik" name="nik" class="form-control"
                                placeholder="Masukkan NIK" required>
                            @error('nik')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Nama -->
                        <div class="form-group">
                            <label for="name" class="form-label">Nama</label>
                            <input type="text" id="name" name="name" class="form-control"
                                placeholder="Masukkan Nama Lengkap" required>
                            @error('name')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Tempat, Tanggal Lahir -->
                        <div class="form-group">
                            <label class="form-label">Te-Ta-La</label>
                            <input type="text" id="birthPlace" name="birthPlace" class="form-control"
                                placeholder="Tempat Lahir" required>
                            <input type="date" id="birthDate" name="birthDate" class="form-control" required>
                            @error('birthPlace')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Alamat -->
                        <div class="form-group">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea id="address" name="address" class="form-control" rows="3" placeholder="Masukkan Alamat" required></textarea>
                            @error('address')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Agama -->
                        <div class="form-group">
                            <label for="agama" class="form-label">Agama</label>
                            <input type="text" id="agama" name="agama" class="form-control"
                                placeholder="Masukkan Agama" required>
                            @error('agama')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="form-group">
                            <label for="gender" class="form-label">Jenis Kelamin</label>
                            <select id="gender" name="gender" class="form-control" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                            @error('gender')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Ayah -->
                        <div class="form-group">
                            <label for="ayah" class="form-label">Nama Ayah</label>
                            <input type="text" id="ayah" name="ayah" class="form-control"
                                placeholder="Masukkan Nama Ayah" required>
                            @error('ayah')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Pekerjaan Ayah -->
                        <div class="form-group">
                            <label for="pekerjaan_ayah" class="form-label">Pekerjaan Ayah</label>
                            <select id="pekerjaan_ayah" name="pekerjaan_ayah" class="form-control" required>
                                <option value="" disabled selected>Pilih Pekerjaan</option>
                                <option value="pns">Pegawai Negeri Sipil (PNS)</option>
                                <option value="ps">Pegawai Swasta</option>
                                <option value="guru">Guru</option>
                                <option value="tni">TNI/POLRI</option>
                                <option value="petani">Petani</option>
                                <option value="nelayan">Nelayan</option>
                                <option value="wiraswasta">Wiraswasta</option>
                                <option value="wirausaha">Wirausaha</option>
                            </select>
                            @error('pekerjaan_ayah')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Ibu -->
                        <div class="form-group">
                            <label for="ibu" class="form-label">Nama Ibu</label>
                            <input type="text" id="ibu" name="ibu" class="form-control"
                                placeholder="Masukkan Nama Ibu" required>
                            @error('ibu')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Pekerjaan Ibu -->
                        <div class="form-group">
                            <label for="pekerjaan_ibu" class="form-label">Pekerjaan Ibu</label>
                            <select id="pekerjaan_ibu" name="pekerjaan_ibu" class="form-control" required>
                                <option value="" disabled selected>Pilih Pekerjaan</option>
                                <option value="pns">Pegawai Negeri Sipil (PNS)</option>
                                <option value="ps">Pegawai Swasta</option>
                                <option value="guru">Guru</option>
                                <option value="tni">TNI/POLRI</option>
                                <option value="petani">Petani</option>
                                <option value="irt">Ibu Rumah Tangga</option>
                                <option value="wiraswasta">Wiraswasta</option>
                                <option value="wirausaha">Wirausaha</option>
                            </select>
                            @error('pekerjaan_ibu')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- No HP -->
                        <div class="form-group">
                            <label for="phone" class="form-label">No HP</label>
                            <input type="tel" id="phone" name="phone" class="form-control"
                                placeholder="Masukkan No HP" required>
                            @error('phone')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Kelas/Jurusan -->
                        <div class="form-group">
                            <label for="kelas" class="form-label">Kelas/Jurusan</label>
                            <select id="kelas" name="kelas" class="form-control" required>
                                <option value="" selected disabled>Kelas/Jurusan</option>
                                @foreach ($kelas as $data)
                                    <option value="{{ $data->id }}">{{ $data->namakelas }}</option>
                                @endforeach
                            </select>
                            @error('kelas')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Keterangan -->
                        <div class="form-group">
                            <label for="status" class="form-label">Keterangan</label>
                            <select id="status" name="status" class="form-control" required>
                                <option value="" disabled selected>Pilih Status</option>
                                <option value="1">Siswa Aktif</option>
                                <option value="0">Siswa Tidak Aktif</option>
                            </select>
                            @error('status')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-save"></i> SIMPAN
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </main>

    <script>
        document.getElementById('photo').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'Belum ada file dipilih';
            document.getElementById('fileName').textContent = fileName;
        });
    </script>
@endsection
