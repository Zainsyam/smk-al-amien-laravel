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
                        <a href="{{ url('admin/panel/matapelajaransimpan') }}"
                            style="text-decoration: none; color: white;">Kembali</a>
                    </button>

                    <form id="matapelajaranForm" action="{{ url('admin/panel/matapelajaranupdate/' . $matapelajaran->id) }}"
                        method="POST">
                        @method('put')
                        @csrf

                        <!-- Nama Guru -->
                        <div class="form-group">
                            <label for="id" class="form-label">Nama Guru</label>
                            <select id="id" name="guru_id" class="form-control" required>
                                <option value="">Pilih Guru</option>
                                @foreach ($key as $item)
                                    <option value="{{ $item->id }}"
                                        {{ $matapelajaran->guru_id === $item->id ? 'selected' : '' }}>{{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="kelas" class="form-label">Kelas / Jurusan</label>
                            <select name="kelas_id" id="" class="form-control" required>
                                <option value="" disabled selected>-- Pilih Kelas/Jurusan --</option>
                                @foreach ($kelas as $value)
                                    <option value="{{ $value->id }}"
                                        {{ $value->id == $matapelajaran->kelas_id ? 'selected' : '' }}>
                                        {{ $value->namakelas }} </option>
                                @endforeach
                            </select>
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
