@extends('layouts.admin')
@section('content')
<main class="content" id="mainContent">
            <div class="content-header">
                <h1 class="content-title">Input Nilai</h1>
                <div class="action-buttons">
            </div>
            </div>  
            
            
            <button class="btn btn-primary animated delay-1">
                    <i class="fas fa-back   "></i>
                    <a href="g-inputnilai.html" style="color: white; text-decoration: none;">Kembali</a>
                </button>
                <br>
            <div class="date-filter-container">
                <div class="filter-group animated delay-5">
                    <label for="filter-kelas">Filter Kelas:</label>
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
                <div class="filter-group animated delay-5">
                    <label for="filter-kelas">Pilih Nilai:</label>
                    <select id="filter-kelas">
                        <option value="">Nilai</option>
                        <option value="NH1">NH1</option>
                        <option value="NH2">NH2</option>
                        <option value="NH3">NH3</option>
                        <option value="NH4">NH4</option>
                        <option value="NH5">NH5</option>
                        <option value="NH6">NH6</option>
                        <option value="NH7">NH7</option>
                        <option value="NH8">NH8</option>
                        <option value="PTS">PTS</option>
                        <option value="PAS">PAS</option>
                    </select>
                </div>
                </div>
            
                <div class="card fade-in delay-1">
            
            <div class="table-responsive">
                <h4 class="kettabel">TAHUN PELAJARAN (Isi Tahun)</h4>
                <h4 class="kettabel">SEMESTER (Isi Ganjil/genap)</h4>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas/Jurusan</th>
                            <th>Mata Pelajaran</th>
                            <th>Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>2023001</td>
                            <td>Ahmad Fauzi</td>
                            <td>XII APHP </td>
                            <td>Matematika</td>
                            <td><input type="number" class="input-nilai"  placeholder="Nilai"></td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>2023001</td>
                            <td>Ahmad Fauzi</td>
                            <td>XII APHP </td>
                            <td>Matematika</td>
                            <td><input type="number" class="input-nilai"  placeholder="Nilai"></td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>2023001</td>
                            <td>Ahmad Fauzi</td>
                            <td>XII TPHP 2</td>
                            <td>Matematika</td>
                            <td><input type="number" class="input-nilai"  placeholder="Nilai"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

            
                    <button class="save-btn" id="save-btn">
                        SIMPAN NILAI
                    </button>

        </main>
@endsection