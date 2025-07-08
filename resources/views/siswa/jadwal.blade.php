@extends('layouts.admin')
@section('content')
 <main class="content" id="mainContent">
            <div class="content-header">
                <h1 class="content-title">Jadwal Pelajaran</h1>
            </div>
            
            
            <div class="search-filter-container">
                
                <div class="filter-group animated delay-5">
                    <label for="filter-kelas">Filter:</label>
                    <select id="filter-kelas" >
                        <option value="">Hari</option>
                        <option value="sabtu">Sabtu</option>
                        <option value="Ahad">Ahad</option>
                        <option value="senin">Senin</option>
                        <option value="selasa">Selasa</option>
                        <option value="rabu">Rabu</option>
                        <option value="kamis">Kamis</option>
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
                                    <th>jam</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Guru</th>
                                    <th>waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="animated delay-1">
                                    <td rowspan="9">1</td>
                                    <td rowspan="9">X TBSM</td>
                                    <td rowspan="9">Sabtu</td>
                                </tr>
                                <tr class="animated delay-1">
                                    <td>1</td>
                                    <td>Matematika</td>
                                    <td>Budi Santoso, S.Pd</td>
                                    <td>07:00 - 08:30</td>
                                    
                                </tr>


                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        </main>
@endsection