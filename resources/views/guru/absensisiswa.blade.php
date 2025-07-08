@extends('layouts.admin')
@section('content')
 <main class="content" id="mainContent">
            <div class="content-header">
                <h1 class="content-title"> <?= $title  ?></h1>
            </div>  
            
            <div class="action-buttons">
                <button class="btn btn-primary animated delay-1">
                    <i class="fas fa-plus"></i>
                    <a href="g+absen.html" style="color: white; text-decoration: none;">Absen</a>
                </button>
                <button class="btn btn-primary animated delay-1">
                    <i class="fas fa-earth"></i>
                    <a href="g+tampilabsensi.html" style="color: white; text-decoration: none;">Rekap Absensi Bulan</a>
                </button>
                <button class="btn btn-secondary animated delay-2">
                    <i class="fas fa-file-export"></i>
                    Cetak Absensi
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
                <div class="filter-group animated delay-5">
                    <label for="filter-kelas"> Kelas:</label>
                    <select id="filter-kelas">
                        <option value="">Kelas/Jurusan</option>
                        <option value="xtbsm">X TBSM</option>
                        <option value="xitbsm">XI TBSM</option>
                        <option value="xiitbsm">XII TBSM</option>
                        <option value="xaphp">X APHP</option>
                        <option value="xiaphp">XI APHP</option>
                        <option value="xiiaphp">XII APHP</option>
                    </select>
                </div>
            </div>
            
            <div class="table-wrapper">
                <h4 class="kettabel">ABSENSI SISWA</h4>
                <h4 class="kettabel">MATA PELAJARAN (Sesuai Mapel Guru)</h4>
                <h4 class="kettabel">TAHUN PELAJARAN (Isi Tahun)</h4>
                <h4 class="kettabel">SEMESTER (Isi Ganjil/genap)</h4>
                <div class="horizontal-scroll">
                    <div class="vertical-scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th >NIS</th>
                                    <th>Nama</th>
                                    <th >Kelas/Jurusan</th>
                                    <th>Hadir</th>
                                    <th>Alpa</th>
                                    <th>Izin</th>
                                    <th>Sakit</th>
                                    <th>Pulang</th>
                                    <th >Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="animated delay-1">
                                    <td>1</td>
                                    <td>2023001</td>
                                    <td>Ahmad Fauzi</td>
                                    <td>XII TPHP 2</td>
                                    <td class="hadir">5</td>
                                    <td class="alpa">5</td>
                                    <td class="izin">5</td>
                                    <td class="sakit">9</td>
                                    <td class="pulang">0</td>
                                    <td class="action-cell">
                                        <button class="btn-action btn-edit" title="Edit">
                                            <a href="g+editabsen.html" style="color: white;"><i class="fas fa-edit"></i></a>
                                        </button>
                                    </td>
                                </tr>
                                <tr class="animated delay-1">
                                    <td>1</td>
                                    <td>2023001</td>
                                    <td>Ahmad Fauzi</td>
                                    <td>XII TPHP 2</td>
                                    <td class="hadir">5</td>
                                    <td class="alpa">5</td>
                                    <td class="izin">5</td>
                                    <td class="sakit">9</td>
                                    <td class="pulang">0</td>
                                    <td class="action-cell">
                                        <button class="btn-action btn-edit" title="Edit">
                                            <a href="g+editabsen.html" style="color: white;"><i class="fas fa-edit"></i></a>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        
                    </div>
        </main>
@endsection