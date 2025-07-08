@extends('layouts.admin')
@section('content')
<main class="content" id="mainContent">
            <div class="content-header">
                <h1 class="content-title">Afektif & Psikomotorik</h1>
            </div>

            <div class="action-buttons">
                <button class="btn btn-primary animated delay-1">
                    <a href="wk-naiveklasif.html" style="color: white; text-decoration: none;">KLASIFIKASI</a>
                </button>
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
                        <h4 class="kettabel">NILAI AFEKTIF DAN PSIKOMOTORIK SISWA</h4>
                        <h4 class="kettabel">TAHUN PELAJARAN (Isi Tahun)</h4>
                        <h4 class="kettabel">SEMESTER (Isi Ganjil/genap)</h4>

                        <div class="horizontal-scroll">
                    <div class="vertical-scroll"> 
                        <table>
                            <thead>
                                <tr>
                                    <th rowspan="2" >No</th>
                                    <th rowspan="2">NIS</th>
                                    <th rowspan="2">Nama</th>
                                    <th rowspan="2">Kelas/Jurusan</th>
                                    <th colspan="3">Afektif</th>
                                    <th colspan="3">Psikomotorik</th>
                                    <!-- <th>Tampil</th> -->
                                </tr>
                                <tr>
                                    <!-- Afektif -->
                                    <th>Baik</th>
                                    <th>Kurang Baik</th>
                                    <th>Buruk</th>

                                    <!-- psikomotorik -->
                                    <th>Baik</th>
                                    <th>Kurang Baik</th>
                                    <th>Buruk</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="animated delay-1">
                                    <td>1</td>
                                    <td>2023001</td>
                                    <td>Ahmad Fauzi</td>
                                    <td>XII APHP </td>
                                <!-- afektif -->
                                    <td class="afektif">9</td>
                                    <td class="afektif">9</td>
                                    <td class="afektif">9</td>
                                <!-- psikomotorik -->
                                    <td class="psikomotorik">10</td>
                                    <td class="psikomotorik">10</td>
                                    <td class="psikomotorik">10</td>
                                </tr>
                                <tr class="animated delay-1">
                                    <td>1</td>
                                    <td>2023001</td>
                                    <td>Ahmad Fauzi</td>
                                    <td>XII APHP </td>
                                <!-- afektif -->
                                    <td class="afektif">9</td>
                                    <td class="afektif">9</td>
                                    <td class="afektif">9</td>
                                <!-- psikomotorik -->
                                    <td class="psikomotorik">10</td>
                                    <td class="psikomotorik">10</td>
                                    <td class="psikomotorik">10</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                </div>


                    </div>
            
        </main>
@endsection