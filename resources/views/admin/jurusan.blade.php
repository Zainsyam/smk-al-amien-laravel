@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Halaman Jurusan & Ekstrakurikuler</h1>
        </div>

        <div class="horizontal-scroll">
            <div class="vertical-scroll">

                <!-- Jurusan Section -->
                <div class="section-container">
                    <div class="section-header">
                        <h2>Jurusan</h2>
                    </div>

                    <div class="majors-container">
                        <!-- Jurusan 1 -->
                        <div class="major-card">
                            <button class="btn btn-primary major-edit-btn"><a href="A+jurusan.html"
                                    style="text-decoration: none; color: white;"><i class="fas fa-edit"></i> Edit
                                    Jurusan</a></button>
                            <img src="https://source.unsplash.com/random/600x400/?computer,technology" alt="Jurusan TKJ"
                                class="major-image">
                            <h3 class="major-name">Otomotif</h3>
                            <p class="major-desc">
                                Jurusan TKJ mempelajari tentang perakitan, instalasi, perbaikan, dan perawatan komputer,
                                serta pengembangan jaringan komputer. Siswa akan dibekali dengan sertifikasi kompetensi
                                seperti MikroTik dan Cisco untuk meningkatkan daya saing di dunia kerja.
                            </p>
                        </div>

                        <!-- Jurusan 2 -->
                        <div class="major-card">
                            <button class="btn btn-primary major-edit-btn"><a href="A+jurusan.html"
                                    style="text-decoration: none; color: white;"><i class="fas fa-edit"></i> Edit
                                    Jurusan</a></button>
                            <img src="https://source.unsplash.com/random/600x400/?accounting,finance"
                                alt="Jurusan Akuntansi" class="major-image">
                            <h3 class="major-name">Teknik Pengolahan Hasil Pertanian</h3>
                            <p class="major-desc">
                                Jurusan Akuntansi mempersiapkan siswa untuk menguasai siklus akuntansi perusahaan jasa,
                                dagang, dan manufaktur. Siswa akan belajar membuat laporan keuangan, mengoperasikan
                                software akuntansi, dan memahami perpajakan untuk siap bekerja di berbagai sektor bisnis.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Ekstrakurikuler Section -->
                <div class="section-container">
                    <div class="section-header">
                        <h2>Ekstrakurikuler</h2>
                    </div>

                    <button class="btn btn-primary btn-center"><a href="/admin/panel/ekstrakurikulertambah"
                            style="text-decoration: none; color: white;"><i class="fas fa-plus"></i> Tambah
                            Ekstrakurikuler</a></button>

                    <div class="extracurricular-container">
                        <!-- Ekstra 1 -->
                        @foreach ($ekstra as $item)
                            <div class="extracurricular-card">
                                <div class="extracurricular-actions">
                                    <!-- <button class="action-btn edit"><i class="fas fa-edit"></i></button> -->
                                    <form action="{{ url('admin/panel/ekstrakurikulerhapus/' . $item->id) }}" method="POST"
                                        style="display: inline;"
                                        onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                        @csrf
                                        @method('DELETE')

                                        <button class="action-btn delete" type="submit"><i
                                                class="fas fa-trash"></i></button>

                                    </form>

                                </div>
                                <img src=" {{ asset('uploads/ekstrakurikuler/' . $item->gambar) }} " alt="Futsal"
                                    class="extracurricular-image">
                                <h4 class="extracurricular-name"> {{ $item->nama }} </h4>
                                <p class="extracurricular-desc">
                                    {{ $item->keterangan }}
                                </p>
                            </div>
                        @endforeach

                    </div>
                </div>

                <!-- Galeri Section -->
                <div class="section-container">
                    <div class="section-header">
                        <h2>Galeri</h2>
                    </div>

                    <button class="btn btn-primary btn-center"><a href="/admin/panel/galerytambah"
                            style="text-decoration: none; color: white;"><i class="fas fa-plus"></i> Tambah
                            Galeri</a></button>

                    <div class="gallery-container">
                        <!-- Galeri 1 -->
                        @foreach ($galery as $item)
                            <div class="gallery-card">
                                <div class="extracurricular-actions">
                                    <!-- <button class="action-btn edit"><i class="fas fa-edit"></i></button> -->
                                    <form action="{{ url('admin/panel/galeryhapus/' . $item->id) }}" method="POST"
                                        style="display: inline;"
                                        onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                        @csrf
                                        @method('DELETE')

                                        <button class="action-btn delete"><i class="fas fa-trash"></i></button>


                                    </form>
                                </div>

                                <img src="{{ asset('/uploads/galery/'. $item->gambar) }}" alt="Kegiatan Sekolah"
                                    class="gallery-image">
                                <p class="gallery-caption"> {{ $item->judul }} </p>
                            </div>
                        @endforeach
                    </div>
                </div>


            </div>
        </div>
    </main>
@endsection
