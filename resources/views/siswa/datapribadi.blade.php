@extends('layouts.admin')
@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Data Pribadi</h1>
        </div>

        <div class="card">
            <h2 class="section-title mb-4">Data Diri Siswa</h2>

            <div class="horizontal-scroll mt-2">
                <div class="vertical-scroll">


                    <div class="student-profile">
                        <img src="https://via.placeholder.com/120x160" alt="Foto Siswa" class="student-photo">

                        <div class="student-details">
                            <div class="detail-row">
                                <div class="detail-label">Nama</div>
                                <div class="detail-value" id="nama-value">Ahmad Fauzi</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">NIS</div>
                                <div class="detail-value" id="nis-value">20230001</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">NISN</div>
                                <div class="detail-value" id="nisn-value">1234567890</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">NIK</div>
                                <div class="detail-value" id="nik-value">1234567890</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">Te-Ta-La</div>
                                <div class="detail-value" id="ttl-value">Tegal, 15 Januari 2007</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">Alamat</div>
                                <div class="detail-value" id="alamat-value">Jl. Merdeka No. 123, Tegal </div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">Jenis Kelamin</div>
                                <div class="detail-value" id="gender-value">Laki-laki</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">Agama</div>
                                <div class="detail-value" id="agama-value">Islam</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">Kelas/Jurusan</div>
                                <div class="detail-value" id="kelas-value">X TBSM</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">Status</div>
                                <div class="detail-value" id="status-value">Siswa Aktif</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">Nama Ayah</div>
                                <div class="detail-value" id="ayah-value">Budi Santoso</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">Pekerjaan Ayah</div>
                                <div class="detail-value" id="kerjaayah-value">Petani</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">Nama Ibu</div>
                                <div class="detail-value" id="ibu-value">Siti Aminah</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">Pekerjaan Ibu</div>
                                <div class="detail-value" id="kerjaibu-value">Ibu Rumah Tangga</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">No. HP</div>
                                <div class="detail-value" id="hp-value">081234567890</div>
                            </div>
                        </div>
                    </div>

                </div>


            </div>
        </div>

    </main>
@endsection
