@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Data PPDB</h1>
        </div>

        <div class="action-buttons">
            <button class="btn btn-secondary animated delay-2">
                <i class="fas fa-file-export"></i>
                Export Data
            </button>

        </div>

        <div class="action-buttons">
            <button class="btn btn-primary animated delay-1">
                <a href="{{ url('admin/panel/datappdbtambah') }}" style="text-decoration: none; color: white;">
                    <i class="fas fa-plus"></i> Tambah Data PPDB
                </a>
            </button>
        </div>

        <div class="table-container table-responsive">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">
                    <table id="datatable" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Te-ta-La</th>
                                <th>Alamat</th>
                                <th>Jenis Kelamin</th>
                                <th>Agama</th>
                                <th>NIK</th>
                                <th>NISN</th>
                                <th>Asal Sekolah</th>
                                <th>Jurusan</th>
                                <th>Ayah</th>
                                <th>Pekerjaan Ayah</th>
                                <th>Ibu</th>
                                <th>Pekerjaan Ibu</th>
                                <th>No HP</th>
                                <th>KK</th>
                                <th>Akta</th>
                                <th>Ijazah</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $no => $item)
                            <tr>
                                <td>{{ $no + 1 }}</td>
                                <td><img src="{{ asset('/uploads/ppdb/' . $item->foto) }}" width="60"></td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->tempat_lahir }}, {{ $item->tanggal_lahir }}</td>
                                <td>{{ $item->alamat }}</td>
                                <td>{{ $item->jenis_kelamin }}</td>
                                <td>{{ $item->agama }}</td>
                                <td>{{ $item->nik }}</td>
                                <td>{{ $item->nisn }}</td>
                                <td>{{ $item->asal_sekolah }}</td>
                                <td>{{ $item->jurusan }}</td>
                                <td>{{ $item->nama_ayah }}</td>
                                <td>{{ $item->pekerjaan_ayah }}</td>
                                <td>{{ $item->nama_ibu }}</td>
                                <td>{{ $item->pekerjaan_ibu }}</td>
                                <td>{{ $item->no_hp }}</td>
                                <td><a href="{{ asset('/uploads/ppdb/' . $item->kk) }}" target="_blank">Lihat</a></td>
                                <td><a href="{{ asset('/uploads/ppdb/' . $item->akta) }}" target="_blank">Lihat</a></td>
                                <td><a href="{{ asset('/uploads/ppdb/' . $item->ijazah) }}" target="_blank">Lihat</a></td>
                                <td>
                                    <form action="{{ url('admin/panel/datappdbhapus/' . $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </main>
@endsection
