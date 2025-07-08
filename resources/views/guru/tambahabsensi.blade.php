@extends('layouts.admin')
@section('content')
<main class="content" id="mainContent">
            <div class="content-header">
                <h1 class="content-title">Absensi Siswa</h1>
                <div class="action-buttons">
            </div>
            </div>  
            
            
            <button class="btn btn-primary animated delay-1">
                    <i class="fas fa-back   "></i>
                    <a href="g-absensiswa.html" style="color: white; text-decoration: none;">Kembali</a>
                </button>
                <br>
            <div class="date-filter-container">
                <div class="filter-group animated delay-5">
                    <label for="filter-kelas">Kelas:</label>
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
                <div class="date-box">
                            <i class="fas fa-calendar"></i>
                            <input type="date" id="search-input" >
                        </div>
                </div>
            
            <div class="table-container">
                <h4 class="kettabel">ABSENSI SISWA</h4>
                <h4 class="kettabel">TAHUN PELAJARAN (Isi Tahun)</h4>
                <h4 class="kettabel">SEMESTER (Isi Ganjil/genap)</h4>
                        <table id="attendance-table">
                            <thead>
                                <tr>
                                    <th>No</th>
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
                                    <td>1</td>
                                    <td>20230001</td>
                                    <td>Ahmad Fauzi</td>
                                    <td>X OT</td>
                                    <td>
                                        <div class="status-container">
                                            <input type="checkbox" class="status-checkbox hadir-checkbox" name="attendance-1">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="status-container">
                                            <input type="checkbox" class="status-checkbox alpa-checkbox" name="attendance-1">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="status-container">
                                            <input type="checkbox" class="status-checkbox izin-checkbox" name="attendance-1">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="status-container">
                                            <input type="checkbox" class="status-checkbox sakit-checkbox" name="attendance-1">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="status-container">
                                            <input type="checkbox" class="status-checkbox pulang-checkbox" name="attendance-1">
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>20230001</td>
                                    <td>Ahmad Fauzi</td>
                                    <td>X OT</td>
                                    <td>
                                        <div class="status-container">
                                            <input type="checkbox" class="status-checkbox hadir-checkbox" name="attendance-1">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="status-container">
                                            <input type="checkbox" class="status-checkbox alpa-checkbox" name="attendance-1">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="status-container">
                                            <input type="checkbox" class="status-checkbox izin-checkbox" name="attendance-1">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="status-container">
                                            <input type="checkbox" class="status-checkbox sakit-checkbox" name="attendance-1">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="status-container">
                                            <input type="checkbox" class="status-checkbox pulang-checkbox" name="attendance-1">
                                        </div>
                                    </td>
                                </tr>
        
                            </tbody>
                        </table>
                    </div>
            
                    <button class="save-btn" id="save-btn">
                        SIMPAN ABSEN
                    </button>

        </main>
@endsection