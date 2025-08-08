@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Tambah Jadwal Pelajaran</h1>
        </div>

        <div class="form-container">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">

                    <button class="btn btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <a href="{{ url('admin/panel/jadwalpelajaran') }}" style="text-decoration: none; color: white;">
                            Kembali
                        </a>
                    </button>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ url('admin/panel/jadwalpelajaransimpan') }}" method="POST">
                        @csrf

                        <!-- Hari -->
                        <div class="form-group mb-3">
                            <label for="hari" class="form-label">Hari</label>
                            <select id="hari" name="hari" class="form-control" required>
                                <option value="" selected disabled>Pilih Hari</option>
                                <option value="sabtu">Sabtu</option>
                                <option value="ahad">Ahad</option>
                                <option value="senin">Senin</option>
                                <option value="selasa">Selasa</option>
                                <option value="rabu">Rabu</option>
                                <option value="kamis">Kamis</option>
                            </select>
                        </div>

                        <!-- Jam -->
                        <div class="form-group mb-3">
                            <label for="jam" class="form-label">Jam</label>
                            <select id="jam" name="jam" class="form-control" required>
                                <option value="" disabled selected>Pilih Jam</option>
                                @for ($i = 1; $i <= 8; $i++)
                                    <option value="{{ $i }}">Jam ke {{ $i }}</option>
                                @endfor
                            </select>
                        </div>

                        <!-- Kelas/Jurusan -->
                        <div class="form-group mb-3">
                            <label for="kelasjurusan" class="form-label">Kelas/Jurusan</label>
                            <select id="kelasJurusan" class="form-control">
                                <option value="" selected disabled>Kelas/Jurusan</option>
                                @foreach ($kelas as $item)
                                    <option value="{{ $item->id }}">{{ $item->namakelas }}</option>
                                @endforeach
                            </select>

                        </div>

                        <!-- Mata Pelajaran -->
                        <div class="form-group mb-3">
                            <label for="matapelajaran" class="form-label">Mata Pelajaran</label>
                            <select name="matapelajaran" class="form-control" id="matapelajaran">
                                <option value="">Pilih Mapel</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $('#kelasJurusan').on('change', function() {
            var kelasId = $(this).val();
            if (kelasId) {
                $.ajax({
                    url: '/admin/panel/matapelajaran/' + kelasId,
                    type: 'GET',
                    success: function(data) {
                        $('#matapelajaran').html(data);
                    },
                    error: function() {
                        alert('Gagal mengambil data mata pelajaran');
                    }
                });
            }
        });
    </script>
@endsection
