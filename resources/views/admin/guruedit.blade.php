@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Edit Guru</h1>
        </div>

        <div class="form-container">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">

                    <button class="btn btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <a href="{{ url('admin/panel/guru') }}" style="text-decoration: none; color: white;">Kembali</a>
                    </button>

                    <form action="{{ url('admin/panel/guruupdate/' . $guru->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="nig" class="form-label">Nomor Induk Guru (NIG)</label>
                            <input type="number" id="nig" name="nig" class="form-control"
                                value="{{ old('nig', $guru->nig) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" id="name" name="name" class="form-control"
                                value="{{ old('name', $guru->name) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="mapel" class="form-label">Mata Pelajaran</label>
                            <input type="text" id="mapel" name="mapel" class="form-control"
                                value="{{ old('mapel', $guru->matapelajaran) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username" class="form-control"
                                value="{{ old('username', $guru->username) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Password (opsional)</label>
                            <input type="text" id="password" name="password" class="form-control"
                                placeholder="Biarkan kosong jika tidak ingin mengubah">
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control"
                                value="{{ old('email', $guru->email) }}" required>
                        </div>

                        <button type="submit" class="btn btn-submit">UPDATE</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
