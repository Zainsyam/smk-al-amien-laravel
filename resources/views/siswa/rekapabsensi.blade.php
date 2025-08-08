@extends('layouts.admin')
@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Rekapitulasi Absensi</h1>
        </div>

        <div class="card">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">
                    <div class="table-container">
                        <table id="attendance-table" border="0">
                            <thead>
                                <tr>
                                    <th>NIS</th>
                                    <th>Nama</th>
                                    <th>Kelas/Jurusan</th>
                                    <th>Hadir</th>
                                    <th>Alpa</th>
                                    <th>Izin</th>
                                    <th>Sakit</th>
                                    <th>Pulang</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ $siswa->nis }}</td>
                                    <td>{{ $siswa->name }}</td>
                                    <td>{{ $siswa?->kelas?->namakelas ?? 'No Data' }}</td>
                                    <td class="hadir">{{ $data->total_hadir ?? 0 }}</td>
                                    <td class="alpa">{{ $data->total_alpa ?? 0 }}</td>
                                    <td class="izin">{{ $data->total_izin ?? 0 }}</td>
                                    <td class="sakit">{{ $data->total_sakit ?? 0 }}</td>
                                    <td class="pulang">{{ $data->total_pulang ?? 0 }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>


            </div>
        </div>

    </main>
@endsection
