@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Jadwal Mengajar</h1>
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
                                <th>jam</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $index => $jadwal)
                                <tr class="animated delay-1">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $jadwal->kelas->namakelas }}</td>
                                    <td>{{ $jadwal->hari }}</td>
                                    <td>{{ $jadwal->jam }}</td>
                                    <td>{{ $guru->matapelajaran }}</td>
                                    <td>{{ $guru->name }}</td>
                                    <td>{{ $jadwal->waktu }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        </div>

    </main>
@endsection
