@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Data Staff Sekolah</h1>
        </div>

        <div class="action-buttons">
            <button class="btn btn-primary animated delay-1">
                <a href="{{ url('admin/panel/datastafftambah') }}" style="text-decoration: none; color: white;">
                    <i class="fas fa-plus"></i> Tambah Staff
                </a>
            </button>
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
                                <th width="50px">No</th>
                                <th>Foto</th>
                                <th>NIG</th>
                                <th>Nama</th>
                                <th>Te-Ta-La</th>
                                <th>Alamat</th>
                                <th>Agama</th>
                                <th>Jenis Kelamin</th>
                                <th>No HP</th>
                                <th>Status</th>
                                <th width="100px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $item)
                                <tr class="animated delay-1">
                                    <td> {{ $loop->iteration }} </td>
                                    <td>
                                        @if ($item->photo)
                                            <img src="{{ asset('uploads/foto/' . $item->photo) }}" alt="{{ $item->name }}"
                                                class="img-thumbnail" width="100px">
                                        @else
                                            <img src="https://placehold.co/100" alt="{{ $item->name }}"
                                                class="img-thumbnail" width="100px">
                                        @endif
                                    </td>
                                    <td> {{ $item->nig }} </td>
                                    <td> {{ $item->name }} </td>
                                    <td>
                                        @if ($item->birth_place && $item->birth_date)
                                            {{ $item->birth_place }},
                                            {{ \Carbon\Carbon::parse($item->birth_date)->format('d-m-Y') }}
                                        @endif
                                    </td>
                                    <td> {{ $item->address }} </td>
                                    <td> {{ $item->religion }} </td>
                                    <td> {{ $item->gender }} </td>
                                    <td> {{ $item->phone }} </td>
                                    <td> {{ $item->status }} </td>
                                    <td>
                                        <button class="btn-action btn-edit" style="margin-bottom: 4px" title="Edit">
                                            <a href="{{ url('admin/panel/datastaffedit/' . $item->id) }}"
                                                style="color: white;">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </button>
                                        <form action="{{ url('admin/panel/datastaffhapus/' . $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action btn-delete" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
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
