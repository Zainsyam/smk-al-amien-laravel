@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Data Wali Kelas</h1>
        </div>

        <div class="action-buttons">
            <button class="btn btn-primary animated delay-1">
                <a href="{{ url('admin/panel/datawalikelastambah') }}" style="text-decoration: none; color: white;">
                    <i class="fas fa-plus"></i> Tambah Wali Kelas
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
                                <th>NIG</th>
                                <th>Nama</th>
                                <th>Wali Kelas/Jurusan</th>
                                <th>No HP</th>
                                <th width="100px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $item)
                                <tr class="animated delay-1">
                                    <td> {{ $loop->iteration }}</td>
                                    <td> {{ $item->nig }} </td>
                                    <td> {{ $item->name }} </td>
                                    <td> {{ $item->kelas?->namakelas ?? '' }} </td>
                                    <td> {{ $item->guru->phone }} </td>
                                    <td class="action-cell">
                                        <button class="btn-action btn-edit" title="Edit">
                                            <a href="{{ url('admin/panel/datawalikelasedit/' . $item->id) }}"
                                                style="color: white;">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </button>
                                        <form action="{{ url('admin/panel/datawalikelashapus/' . $item->id) }}"
                                            method="POST" style="display: inline;"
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

                            <!-- Tambahkan baris dummy lainnya jika diperlukan -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
@endsection
