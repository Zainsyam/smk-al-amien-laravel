@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Jadwal Pelajaran</h1>
        </div>

        <div class="action-buttons">
            <button class="btn btn-primary animated delay-1">
                <a href="{{ url('admin/panel/jadwalpelajarantambah') }}" style="text-decoration: none; color: white;"><i
                        class="fas fa-plus"></i>
                    Tambah Jadwal</a>
            </button>
            <button class="btn btn-danger animated delay-3">
                <i class="fas fa-trash"></i>
                Hapus Semua
            </button>
        </div>

        <div class="search-filter-container">
            <div class="filter-group animated delay-5">
                <label for="filter-kelas"> Kelas:</label>
                <select id="filter-kelas">
                    <option value="">Kelas/Jurusan</option>
                    @foreach ($mapel as $item)
                        <option value="{{ $item->mapel }}">{{ $item->mapel }}</option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="table-container table-responsive">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">
                    <table id="datatable" class="table table-striped">
                        <thead>
                            <tr>
                                <th width="50px">No</th>
                                <th>Kelas/Jurusan</th>
                                <th>Hari</th>
                                <th>jam</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru</th>
                                <th>Waktu</th>
                                <th width="100px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            @foreach ($key as $item)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td class="kelas">{{ strtoupper($item->kelas) }}</td>
                                <td>{{ $item->hari }}</td>
                                <td>{{ $item->jam }}</td>
                                <td>{{ $item->mapel }}</td>
                                <td>{{ $item->guru }}</td>
                                <td>{{ $item->waktu }}</td>
                                <td>
                                    <a href="/admin/panel/jadwalpelajaranedit/{{ $item->id }}" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="#" class="btn btn-sm btn-danger">Hapus</a>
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
        document.getElementById('filter-kelas').addEventListener('change', function () {
            const selected = this.value.toLowerCase();
            const rows = document.querySelectorAll('table tbody tr');

            rows.forEach(row => {
                const kelas = row.querySelector('.kelas');
                if (!kelas) return;

                const kelasValue = kelas.textContent.trim().toLowerCase();
                if (selected === '' || kelasValue === selected) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>

@endsection
