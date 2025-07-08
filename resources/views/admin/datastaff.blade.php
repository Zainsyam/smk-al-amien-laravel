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
        </div>

        <div class="table-container table-responsive">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">
                    <table id="datatable">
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
                                <td> <img src="{{ asset('uploads/foto/'.$item->photo) }}" alt=" {{ $item->photo }}" class="img-thumbnail" width="100px"> </td>
                                <td> {{ $item->nig }} </td>
                                <td> {{ $item->name }} </td>
                                <td> {{ $item->birth_place }}, {{ $item->birth_date }} </td>
                                <td> {{ $item->address }} </td>
                                <td> {{ $item->religion }} </td>
                                <td> {{ $item->gender }} </td>
                                <td> {{ $item->phone }} </td>
                                <td> {{ $item->status }} </td>
                                <td>
                                    <a href="/admin/panel/datastaffedit/{{ $item->id }}" class="btn btn-primary ">Edit</a>
                                    <form action="{{ url('admin/panel/datastaffhapus/' . $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            Hapus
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
