@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Tambah Mata Pelajaran</h1>
        </div>

        <div class="form-container">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">

                    <button class="btn btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <a href="{{ url('admin/panel/matapelajaransimpan') }}" style="text-decoration: none; color: white;">Kembali</a>
                    </button>

                    <form id="matapelajaranForm" action="{{ url('admin/panel/matapelajaranupdate/'. $matapelajaran->id) }}" method="POST">
                        @method('put')
                        @csrf

                        <!-- Nama Guru -->
                        <div class="form-group">
                            <label for="nig" class="form-label">Nama Guru</label>
                            <select id="nig" name="nig" class="form-control" required>
                                <option value="">Pilih Guru</option>
                                @foreach ($key as $item)
                                    <option value="{{ $item->nig }}" {{ $matapelajaran->nig === $item->nig ? 'selected' : '' }} >{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Mata Pelajaran -->
                        <div class="form-group">
                            <label for="mapel" class="form-label">Mata Pelajaran</label>
                            <input type="text" id="mapel" name="mapel" value="{{ $matapelajaran->mapel }}" class="form-control" placeholder="Masukkan Mata Pelajaran" required>
                        </div>

                        <!-- Kelas -->
                        <div class="form-group">
                            <label for="kelas" class="form-label">Kelas/Jurusan</label>
                            <input type="text" id="kelas" name="kelas" value="{{ $matapelajaran->kelas }}" class="form-control" placeholder="Contoh: X TBSM" required>
                        </div>

                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-save"></i> SIMPAN
                        </button>
                    </form>


                </div>
            </div>
        </div>
    </main>
@endsection
