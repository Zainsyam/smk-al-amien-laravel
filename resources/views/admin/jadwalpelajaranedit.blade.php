@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Tambah Jadwal Pelajaran</h1>
        </div>

        <div class="form-container">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">

                    <button class="btn btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <a href="{{ url('admin/panel/jadwalpelajaran') }}" style="text-decoration: none; color: white;">
                            Kembali
                        </a>
                    </button>
                    <form action="{{ url('admin/panel/jadwalpelajaranupdate/' . $data->id) }}" method="POST">
                        @csrf
                        @method('put')

                        <!-- Kelas/Jurusan -->
                        <div class="form-group mb-3">
                            <label for="kelasjurusan" class="form-label">Kelas/Jurusan</label>
                            <select name="kelasJurusan" id="" class="form-control">
                                <option value="">Kelas/Jurusan</option>
                                @foreach ($kelas as $item)
                                    <option value="{{ $item->id }}"
                                        {{ $item->kelas === $data->kelasjurusan ? 'selected' : '' }}>{{ $item->kelas }}
                                    </option>
                                @endforeach
                            </select>

                        </div>

                        <!-- Hari -->
                        <div class="form-group mb-3">
                            <label for="hari" class="form-label">Hari</label>
                            <select id="hari" name="hari" class="form-control" required>
                                <option value="">Pilih Hari</option>
                                <option value="Senin" {{ $data->hari === 'Senin' ? 'selected' : '' }}>Senin</option>
                                <option value="Selasa" {{ $data->hari === 'Selasa' ? 'selected' : '' }}>Selasa</option>
                                <option value="Rabu" {{ $data->hari === 'Rabu' ? 'selected' : '' }}>Rabu</option>
                                <option value="Kamis" {{ $data->hari === 'Kamis' ? 'selected' : '' }}>Kamis</option>
                                <option value="Jumat" {{ $data->hari === 'Jumat' ? 'selected' : '' }}>Jumat</option>
                                <option value="Sabtu" {{ $data->hari === 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                            </select>
                        </div>

                        <!-- Jam -->
                        <div class="form-group mb-3">
                            <label for="jam" class="form-label">Jam</label>
                            <select id="jam" name="jam" class="form-control" required>
                                <option value="">Pilih Jam</option>
                                @for ($i = 1; $i <= 12; $i++)
                                    @php
                                        $jamValue = 'Jam ' . $i;
                                    @endphp
                                    <option value="{{ $jamValue }}"
                                        {{ isset($data) && $data->jam == $jamValue ? 'selected' : '' }}>
                                        {{ $jamValue }}
                                    </option>
                                @endfor
                            </select>
                        </div>


                        <!-- Mata Pelajaran -->
                        <div class="form-group mb-3">
                            <label for="matapelajaran" class="form-label">Mata Pelajaran  </label>
                            <select name="matapelajaran" class="form-control" id="" required>
                                <option value="">Pilih Mapel</option>
                                @foreach ($key as $item)
                                    <option value="{{ $item->id }}" {{ $data->matapelajaran == $item->id ? 'selected' : '' }} >{{ $item->mapel }}</option>
                                @endforeach
                            </select>


                        </div>



                        <!-- Waktu -->
                        <div class="form-group mb-4">
                            <label for="waktu" class="form-label">Waktu</label>
                            <input type="text" id="waktu" name="waktu" class="form-control"
                                placeholder="Contoh: 07:00 - 08:30" required value="{{ $data->waktu }}">
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </main>
@endsection
