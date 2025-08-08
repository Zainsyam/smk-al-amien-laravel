@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Edit Tahun Pelajaran</h1>
        </div>

        <div class="form-container">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">

                    <a href="{{ url('admin/panel/tahunajaran') }}" style="text-decoration: none; color: white;">
                        <button class="btn btn-back">
                            <i class="fas fa-arrow-left"></i>
                            Kembali
                        </button>
                    </a>

                    <form id="tahunPelajaranForm" method="POST" action="{{ url('admin/panel/tahunajaranupdate') }}">
                        @csrf

                        <!-- Tahun Pelajaran -->
                        <div class="form-group">
                            <label for="tahun" class="form-label">Tahun Pelajaran</label>
                            <input type="text" id="tahun" name="tahun" class="form-control"
                                placeholder="Contoh: 2025/2026" value="{{ $data->tahun }}" required>
                        </div>

                        <!-- Semester -->
                        <div class="form-group">
                            <label for="semester" class="form-label">Semester</label>
                            <select id="semester" name="semester" class="form-control" required>
                                <option value="" disabled selected>Pilih Semester</option>
                                <option value="Ganjil" {{ $data->semester == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                                <option value="Genap" {{ $data->semester == 'Genap' ? 'selected' : '' }}>Genap</option>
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
