@extends('layouts.admin')
@section('content')
  <main class="content" id="mainContent">
            <div class="content-header">
                <h1 class="content-title">Nilai Siswa</h1>
            </div>

            <div class="search-filter-container">
                <div class="filter-group animated delay-5">
                    <label for="semester"> Semester:</label>
                    <select id="semester">
                        <option value="">Semester</option>
                        <option value="genap">Genap</option>
                        <option value="ganjil">Ganjil</option>
                    </select>
                </div>  
            </div>

                    <div class="table-container">
                        <h4 class="kettabel">NILAI SISWA</h4>
                        <h4 class="kettabel">TAHUN PELAJARAN (Isi Tahun)</h4>
                        <h4 class="kettabel">SEMESTER (Isi Ganjil/genap)</h4>

                        <div class="horizontal-scroll">
                    <div class="vertical-scroll"> 
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NIS</th>
                                    <th>Nama</th>
                                    <th>Kelas/Jurusan</th>
                                    <th>Nilai Pembelajaran</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>20230001</td>
                                    <td>Ahmad Fauzi</td>
                                    <td>X TBSM</td>
                                    <td class="raport">
                                        <a href="wk-cetakraport.html" style="text-decoration: none; color: white;">VIEW</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>20230001</td>
                                    <td>Ahmad Fauzi</td>
                                    <td>X TBSM</td>
                                    <td class="raport">
                                        <a href="wk-cetakraport.html" style="text-decoration: none; color: white;">VIEW</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                </div>


                    </div>
            
        </main>
@endsection