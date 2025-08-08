@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Edit Data Wali Kelas</h1>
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

                    <form id="waliKelasForm" method="post" action="/admin/panel/datawalikelasupdate/{{ $data->id }}'">
                        @method('put')
                        @csrf
                        <!-- Nama -->
                        <div class="form-group">
                            <label for="name" class="form-label">Guru</label>
                            <select name="name" id="" class="form-control">
                                <option value="" disabled selected>-- Pilih Guru --</option>
                                @foreach ($guru as $item)
                                    <option value="{{ $item->id }}" {{ $item->nig == $data->nig ? 'selected' : '' }}>
                                        {{ $item->name }} </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Wali Kelas / Jurusan -->
                        <div class="form-group">
                            <label for="kelas" class="form-label">Wali Kelas / Jurusan</label>
                            <select name="kelas" id="" class="form-control" required>
                                <option value="" disabled selected>-- Pilih Jurusan --</option>
                                @foreach ($kelas as $value)
                                    <option value="{{ $value->id }}"
                                        {{ $value->id == $data->kelas_id ? 'selected' : '' }}>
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

    <script>
        // Tampilkan nama file yang dipilih
        document.getElementById('photo').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'Belum ada file dipilih';
            document.getElementById('fileName').textContent = fileName;
        });
    </script>
@endsection
