@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title"> User Admin</h1>
        </div>

        <div class="action-buttons">
            <button class="btn btn-primary animated delay-1">
                <a href="{{ url('admin/panel/admintambah') }}" style="text-decoration: none; color: white;"><i
                        class="fas fa-plus"></i>
                    Tambah User</a>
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
                                <th>Status</th>
                                <th>Username</th>
                                <th width="100px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($admin as $key => $value)
                                <tr class="animated delay-1">
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $value->nig }}</td>
                                    <td>{{ $value->name }}</td>
                                    <td class="status-active">{{ $value->status }}</td>
                                    <td>{{ $value->username }}</td>
                                    <td class="action-cell">
                                        <button class="btn-action btn-edit" title="Edit">
                                            <a href="{{ url('admin/panel/adminedit/' . $value->id) }}" style="color: white;"><i
                                                    class="fas fa-edit"></i></a>
                                        </button>
                                        <form action="{{ url('admin/panel/adminhapus/' . $value->id) }}" method="POST">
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
