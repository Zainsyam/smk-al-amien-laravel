@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Data Siswa</h1>
        </div>

        <div class="action-buttons">
            <button class="btn btn-primary animated delay-1">
                <a href="{{ url('admin/panel/datasiswatambah') }}" style="text-decoration: none; color: white;">
                    <i class="fas fa-plus"></i> Tambah Siswa
                </a>
            </button>
        </div>

        <div class="table-container table-responsive">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">
                    <table id="datatable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>NIS</th>
                                <th>NISN</th>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Te-ta-La</th>
                                <th>Alamat</th>
                                <th>Agama</th>
                                <th>Jenis Kelamin</th>
                                <th>Ayah</th>
                                <th>Pekerjaan Ayah</th>
                                <th>Ibu</th>
                                <th>Pekerjaan Ibu</th>
                                <th>No HP</th>
                                <th>Kelas/Jurusan</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($datasiswa as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><img src="{{ asset('uploads/photo/' . $item->photo) }}" width="50"></td>
                                    <td>{{ $item->nis }}</td>
                                    <td>{{ $item->nisn }}</td>
                                    <td>{{ $item->nik }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->birth_place }}, {{ $item->birth_date }}</td>
                                    <td>{{ $item->address }}</td>
                                    <td>{{ $item->religion }}</td>
                                    <td>{{ $item->gender }}</td>
                                    <td>{{ $item->ayah }}</td>
                                    <td>{{ $item->pekerjaan_ayah }}</td>
                                    <td>{{ $item->ibu }}</td>
                                    <td>{{ $item->pekerjaan_ibu }}</td>
                                    <td>{{ $item->phone }}</td>
                                    <td>{{ $item->kelas }}</td>
                                    <td>{{ $item->keterangan }}</td>
                                    <td>
                                        <a href="{{ url('admin/panel/datasiswaedit/' . $item->id) }}"
                                            class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ url('admin/panel/datasiswahapus/' . $item->id) }}" method="POST"
                                            style="display:inline-block;" onsubmit="return confirm('Yakin ingin hapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach

                            <!-- Tambahkan baris dummy lainnya jika diperlukan -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
@endsection
