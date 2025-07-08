@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Tambah Siswa</h1>
        </div>

        <div class="form-container">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">

                    <button class="btn btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <a href="{{ url('admin/panel/siswa') }}" style="text-decoration: none; color: white;">Kembali</a>
                    </button>

                    <form action="{{ url('admin/panel/siswasimpan') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="nis" class="form-label">Nomor Induk Siswa (NIS)</label>
                            <input type="number" id="nis" name="nis" class="form-control"
                                placeholder="Masukkan NIS" required>
                            @error('nis')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" id="name" name="name" class="form-control"
                                placeholder="Masukkan nama lengkap" required>
                            @error('name')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username" class="form-control"
                                placeholder="Masukkan username" required>
                            @error('username')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <input type="text" id="password" name="password" class="form-control"
                                placeholder="Masukkan password" required>
                            @error('password')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control"
                                placeholder="Masukkan email" required>
                            @error('email')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-submit">SIMPAN</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
