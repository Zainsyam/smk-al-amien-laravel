@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Halaman Beranda</h1>
        </div>

        <div class="horizontal-scroll">
            <div class="vertical-scroll">


                <div class="section-title">
                    <h2>Berita & Kegiatan</h2>
                </div>

                <button class="btn btn-primary"><a href="A+berita.html" style="text-decoration: none; color: white;"><i
                            class="fas fa-plus"></i> Tambah Berita</a></button>

                <div class="news-container">
                    <!-- Berita 1 -->
                    <div class="news-card">
                        <img src="https://source.unsplash.com/random/600x400/?school,event" alt="Kegiatan Sekolah"
                            class="news-image">
                        <div class="card-actions">
                            <button class="action-btn edit"><a href="A+editberita.html"
                                    style="text-decoration: none; color: white;"><i class="fas fa-edit"></i></a></button>
                            <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                        </div>
                        <div class="news-date">12 Mei 2023</div>
                        <h3 class="news-title">Peringatan Hari Pendidikan Nasional</h3>
                        <p class="news-desc">SMK Al-Amien Tegal menyelenggarakan upacara bendera dalam rangka memperingati
                            Hari Pendidikan Nasional dengan tema "Bergerak Bersama Semarakkan Merdeka Belajar".</p>
                    </div>

                </div>

                <!-- Fasilitas Section -->
                <div class="section-title">
                    <h2>Fasilitas</h2>
                </div>

                <button class="btn btn-primary"><a href="A+fasilitas.html" style="text-decoration: none; color: white;"><i
                            class="fas fa-plus"></i> Tambah Fasilitas</a></button>

                <div class="facilities-container">
                    <!-- Fasilitas 1 -->
                    <div class="facility-card">
                        <img src="https://source.unsplash.com/random/600x400/?classroom" alt="Fasilitas Sekolah"
                            class="facility-image">
                        <div class="card-actions">
                            <!-- <button class="action-btn edit"><i class="fas fa-edit"></i></button> -->
                            <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                        </div>
                        <p class="facility-desc">Ruang kelas ber-AC dengan kapasitas 30 siswa dilengkapi LCD projector dan
                            sound system.</p>
                    </div>


                </div>

                <!-- Tentang Kami Section -->
                <div class="about-container">
                    <div class="section-title">
                        <h2>Tentang Kami</h2>
                    </div>

                    <button class="btn btn-primary" style="margin: 0 auto; display: block;"><a href="A+tentang.html"
                            style="text-decoration: none; color: white;"><i class="fas fa-edit"></i> Edit Tentang
                            Kami</a></button>

                    <p class="about-text">
                        SMK Al-Amien Tegal adalah lembaga pendidikan kejuruan yang berdiri sejak tahun 1998 dengan visi
                        menjadi sekolah kejuruan unggulan yang menghasilkan lulusan kompeten, berakhlak mulia, dan siap
                        kerja.
                        Kami memiliki 4 program kejuruan yaitu Teknik Komputer dan Jaringan (TKJ), Rekayasa Perangkat Lunak
                        (RPL), Multimedia, dan Akuntansi.
                        Dengan fasilitas lengkap dan guru-guru yang berpengalaman, kami berkomitmen untuk memberikan
                        pendidikan terbaik bagi peserta didik.
                    </p>

                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>

                    <div class="section-title">
                        <h2>Kontak Kami</h2>
                    </div>

                    <div class="contact-info">
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-text">
                                <strong>Alamat</strong>
                                Jl. Raya Prenduan No. 123, Tegal, Jawa Tengah
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-text">
                                <strong>Telepon</strong>
                                (0283) 1234567
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-text">
                                <strong>Email</strong>
                                info@smkal-amientegal.sch.id
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="contact-text">
                                <strong>Jam Operasional</strong>
                                Senin-Jumat: 07.00 - 16.00 WIB
                            </div>
                        </div>
                    </div>

                    <div class="section-title">
                        <h2>Lokasi Kami</h2>
                    </div>

                    <div class="map-container">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.225774912567!2d109.12345678901234!3d-6.987654321012345!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwNTknMTUuNiJTIDEwOcKwMDcnMjQuNCJF!5e0!3m2!1sen!2sid!4v1621234567890!5m2!1sen!2sid"
                            allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>

        </div>
        </div>
    </main>
@endsection
