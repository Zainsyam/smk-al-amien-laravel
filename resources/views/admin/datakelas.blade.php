@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Data Kelas</h1>
        </div>

        <div class="action-buttons">
            <button id="exportExcel" class="btn btn-secondary animated delay-2">
                <i class="fas fa-file-export"></i>
                Export Data
            </button>
        </div>

        {{-- <div class="action-buttons">
            <button class="btn btn-primary animated delay-1">
                <a href="{{ url('admin/panel/datakelastambah') }}" style="text-decoration: none; color: white;">
                    <i class="fas fa-plus"></i> Tambah Data Kelas
                </a>
            </button>
        </div> --}}

        <div class="search-filter-container">
            {{-- <div class="search-box animated delay-4">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Cari siswa...">
            </div> --}}

            <div class="filter-group animated delay-5">
                <label for="filter-kelas"> Kelas:</label>
                <select id="filter-kelas">
                    <option value="" disabled selected>Kelas/Jurusan</option>
                    @foreach ($kelas as $value)
                        <option value="{{ $value->id }}" {{ $value->id == request('kelas') ? 'selected' : '' }}>
                            {{ $value->namakelas }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="table-container table-responsive">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">
                    <table id="dataExcel">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama</th>
                                <th>Kelas/Jurusan</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($siswas as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->nis }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->kelas?->namakelas ?? '-' }}</td>
                                    <td>{{ $item->status ? 'Siswa Aktif' : 'Siswa Tidak Aktif' }}</td>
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
