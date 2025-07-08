@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Tambah Data Kelas</h1>
        </div>

        <div class="form-container">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">

                    <button class="btn btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <a href="{{ url('admin/panel/datakelas') }}" style="text-decoration: none; color: white;">Kembali</a>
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

                    <form action="{{ url('admin/panel/datakelasupdate/'. $data->id) }}" method="POST">
                        @csrf
                        @method('put')
                        <!-- Nama -->
                        <div class="form-group">
                            <label for="nama" class="form-label">Nama Siswa</label>
                            <select name="nama"  id="" class="form-control" required>
                                <option value="">Pilih Siswa</option>
                                @foreach ($siswa as $item)
                                    <option value="{{ $item->nis }}" {{ $data->nis === $item->nis ?  'selected' : ''  }} > {{ $item->name }} </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Kelas/Jurusan -->
                        <div class="form-group">
                            <label for="kelas" class="form-label">Kelas/Jurusan</label>
                            <input type="text" id="kelas" name="kelas" value="{{ $data->kelas }}"  class="form-control"
                                placeholder="Contoh: XI RPL 2" required>
                        </div>

                        <!-- Keterangan -->
                        <div class="form-group">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <input type="text" id="keterangan" name="keterangan" value="{{ $data->keterangan }}"  class="form-control"
                                placeholder="Contoh: Aktif" required>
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
