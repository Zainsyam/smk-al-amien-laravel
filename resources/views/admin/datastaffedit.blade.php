@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Edit Staff Sekolah </h1>
        </div>

        <div class="form-container">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">

                    <button class="btn btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <a href="{{ url('admin/panel/datastaff') }}" style="text-decoration: none; color: white;">Kembali</a>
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


                    <form id="studentForm" method="post" action="{{ url('admin/panel/datastaffupdate/' . $staff->id) }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('put')

                        <!-- Foto -->
                        <div class="form-group">
                            <label class="form-label">Foto</label>
                            <div class="file-input-container">
                                <input type="file" id="photo" class="file-input" accept="image/*" name="photo">
                                <label for="photo" class="file-input-label">
                                    <i class="fas fa-camera"></i>
                                    <span>Pilih Foto</span>
                                    <span id="fileName" class="file-name">Belum ada file dipilih</span>
                                </label>
                            </div>
                        </div>

                        <!-- NIG -->
                        <div class="form-group">
                            <label for="nig" class="form-label">Nomor Induk Guru (NIG)</label>
                            <input type="number" id="nig" name="nig" class="form-control"
                                placeholder="Masukkan NIG" value="{{ $staff->nig }}" readonly>
                        </div>

                        <!-- Nama -->
                        <div class="form-group">
                            <label for="name" class="form-label">Nama</label>
                            <input type="text" id="name" name="name" class="form-control"
                                placeholder="Masukkan nama lengkap" value="{{ $staff->name }}">
                        </div>

                        <!-- Tempat, Tanggal Lahir -->
                        <div class="form-group">
                            <label for="birthPlace" class="form-label">Te-Ta-La</label>
                            <input type="text" id="birthPlace" name="birth_place" class="form-control"
                                placeholder="Masukkan Tempat" value="{{ $staff->birth_place }}" required>
                            <input type="date" id="birthDate" name="birth_date" class="form-control"
                                value="{{ $staff->birth_date }}" required>
                        </div>

                        <!-- Alamat -->
                        <div class="form-group">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea id="address" name="address" class="form-control" rows="3" placeholder="Masukkan alamat lengkap"
                                required>{{ $staff->address }}</textarea>
                        </div>

                        <!-- Agama -->
                        <div class="form-group">
                            <label for="agama" class="form-label">Agama</label>
                            <input type="text" id="agama" name="religion" class="form-control"
                                placeholder="Masukkan Agama" value="{{ $staff->religion }}" required>
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="form-group">
                            <label for="gender" class="form-label">Jenis Kelamin</label>
                            <select id="gender" name="gender" class="form-control" required>
                                <option value="" disabled selected>Jenis Kelamin</option>
                                <option value="Laki-laki" {{ $staff->gender == 'Laki-laki' ? 'selected' : '' }}>Laki-laki
                                </option>
                                <option value="Perempuan" {{ $staff->gender == 'Perempuan' ? 'selected' : '' }}>Perempuan
                                </option>
                            </select>
                        </div>

                        <!-- Nomor HP -->
                        <div class="form-group">
                            <label for="phone" class="form-label">Nomor HP</label>
                            <input type="tel" id="phone" name="phone" class="form-control"
                                placeholder="Masukkan nomor HP" value="{{ $staff->phone }}" required>
                        </div>

                        <!-- Keterangan / Status -->
                        <div class="form-group">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-control" readonly disabled>
                                <option value="">Pilih Status</option>
                                <option value="Staff TU" {{ $staff->status == 'Staff TU' ? 'selected' : '' }}>Tata
                                    Usaha
                                </option>
                                <option value="Bendahara" {{ $staff->status == 'Bendahara' ? 'selected' : '' }}>Bendahara
                                </option>
                                <option value="Sekretaris" {{ $staff->status == 'Sekretaris' ? 'selected' : '' }}>
                                    Sekretaris</option>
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
