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
                    <form action="{{ url('admin/panel/jadwalpelajaransimpan') }}" method="POST">
                        @csrf

                        <!-- Kelas/Jurusan -->
                        <div class="form-group mb-3">
                            <label for="kelasjurusan" class="form-label">Kelas/Jurusan</label>
                            <input type="text" id="kelasjurusan" name="kelasjurusan" class="form-control"
                                placeholder="Contoh: X TBSM" required>
                        </div>

                        <!-- Hari -->
                        <div class="form-group mb-3">
                            <label for="hari" class="form-label">Hari</label>
                            <select id="hari" name="hari" class="form-control" required>
                                <option value="">Pilih Hari</option>
                                <option value="Senin">Senin</option>
                                <option value="Selasa">Selasa</option>
                                <option value="Rabu">Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jumat">Jumat</option>
                                <option value="Sabtu">Sabtu</option>
                            </select>
                        </div>

                        <!-- Jam -->
                        <div class="form-group mb-3">
                            <label for="jam" class="form-label">Jam</label>
                            <select id="jam" name="jam" class="form-control" required>
                                <option value="">Pilih Jam</option>
                                @for ($i = 1; $i <= 12; $i++)
                                    <option value="Jam {{ $i }}">Jam {{ $i }}</option>
                                @endfor
                            </select>
                        </div>

                        <!-- Mata Pelajaran -->
                        <div class="form-group mb-3">
                            <label for="matapelajaran" class="form-label">Mata Pelajaran</label>
                            <input type="text" id="matapelajaran" name="matapelajaran" class="form-control"
                                placeholder="Masukkan mata pelajaran" required>
                        </div>

                        <!-- Guru -->
                        <div class="form-group mb-3">
                            <label for="guru" class="form-label">Guru</label>
                            <select id="guru" name="guru" class="form-control" required>
                                <option value="">Pilih Guru</option>
                                @foreach ($key as $data)
                                    <option value="{{ $data->name }}">{{ $data->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Waktu -->
                        <div class="form-group mb-4">
                            <label for="waktu" class="form-label">Waktu</label>
                            <input type="text" id="waktu" name="waktu" class="form-control"
                                placeholder="Contoh: 07:00 - 08:30" required>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </main>
@endsection
