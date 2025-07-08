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
                                <tr class="animated delay-1">
                                    <td>1</td>
                                    <td>X Otomotif</td>
                                    <td>Sabtu</td>
                                    <td>1</td>
                                    <td>Matematika</td>
                                    <td>Bambang S.Pd.i</td>
                                    <td>07:00-07:40</td>
                                </tr>
    




                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            </div> 

</main>
@endsection