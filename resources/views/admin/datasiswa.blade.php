@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Data Siswa</h1>
        </div>

        <div class="action-buttons">
            <a href="{{ url('admin/panel/datasiswatambah') }}" style="text-decoration: none; color: white;">
                <button class="btn btn-primary animated delay-1">
                    <i class="fas fa-plus"></i> Tambah Siswa
                </button>
            </a>
            <button id="exportExcelFull" class="btn btn-secondary animated delay-2">
                <i class="fas fa-file-export"></i>
                Export Data
            </button>
        </div>

        <div class="table-container table-responsive">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">
                    <table id="dataExcelFull">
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
                                    <td>
                                        @if ($item->photo)
                                            <img src="{{ asset('uploads/photo/' . $item->photo) }}"
                                                alt="{{ $item->name }}" width="50">
                                        @else
                                            <img src="https://placehold.co/100" alt="{{ $item->name }}"
                                                class="img-thumbnail" width="100px">
                                        @endif
                                    </td>
                                    <td>{{ $item->nis }}</td>
                                    <td>{{ $item->nisn }}</td>
                                    <td>{{ $item->nik }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>
                                        @if ($item->birth_place && $item->birth_date)
                                            {{ $item->birth_place }},
                                            {{ \Carbon\Carbon::parse($item->birth_date)->format('d-m-Y') }}
                                        @endif
                                    </td>
                                    <td>{{ $item->address }}</td>
                                    <td>{{ $item->religion }}</td>
                                    <td>{{ $item->gender }}</td>
                                    <td>{{ $item->ayah }}</td>
                                    <td>{{ $item->pekerjaan_ayah }}</td>
                                    <td>{{ $item->ibu }}</td>
                                    <td>{{ $item->pekerjaan_ibu }}</td>
                                    <td>{{ $item->phone }}</td>
                                    <td>{{ $item->kelas?->namakelas ?? '' }}</td>
                                    <td>{{ $item->status ? 'Siswa Aktif' : 'Siswa Tidak Aktif' }}</td>
                                    <td class="action-call">
                                        <a href="{{ url('admin/panel/datasiswaedit/' . $item->id) }}"
                                            style="color: white;">
                                            <button class="btn-action btn-edit" style="margin-bottom: 4px" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </a>
                                        <form action="{{ url('admin/panel/datasiswahapus/' . $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin hapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn-action btn-delete" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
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
