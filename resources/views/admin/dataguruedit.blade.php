@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Edit Data Guru</h1>
        </div>

        <div class="form-container">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">

                    <button class="btn btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <a href="{{ url('admin/panel/dataguru') }}" style="text-decoration: none; color: white;">Kembali</a>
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
                    <form action="{{ url('admin/panel/dataguruupdate/' . $guru->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('put')

                        <!-- Foto -->
                        <div class="form-group">
                            <label class="form-label">Foto</label>

                            <div class="file-input-container">
                                <input type="file" id="photo" class="file-input" accept="image/*" name="photo">
                                <label for="photo" class="file-input-label">
                                    <i class="fas fa-camera"></i>
                                    <span>Pilih Foto</span>

                                    @if ($guru->photo)
                                        <span id="fileName" class="file-name"> {{ $guru->photo }} </span>
                                    @else
                                        <span id="fileName" class="file-name">Belum ada file dipilih</span>
                                    @endif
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
                                value="{{ $guru->nig }}" readonly>
                            @error('nig')
                                <div class="text-danger"><small>{{ $message }}</small></div>
                            @enderror
                        </div>

                        <!-- Nama -->
                        <div class="form-group">
                            <label for="name" class="form-label">Nama</label>
                            <input type="text" id="name" name="name" class="form-control"
                                value="{{ $guru->name }}" readonly>
                            @error('name')
                                <div class="text-danger"><small>{{ $message }}</small></div>
                            @enderror
                        </div>

                        <!-- Tempat, Tanggal Lahir -->
                        <div class="form-group">
                            <label class="form-label">Tempat & Tanggal Lahir</label>
                            <input type="text" name="birth_place" class="form-control mb-2" placeholder="Tempat lahir"
                                value="{{ $guru->birth_place }}" required>
                            <input type="date" name="birth_date" class="form-control" value="{{ $guru->birth_date }}"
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
                            <textarea id="address" name="address" class="form-control" required>{{ $guru->address }}</textarea>
                            @error('address')
                                <div class="text-danger"><small>{{ $message }}</small></div>
                            @enderror
                        </div>

                        <!-- Agama -->
                        <div class="form-group">
                            <label for="religion" class="form-label">Agama</label>
                            <input type="text" id="religion" name="religion" class="form-control"
                                value="{{ $guru->religion }}" required>
                            @error('religion')
                                <div class="text-danger"><small>{{ $message }}</small></div>
                            @enderror
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="form-group">
                            <label for="gender" class="form-label">Jenis Kelamin</label>
                            <select id="gender" name="gender" class="form-control" required>
                                <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" {{ $guru->gender == 'Laki-laki' ? 'selected' : '' }}>Laki-laki
                                </option>
                                <option value="Perempuan" {{ $guru->gender == 'Perempuan' ? 'selected' : '' }}>Perempuan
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
                                value="{{ $guru->phone }}" required>
                            @error('phone')
                                <div class="text-danger"><small>{{ $message }}</small></div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="mapel" class="form-label">Mata Pelajaran</label>
                            <input type="text" id="mapel" name="matapelajaran" class="form-control"
                                value="{{ $guru->matapelajaran }}" placeholder="Masukkan mata pelajaran" required>
                            @error('mapel')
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
    </script>
@endsection
