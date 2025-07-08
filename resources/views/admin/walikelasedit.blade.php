@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Edit Wali Kelas</h1>
        </div>

        <div class="form-container">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">

                    <button class="btn btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <a href="{{ url('admin/panel/walikelas') }}" style="text-decoration: none; color: white;">Kembali</a>
                    </button>

                    <form action="{{ url('admin/panel/walikelasupdate/' . $walikelas->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- NIG -->
                        <div class="form-group">
                            <label for="nig" class="form-label">Nomor Induk Guru (NIG)</label>
                            <input type="number" id="nig" name="nig" class="form-control"
                                value="{{ $walikelas->nig }}" required>
                            @error('nig')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Nama -->
                        <div class="form-group">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" id="name" name="name" class="form-control"
                                value="{{ $walikelas->name }}" required>
                            @error('name')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Username -->
                        <div class="form-group">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username" class="form-control"
                                value="{{ $walikelas->username }}" required>
                            @error('username')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Password (optional) -->
                        <div class="form-group">
                            <label for="password" class="form-label">Password Baru (Kosongkan jika tidak diubah)</label>
                            <input type="text" id="password" name="password" class="form-control"
                                placeholder="Masukkan password baru">
                            @error('password')
                                <span><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control"
                                value="{{ $walikelas->email }}" required>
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
