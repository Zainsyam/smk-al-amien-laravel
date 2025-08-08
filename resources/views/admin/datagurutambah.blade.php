@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Tambah Data Guru</h1>
        </div>

        <div class="form-container">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">

                    <button class="btn btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <a href="{{ url('admin/panel/dataguru') }}" style="text-decoration: none; color: white;">Kembali</a>
                    </button>

                    <form action="{{ url('admin/panel/datagurusimpan') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Foto -->
                        <div class="form-group">
                            <label class="form-label">Foto</label>

                            <div class="file-input-container">
                                <input type="file" id="photo" class="file-input" accept="image/*" name="photo">
                                <label for="photo" class="file-input-label">
                                    <i class="fas fa-camera"></i>
                                    <span>Pilih Foto</span>
                                    <span id="fileName" class="file-name">Belum ada file dipilih</span>
                                </label>
                            </div>
                            @error('photo')
                                <div class="text-danger"><small>{{ $message }}</small></div>
                            @enderror
                        </div>

                        <!-- NIG -->
                        <div class="form-group">
                            <label for="nig" class="form-label">NIG</label>
                            <input type="number" id="nig" name="nig" class="form-control"
                                value="{{ old('nig') }}" required>
                            @error('nig')
                                <div class="text-danger"><small>{{ $message }}</small></div>
                            @enderror
                        </div>

                        <!-- Nama -->
                        <div class="form-group">
                            <label for="name" class="form-label">Nama</label>
                            <input type="text" id="name" name="name" class="form-control"
                                value="{{ old('name') }}" required>
                            @error('name')
                                <div class="text-danger"><small>{{ $message }}</small></div>
                            @enderror
                        </div>

                        <!-- Tempat, Tanggal Lahir -->
                        <div class="form-group">
                            <label class="form-label">Tempat & Tanggal Lahir</label>
                            <input type="text" name="birth_place" class="form-control mb-2" placeholder="Tempat lahir"
                                value="{{ old('birth_place') }}" required>
                            <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}"
                                required>
                            @error('birth_place')
                                <div class="text-danger"><small>{{ $message }}</small></div>
                            @enderror
                            @error('birth_date')
                                <div class="text-danger"><small>{{ $message }}</small></div>
                            @enderror
                        </div>

                        <!-- Alamat -->
                        <div class="form-group">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea id="address" name="address" class="form-control" required>{{ old('address') }}</textarea>
                            @error('address')
                                <div class="text-danger"><small>{{ $message }}</small></div>
                            @enderror
                        </div>

                        <!-- Agama -->
                        <div class="form-group">
                            <label for="religion" class="form-label">Agama</label>
                            <input type="text" id="religion" name="religion" class="form-control"
                                value="{{ old('religion') }}" required>
                            @error('religion')
                                <div class="text-danger"><small>{{ $message }}</small></div>
                            @enderror
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="form-group">
                            <label for="gender" class="form-label">Jenis Kelamin</label>
                            <select id="gender" name="gender" class="form-control" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" {{ old('gender') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki
                                </option>
                                <option value="Perempuan" {{ old('gender') == 'Perempuan' ? 'selected' : '' }}>Perempuan
                                </option>
                            </select>
                            @error('gender')
                                <div class="text-danger"><small>{{ $message }}</small></div>
                            @enderror
                        </div>

                        <!-- Nomor HP -->
                        <div class="form-group">
                            <label for="phone" class="form-label">Nomor HP</label>
                            <input type="text" id="phone" name="phone" class="form-control"
                                value="{{ old('phone') }}" required>
                            @error('phone')
                                <div class="text-danger"><small>{{ $message }}</small></div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="mapel" class="form-label">Mata Pelajaran</label>
                            <input type="text" id="mapel" name="matapelajaran" class="form-control"
                                placeholder="Masukkan mata pelajaran" required>
                            @error('matapelajaran')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username" class="form-control"
                                placeholder="Masukkan username" required>
                            @error('username')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">SIMPAN</button>
                    </form>

                </div>
            </div>
        </div>
    </main>

    <script>
        // Tampilkan nama file yang dipilih
        document.getElementById('photo').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'Belum ada file dipilih';
            document.getElementById('fileName').textContent = fileName;
        });

        const nameInput = document.getElementById('name');
        const usernameInput = document.getElementById('username');

        nameInput.addEventListener('input', function() {
            const nameValue = nameInput.value;
            const username = nameValue.toLowerCase().replace(/\s+/g, '');
            usernameInput.value = username;
        });
    </script>
@endsection
