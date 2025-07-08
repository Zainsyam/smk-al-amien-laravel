@extends('layouts.admin')
@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Input Nilai : (Mata Pelajaran)</h1>
        </div>


        <div class="action-buttons">
            <button class="btn btn-primary animated delay-1">
                <i class="fas fa-plus"></i>
                <a href="g+nilai.html" style="color: white; text-decoration: none;">Input Nilai</a>
            </button>
            <button class="btn btn-secondary animated delay-2">
                <i class="fas fa-file-export"></i>
                Export Nilai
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
            <h4 class="kettabel">NILAI (Mata Pelajaran)</h4>
            <h4 class="kettabel">TAHUN PELAJARAN (Isi Tahun)</h4>
            <h4 class="kettabel">SEMESTER (Isi Ganjil/genap)</h4>
            <div class="horizontal-scroll">
                <div class="vertical-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th width="50px">No</th>
                                <th width="100px">NIS</th>
                                <th>Nama</th>
                                <th width="80px">Kelas/Jurusan</th>
                                <th>NH 1</th>
                                <th>NH 2</th>
                                <th>NH 3</th>
                                <th>NH 4</th>
                                <th>NH 5</th>
                                <th>NH 6</th>
                                <th>NH 7</th>
                                <th>NH 8</th>
                                <th>PTS</th>
                                <th>PAS</th>
                                <th>Total</th>
                                <th width="100px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="animated delay-1">
                                <td>1</td>
                                <td>2023001</td>
                                <td>Ahmad Fauzi</td>
                                <td>XII TPHP 2</td>
                                <td>23</td>
                                <td>56</td>
                                <td>88</td>
                                <td>94</td>
                                <td>76</td>
                                <td>70</td>
                                <td>70</td>
                                <td>70</td>
                                <td>70</td>
                                <td>70</td>
                                <td>90,5</td>
                                <td class="action-cell">
                                    <button class="btn-action btn-edit" title="Edit">
                                        <a href="g+editnilai.html" style="color: white;"><i class="fas fa-edit"></i></a>
                                    </button>
                                </td>
                            </tr>
                            <tr class="animated delay-1">
                                <td>1</td>
                                <td>2023001</td>
                                <td>Ahmad Fauzi</td>
                                <td>XII TPHP 2</td>
                                <td>23</td>
                                <td>56</td>
                                <td>88</td>
                                <td>94</td>
                                <td>76</td>
                                <td>70</td>
                                <td>70</td>
                                <td>70</td>
                                <td>70</td>
                                <td>70</td>
                                <td>90,5</td>
                                <td class="action-cell">
                                    <button class="btn-action btn-edit" title="Edit">
                                        <a href="g+editnilai.html" style="color: white;"><i class="fas fa-edit"></i></a>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
        <div class="ketnilai">
            <p>*NH : Nilai Harian</p>
            <p>*PTS : Penilaian Tengah Semester</p>
            <p>*PAS : Penilaian Akhir Semester</p>
        </div>
    </main>
@endsection
