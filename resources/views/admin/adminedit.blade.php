@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Edit User Admin</h1>
        </div>

        <div class="form-container">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">

                    <button class="btn btn-back"><i class="fas fa-arrow-left"></i>
                        <a href="{{ url('admin/panel/admin') }}" style="text-decoration: none; color: white;">Kembali</a>
                    </button>

                    <form action="{{ url('admin/panel/adminupdate/' . $admin->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="nig" class="form-label">Nomor Induk Pegawai (NIG)</label>
                            <input type="number" id="nig" name="nig" class="form-control"
                                value="{{ old('nig', $admin->nig) }}" required>
                            @error('nig')
                                <span>
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="name" class="form-label">Nama</label>
                            <input type="text" id="name" name="name" class="form-control"
                                value="{{ old('name', $admin->name) }}" required>
                            @error('name')
                                <span>
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control"
                                value="{{ old('email', $admin->email) }}" required>
                            @error('email')
                                <span>
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" class="form-control" name="status" required>
                                <option value="">Status</option>
                                <option value="Tata-Usaha" {{ $admin->status == 'Tata-Usaha' ? 'selected' : '' }}>Tata Usaha
                                </option>
                                <option value="Bendahara" {{ $admin->status == 'Bendahara' ? 'selected' : '' }}>Bendahara
                                </option>
                                <option value="Sekretaris" {{ $admin->status == 'Sekretaris' ? 'selected' : '' }}>
                                    Sekretaris
                                </option>
                            </select>
                            @error('status')
                                <span>
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username" class="form-control"
                                value="{{ old('username', $admin->username) }}" required>
                            @error('username')
                                <span>
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Password (Opsional)</label>
                            <input type="text" id="password" name="password" class="form-control"
                                placeholder="Kosongkan jika tidak diubah">
                            @error('password')
                                <span>
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-submit">UPDATE</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
