@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Edit Data Siswa</h1>
        </div>

        <div class="form-container">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">

                    <button class="btn btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <a href="{{ url('admin/panel/siswa') }}" style="text-decoration: none; color: white;">Kembali</a>
                    </button>

                    <form action="{{ url('admin/panel/siswaupdate/' . $siswa->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- NIS -->
                        <div class="form-group">
                            <label for="nis" class="form-label">Nomor Induk Siswa (NIS)</label>
                            <input type="number" id="nis" name="nis" class="form-control"
                                value="{{ old('nis', $siswa->nis) }}" required>
                            @error('nis')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Nama -->
                        <div class="form-group">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" id="name" name="name" class="form-control"
                                value="{{ old('name', $siswa->name) }}" required>
                            @error('name')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Username -->
                        <div class="form-group">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username" class="form-control"
                                value="{{ old('username', $siswa->username) }}" required>
                            @error('username')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="form-group">
                            <label for="password" class="form-label">Password (biarkan kosong jika tidak diubah)</label>
                            <input type="text" id="password" name="password" class="form-control"
                                placeholder="Kosongkan jika tidak ingin mengubah password">
                            @error('password')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control"
                                value="{{ old('email', $siswa->email) }}" required>
                            @error('email')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-submit">UPDATE</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
