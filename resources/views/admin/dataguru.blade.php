@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Data Guru</h1>
        </div>

        <div class="action-buttons">
            <a href="{{ url('admin/panel/datagurutambah') }}" style="text-decoration: none; color: white;">
                <button class="btn btn-primary animated delay-1">
                    <i class="fas fa-plus"></i> Tambah Guru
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
                                <th width="50px">No</th>
                                <th>Foto</th>
                                <th>NIG</th>
                                <th>Nama</th>
                                <th>Te-Ta-La</th>
                                <th>Alamat</th>
                                <th>Agama</th>
                                <th>Jenis Kelamin</th>
                                <th>No HP</th>
                                <th width="100px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            @foreach ($key as $row)
                                <tr class="animated delay-1">
                                    <td>{{ $no++ }}</td>
                                    <td>
                                        @if ($row->photo)
                                            <img src="{{ asset('uploads/photo/' . $row->photo) }}" alt="{{ $row->name }}"
                                                width="60">
                                        @else
                                            <img src="https://placehold.co/100" alt="{{ $row->name }}"
                                                class="img-thumbnail" width="100px">
                                        @endif
                                    </td>
                                    <td>{{ $row->nig }}</td>
                                    <td>{{ $row->name }}</td>
                                    <td>
                                        @if ($row->birth_place && $row->birth_date)
                                            {{ $row->birth_place }},
                                            {{ \Carbon\Carbon::parse($row->birth_date)->format('d-m-Y') }}
                                        @endif
                                    </td>
                                    <td>{{ $row->address }}</td>
                                    <td>{{ $row->religion }}</td>
                                    <td>{{ $row->gender }}</td>
                                    <td>{{ $row->phone }}</td>
                                    <td class="action-cell">
                                        <a href="{{ url('admin/panel/dataguruedit/' . $row->id) }}"
                                            class="btn-action btn-edit" title="Edit" style="color: white;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ url('admin/panel/dataguruhapus/' . $row->id) }}" method="POST"
                                            style="display:inline-block;"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
