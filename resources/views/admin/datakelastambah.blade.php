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

                    <form action="{{ url('admin/panel/datakelassimpan') }}" method="POST">
                        @csrf

                        <!-- Kelas/Jurusan -->
                        <div class="form-group">
                            <label for="kelas" class="form-label">Kelas/Jurusan</label>
                            <input type="text" id="kelas" name="namakelas" class="form-control"
                                placeholder="Contoh: XI RPL 2" required>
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
