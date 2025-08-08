@extends('layouts.admin')
@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Jadwal Pelajaran</h1>
        </div>

        <div class="search-filter-container">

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

        <div class="table-wrapper">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">
                    <table border="0">
                        <thead>
                            <tr>
                                <th width="50px">No</th>
                                <th>Kelas/Jurusan</th>
                                <th>Hari</th>
                                <th>Jam</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($data) > 0)
                                <tr class="animated delay-1">
                                    <td rowspan="9">1</td>
                                    <td rowspan="9">{{ strtoupper($siswa->kelas->namakelas ?? '') }}</td>
                                    <td rowspan="9">{{ ucfirst(request('hari')) }}</td>
                                </tr>
                                @foreach ($data as $index => $jadwal)
                                    <tr class="animated delay-1">
                                        <td>{{ $jadwal->jam }}</td>
                                        <td>{{ $jadwal->guru->matapelajaran }}</td>
                                        <td>{{ $jadwal->guru->name }}</td>
                                        <td>{{ $jadwal->waktu }}</td>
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
            const filterHari = document.getElementById('filter-hari');

            function checkAndRedirect() {
                const hari = filterHari.value;

                if (hari) {
                    const params = new URLSearchParams({
                        'hari': hari
                    });

                    window.location.href = `${window.location.pathname}?${params.toString()}`;
                }
            }

            filterHari.addEventListener('change', checkAndRedirect);
        });
    </script>
@endsection
