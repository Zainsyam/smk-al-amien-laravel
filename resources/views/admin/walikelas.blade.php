@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Data Wali Kelas</h1>
        </div>

        <div class="action-buttons">
            {{-- <button class="btn btn-primary animated delay-1">
                <a href="{{ url('admin/panel/datawalikelastambah') }}" style="text-decoration: none; color: white;">
                    <i class="fas fa-plus"></i> Tambah Wali Kelas
                </a>
            </button> --}}
            <button id="exportExcelFull" class="btn btn-secondary animated delay-2">
                <i class="fas fa-file-export"></i>
                Export Data
            </button>
        </div>

        <div class="search-filter-container">
            {{-- <div class="search-box animated delay-4">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Cari user...">
                </div> --}}

            <div class="filter-group animated delay-5">
                <label for="filter-kelas"> Kelas:</label>
                <select id="filter-kelas">
                    <option value="" disabled selected>Kelas/Jurusan</option>
                    @foreach ($dataKelas as $value)
                        <option value="{{ $value->id }}" {{ $value->id == request('kelas') ? 'selected' : '' }}>
                            {{ $value->namakelas }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="table-container table-responsive">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">
                    <table id="dataExcelFull">
                        <thead>
                            <tr>
                                <th width="50px">No</th>
                                <th>NIG</th>
                                <th>Nama</th>
                                <th>Wali Kelas / Jurusan</th>
                                <th>Username</th>
                                <th>Password</th>
                                <th width="100px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($walikelas as $key => $value)
                                <tr class="animated delay-1">
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $value->nig }}</td>
                                    <td>{{ $value->name }}</td>
                                    <td>{{ $value->kelas?->namakelas ?? '' }}</td>
                                    <td>{{ $value->user->username }}</td>
                                    <td>{{ $value->user->password_plain }}</td>
                                    <td class="action-cell">
                                        <button class="btn-action btn-edit" title="Edit">
                                            <a href="{{ url('admin/panel/walikelasedit/' . $value->id) }}"
                                                style="color: white;">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </button>
                                        {{-- <form action="{{ url('admin/panel/walikelashapus/' . $value->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action btn-delete" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form> --}}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterKelas = document.getElementById('filter-kelas');

            function checkAndRedirect() {
                const kelas = filterKelas.value;

                if (kelas) {
                    const params = new URLSearchParams({
                        'kelas': kelas,
                    });

                    window.location.href = `${window.location.pathname}?${params.toString()}`;
                }
            }

            filterKelas.addEventListener('change', checkAndRedirect);
        });
    </script>
@endsection
