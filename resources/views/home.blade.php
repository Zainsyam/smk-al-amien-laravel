@extends('layouts.home')

@section('content')
    <!-- Hero Section -->
    <section class="hero" id="beranda">
        <div class="hero-content">
            <h1>Selamat Datang di SMK Al-Amien Tegal</h1>
            <p>Mewujudkan generasi muda yang berkarakter, berprestasi, dan berwawasan global</p>
            <a href="#berita" class="btn">Lihat Kegiatan Terbaru</a>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container">
        <!-- Berita Section -->
        <section id="berita" class="news-section">
            <div class="section-title">
                <h2>Berita & Kegiatan</h2>
            </div>

            <div class="news-container">
                <div class="news-card">
                    <img src="https://images.unsplash.com/photo-1588072432836-e10032774350?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1472&q=80"
                        alt="Kegiatan Sekolah" class="news-image">
                    <div class="news-content">
                        <div class="news-date">15 Juni 2023</div>
                        <h3 class="news-title">Peringatan Hari Pendidikan Nasional</h3>
                        <p class="news-excerpt">Siswa-siswi SMK Al-Amien Tegal memeriahkan Hari Pendidikan Nasional
                            dengan berbagai lomba dan pentas seni.</p>
                    </div>
                </div>

                <div class="news-card">
                    <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80"
                        alt="Kegiatan Sekolah" class="news-image">
                    <div class="news-content">
                        <div class="news-date">5 Juni 2023</div>
                        <h3 class="news-title">Workshop Kewirausahaan</h3>
                        <p class="news-excerpt">SMK Al-Amien Tegal mengadakan workshop kewirausahaan untuk mempersiapkan
                            siswa menjadi entrepreneur muda.</p>
                    </div>
                </div>

                <div class="news-card">
                    <img src="https://images.unsplash.com/photo-1541178735493-479c1a27ed24?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1471&q=80"
                        alt="Kegiatan Sekolah" class="news-image">
                    <div class="news-content">
                        <div class="news-date">25 Mei 2023</div>
                        <h3 class="news-title">Juara Lomba Robotik Tingkat Provinsi</h3>
                        <p class="news-excerpt">Tim robotik SMK Al-Amien Tegal meraih juara 1 dalam kompetisi robotik
                            tingkat provinsi Jawa Tengah.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Fasilitas Section -->
        <section id="fasilitas" class="facilities-section">
            <div class="section-title">
                <h2>Fasilitas Sekolah</h2>
            </div>

            <div class="facilities-container">
                <div class="facility-card">
                    <img src="https://images.unsplash.com/photo-1588072432836-e10032774350?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1472&q=80"
                        alt="Laboratorium Komputer" class="facility-image">
                    <div class="facility-name">Laboratorium Komputer</div>
                </div>

                <div class="facility-card">
                    <img src="https://images.unsplash.com/photo-1541178735493-479c1a27ed24?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1471&q=80"
                        alt="Perpustakaan" class="facility-image">
                    <div class="facility-name">Perpustakaan Digital</div>
                </div>

                <div class="facility-card">
                    <img src="https://images.unsplash.com/photo-1571260899304-425eee4c7efc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80"
                        alt="Lapangan Olahraga" class="facility-image">
                    <div class="facility-name">Lapangan Olahraga</div>
                </div>

                <div class="facility-card">
                    <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80"
                        alt="Aula Serbaguna" class="facility-image">
                    <div class="facility-name">Aula Serbaguna</div>
                </div>
            </div>
        </section>
    </main>
@endsection
