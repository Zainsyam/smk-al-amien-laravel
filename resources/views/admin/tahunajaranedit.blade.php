@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Edit Tahun Pelajaran</h1>
        </div>

        <div class="form-container">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">

                    <button class="btn btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <a href="{{ url('admin/panel/tahunpelajaran') }}" style="text-decoration: none; color: white;">Kembali</a>
                    </button>

                    <form id="tahunPelajaranForm" method="POST" action="{{ url('admin/panel/tahunpelajaranupdate/1') }}">
                        @csrf
                        @method('PUT')

                        <!-- Tahun Pelajaran -->
                        <div class="form-group">
                            <label for="tahun" class="form-label">Tahun Pelajaran</label>
                            <input type="text" id="tahun" name="tahun" class="form-control"
                                placeholder="Contoh: 2025/2026" value="2025/2026" required>
                        </div>

                        <!-- Semester -->
                        <div class="form-group">
                            <label for="semester" class="form-label">Semester</label>
                            <select id="semester" name="semester" class="form-control" required>
                                <option value="">Pilih Semester</option>
                                <option value="Ganjil" selected>Ganjil</option>
                                <option value="Genap">Genap</option>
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
