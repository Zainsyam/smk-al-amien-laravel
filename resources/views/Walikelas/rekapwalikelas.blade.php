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
                                    <td>20230001</td>
                                    <td>Ahmad Fauzi</td>
                                    <td>X TBSM</td>
                                    <td class="hadir">2</td>
                                    <td class="alpa">2</td>
                                    <td class="izin">1</td>
                                    <td class="sakit">0</td>
                                    <td class="pulang">0</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                </div>


                    </div>
                    </div>
            
        </main>
@endsection