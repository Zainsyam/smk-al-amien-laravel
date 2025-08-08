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
            <form action="{{ url('admin/panel/jadwalpelajaranhapus') }}" method="POST"
                onclick="confirm('Anda yakin ingin menghapus semua data?')">
                @csrf
                @method('delete')
                <input type="hidden" name="hari" value="{{ request('hari') }}">
                <input type="hidden" name="kelas" value="{{ request('kelas') }}">
                <button type="submit" class="btn btn-danger animated delay-3">
                    <i class="fas fa-trash"></i>
                    Hapus Semua
                </button>
            </form>
        </div>

        <div class="search-filter-container">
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
            <div class="filter-group animated delay-5">
                <label for="filter-hari">Hari:</label>
                <select id="filter-hari">
                    <option value="" disabled selected>Hari</option>
                    <option value="Sabtu" {{ request('hari') == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                    <option value="Ahad" {{ request('hari') == 'Ahad' ? 'selected' : '' }}>Ahad</option>
                    <option value="Senin" {{ request('hari') == 'Senin' ? 'selected' : '' }}>Senin</option>
                    <option value="Selasa" {{ request('hari') == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                    <option value="Rabu" {{ request('hari') == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                    <option value="Kamis" {{ request('hari') == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                </select>
            </div>
        </div>

        <div class="table-container table-responsive">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th width="50px">No</th>
                                <th>Kelas/Jurusan</th>
                                <th>Hari</th>
                                <th>Jam</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru</th>
                                <th>Waktu</th>
                                <th width="100px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($key) > 0)
                                <tr class="animated delay-1">
                                    <td rowspan="9">1</td>
                                    <td rowspan="9">{{ strtoupper($kelas[request('kelas', '')]->namakelas ?? '') }}</td>
                                    <td rowspan="9">{{ ucfirst(request('hari')) }}</td>
                                </tr>
                                @foreach ($key as $item)
                                    <tr>
                                        <td>{{ $item->jam }}</td>
                                        <td>{{ $item->guru->matapelajaran }}</td>
                                        <td>{{ $item->guru->name }}</td>
                                        <td>{{ $item->waktu }}</td>
                                        <td class="action-cell">
                                            <form action="{{ url('admin/panel/jadwalpelajaranhapus', $item->id) }}"
                                                method="POST"
                                                onclick="confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('delete')
                                                <button class="btn-action btn-delete" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterKelas = document.getElementById('filter-kelas');
            const filterHari = document.getElementById('filter-hari');

            function checkAndRedirect() {
                const kelas = filterKelas.value;
                const hari = filterHari.value;

                if (kelas && hari) {
                    const params = new URLSearchParams({
                        'kelas': kelas,
                        'hari': hari
                    });

                    window.location.href = `${window.location.pathname}?${params.toString()}`;
                }
            }

            filterKelas.addEventListener('change', checkAndRedirect);
            filterHari.addEventListener('change', checkAndRedirect);
        });
    </script>
@endsection
