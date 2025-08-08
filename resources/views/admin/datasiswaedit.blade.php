@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Edit Data Siswa</h1>
        </div>

        <div class="form-container">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">

                    <button class="btn btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <a href="{{ url('admin/panel/datasiswa') }}" style="text-decoration: none; color: white;">Kembali</a>
                    </button>

                    <form id="datasiswaForm" action="/admin/panel/datasiswaupdate/{{ $data->id }}" method="post"
                        enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <!-- Foto -->
                        <div class="form-group">
                            <label class="form-label">Foto</label>
                            <div class="file-input-container">
                                <input type="file" id="photo" name="photo" class="file-input" accept="image/*">
                                <label for="photo" class="file-input-label">
                                    <i class="fas fa-camera"></i>
                                    <span>Pilih Foto</span>
                                    @if ($data->photo)
                                        <span id="fileName" name="fileName" class="file-name">{{ $data->photo }}</span>
                                    @else
                                        <span id="fileName" name="fileName" class="file-name">Belum ada file dipilih</span>
                                    @endif
                                </label>
                            </div>
                        </div>

                        <!-- NIS -->
                        <div class="form-group">
                            <label for="nis" class="form-label">NIS</label>
                            <input type="text" id="nis" name="nis" value="{{ $data->nis }}"
                                class="form-control" placeholder="Masukkan NIS" required>
                        </div>

                        <!-- NISN -->
                        <div class="form-group">
                            <label for="nisn" class="form-label">NISN</label>
                            <input type="text" id="nisn" name="nisn" value="{{ $data->nisn }}"
                                class="form-control" placeholder="Masukkan NISN" required>
                        </div>

                        <!-- NIK -->
                        <div class="form-group">
                            <label for="nik" class="form-label">NIK</label>
                            <input type="text" id="nik" name="nik" value="{{ $data->nik }}"
                                class="form-control" placeholder="Masukkan NIK" required>
                        </div>

                        <!-- Nama -->
                        <div class="form-group">
                            <label for="name" class="form-label">Nama</label>
                            <input type="text" id="name" name="name" value="{{ $data->name }}"
                                class="form-control" placeholder="Masukkan Nama Lengkap" required>
                        </div>

                        <!-- Tempat, Tanggal Lahir -->
                        <div class="form-group">
                            <label class="form-label">Te-Ta-La</label>
                            <input type="text" id="birthPlace" name="birthPlace" value="{{ $data->birth_place }}"
                                class="form-control" placeholder="Tempat Lahir" required>
                            <input type="date" id="birthDate" name="birthDate"
                                value="{{ $data->birth_date->format('Y-m-d') }}" class="form-control" required>
                        </div>

                        <!-- Alamat -->
                        <div class="form-group">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea id="address" name="address" class="form-control" rows="3" placeholder="Masukkan Alamat" required> {{ $data->address }} </textarea>
                        </div>

                        <!-- Agama -->
                        <div class="form-group">
                            <label for="agama" class="form-label">Agama</label>
                            <input type="text" id="agama" name="agama" value="{{ $data->religion }}"
                                class="form-control" placeholder="Masukkan Agama" required>
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="form-group">
                            <label for="gender" class="form-label">Jenis Kelamin</label>
                            <select id="gender" name="gender" class="form-control" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" {{ $data->gender === 'Laki-laki' ? 'selected' : '' }}>Laki-laki
                                </option>
                                <option value="Perempuan"{{ $data->gender === 'Perempuan' ? 'selected' : '' }}>Perempuan
                                </option>
                            </select>
                        </div>

                        <!-- Ayah -->
                        <div class="form-group">
                            <label for="ayah" class="form-label">Nama Ayah</label>
                            <input type="text" id="ayah" name="ayah" value="{{ $data->ayah }}"
                                class="form-control" placeholder="Masukkan Nama Ayah" required>
                        </div>

                        <!-- Pekerjaan Ayah -->
                        <div class="form-group">
                            <label for="pekerjaan_ayah" class="form-label">Pekerjaan Ayah</label>
                            <select id="pekerjaan_ayah" name="pekerjaan_ayah" class="form-control" required>
                                <option value="" disabled selected>Pilih Pekerjaan</option>
                                <option value="pns" {{ $data->pekerjaan_ayah == 'pns' ? 'selected' : '' }}>Pegawai
                                    Negeri Sipil (PNS)</option>
                                <option value="ps" {{ $data->pekerjaan_ayah == 'ps' ? 'selected' : '' }}>Pegawai
                                    Swasta
                                </option>
                                <option value="guru" {{ $data->pekerjaan_ayah == 'guru' ? 'selected' : '' }}>Guru
                                </option>
                                <option value="tni" {{ $data->pekerjaan_ayah == 'tni' ? 'selected' : '' }}>TNI/POLRI
                                </option>
                                <option value="petani" {{ $data->pekerjaan_ayah == 'petani' ? 'selected' : '' }}>Petani
                                </option>
                                <option value="irt" {{ $data->pekerjaan_ayah == 'nelayan' ? 'selected' : '' }}>Nelayan
                                    Tangga</option>
                                <option value="wiraswasta" {{ $data->pekerjaan_ayah == 'wiraswasta' ? 'selected' : '' }}>
                                    Wiraswasta</option>
                                <option value="wirausaha" {{ $data->pekerjaan_ayah == 'wirausaha' ? 'selected' : '' }}>
                                    Wirausaha</option>
                            </select>
                            @error('pekerjaan_ayah')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Ibu -->
                        <div class="form-group">
                            <label for="ibu" class="form-label">Nama Ibu</label>
                            <input type="text" id="ibu" name="ibu" value="{{ $data->ibu }}"
                                class="form-control" placeholder="Masukkan Nama Ibu" required>
                        </div>

                        <!-- Pekerjaan Ibu -->
                        <div class="form-group">
                            <label for="pekerjaan_ibu" class="form-label">Pekerjaan Ibu</label>
                            <select id="pekerjaan_ibu" name="pekerjaan_ibu" class="form-control" required>
                                <option value="" disabled selected>Pilih Pekerjaan</option>
                                <option value="pns" {{ $data->pekerjaan_ibu == 'pns' ? 'selected' : '' }}>Pegawai
                                    Negeri Sipil (PNS)</option>
                                <option value="ps" {{ $data->pekerjaan_ibu == 'ps' ? 'selected' : '' }}>Pegawai Swasta
                                </option>
                                <option value="guru" {{ $data->pekerjaan_ibu == 'guru' ? 'selected' : '' }}>Guru
                                </option>
                                <option value="tni" {{ $data->pekerjaan_ibu == 'tni' ? 'selected' : '' }}>TNI/POLRI
                                </option>
                                <option value="petani" {{ $data->pekerjaan_ibu == 'petani' ? 'selected' : '' }}>Petani
                                </option>
                                <option value="irt" {{ $data->pekerjaan_ibu == 'irt' ? 'selected' : '' }}>Ibu Rumah
                                    Tangga</option>
                                <option value="wiraswasta" {{ $data->pekerjaan_ibu == 'wiraswasta' ? 'selected' : '' }}>
                                    Wiraswasta</option>
                                <option value="wirausaha" {{ $data->pekerjaan_ibu == 'wirausaha' ? 'selected' : '' }}>
                                    Wirausaha</option>
                            </select>
                            @error('pekerjaan_ibu')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- No HP -->
                        <div class="form-group">
                            <label for="phone" class="form-label">No HP</label>
                            <input type="tel" id="phone" name="phone" value="{{ $data->phone }}"
                                class="form-control" placeholder="Masukkan No HP" required>
                        </div>

                        <!-- Kelas/Jurusan -->
                        <div class="form-group">
                            <label for="kelas" class="form-label">Kelas/Jurusan</label>
                            <select id="kelas" name="kelas" class="form-control" required>
                                <option value="" selected disabled>Kelas/Jurusan</option>
                                @foreach ($kelas as $value)
                                    <option value="{{ $value->id }}"
                                        {{ $data->kelas_id == $value->id ? 'selected' : '' }}>{{ $value->namakelas }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kelas')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Keterangan -->
                        <div class="form-group">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <select id="status" name="status" class="form-control" required>
                                <option value="" disabled selected>Pilih Status</option>
                                <option value="1" {{ $data->status == '1' ? 'selected' : '' }}>Siswa Aktif</option>
                                <option value="0" {{ $data->status == '0' ? 'selected' : '' }}>Siswa Tidak Aktif
                                </option>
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
