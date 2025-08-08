@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Tambah Data Wali Kelas</h1>
        </div>

        <div class="form-container">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">


                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li class="text-danger">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif


                    <button class="btn btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <a href="{{ url('admin/panel/datawalikelas') }}"
                            style="text-decoration: none; color: white;">Kembali</a>
                    </button>

                    <form id="waliKelasForm" method="post" action="/admin/panel/datawalikelassimpan">
                        @csrf
                        <!-- Nama -->
                        <div class="form-group">
                            <label for="name" class="form-label">Nama</label>
                            <select name="name" id="" class="form-control">
                                <option value="">-- Pilih Guru --</option>
                                @foreach ($guru as $item)
                                    <option value="{{ $item->id }}"> {{ $item->name }} </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Wali Kelas / Jurusan -->
                        <div class="form-group">
                            <label for="kelas" class="form-label">Wali Kelas / Jurusan</label>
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

                        <div class="form-group">
                            <label for="username" class="form-label">Username</label>
                            <input value="{{ old('username') }}" type="text" id="username" name="username"
                                class="form-control" placeholder="Masukkan username" required>
                            @error('username')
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
        // Tampilkan nama file yang dipilih
        document.getElementById('photo').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'Belum ada file dipilih';
            document.getElementById('fileName').textContent = fileName;
        });
    </script>
@endsection
