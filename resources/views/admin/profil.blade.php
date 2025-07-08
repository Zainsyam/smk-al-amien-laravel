@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Halaman Profil</h1>
        </div>

        <div class="horizontal-scroll">
            <div class="vertical-scroll">


                <!-- Sambutan Section -->
                <div class="profile-section">
                    <div class="section-header">
                        <h2>Sambutan</h2>
                    </div>

                    <button class="btn btn-primary btn-center"><a href="/admin/panel/profilupdate"
                            style="text-decoration: none; color: white;"><i class="fas fa-edit"></i> Edit
                            Sambutan</a></button>

                    <div class="welcome-container">

                        @if ($profil->foto)
                            <img src="{{ asset('uploads/profil/' . $profil->foto) }}" alt="Kepala Sekolah"
                                class="headmaster-img">
                        @else
                            <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Kepala Sekolah"
                                class="headmaster-img">
                        @endif

                        <p class="welcome-message">
                            "{{ $profil->sambutan }}"
                        </p>
                        <p class="headmaster-name">{{$profil->kepala_sekolah}}</p>
                        <p>Kepala SMK Al-Amien Tegal</p>
                    </div>
                </div>

                <!-- Visi & Misi Section -->
                <div class="profile-section">
                    <div class="section-header">
                        <h2>Visi & Misi</h2>
                    </div>

                    <button class="btn btn-primary btn-center"><a href="A+visi.html"
                            style="text-decoration: none; color: white;"><i class="fas fa-edit"></i> Edit Visi & Misi
                        </a></button>

                    <div class="vision-mission-container">
                        <h3 class="vision-title">Visi Sekolah</h3>
                        <p class="vision-text">
                            "Menjadi SMK Unggulan yang menghasilkan lulusan kompeten, berakhlak mulia,
                            berwawasan lingkungan, dan siap bersaing di era global"
                        </p>

                        <h3 class="mission-title">Misi Sekolah</h3>
                        <ul class="mission-list">
                            <li>Menyelenggarakan pendidikan kejuruan yang berkualitas dengan berbasis teknologi informasi
                            </li>
                            <li>Mengembangkan kurikulum yang adaptif terhadap perkembangan industri</li>
                            <li>Menumbuhkan karakter islami melalui pembiasaan nilai-nilai agama dalam kehidupan sehari-hari
                            </li>
                            <li>Meningkatkan kompetensi guru melalui pengembangan profesi berkelanjutan</li>
                            <li>Membangun kerjasama dengan dunia industri dan perguruan tinggi</li>
                            <li>Menciptakan lingkungan sekolah yang bersih, hijau, dan nyaman</li>
                            <li>Mengembangkan jiwa wirausaha peserta didik melalui program kewirausahaan</li>
                        </ul>
                    </div>
                </div>

                <!-- Motto Section -->
                <div class="profile-section">
                    <div class="section-header">
                        <h2>Motto Sekolah</h2>
                    </div>

                    <button class="btn btn-primary btn-center"><a href="A+motto.html"
                            style="text-decoration: none; color: white;"><i class="fas fa-edit"></i> Edit Motto</a></button>

                    <div class="motto-container">
                        <p class="motto-text">"Unggul dalam Prestasi, Berakhlak Mulia, Berakhlak Mulia, Berakhlak Mulia"</p>
                    </div>
                </div>

                <!-- Staff Section -->
                <div class="profile-section">
                    <div class="section-header">
                        <h2>Staff Sekolah</h2>
                    </div>

                    <button class="btn btn-primary"><a href="A+staff.html" style="text-decoration: none; color: white;"><i
                                class="fas fa-plus"></i> Tambah Staff</a></button>

                    <div class="staff-container">
                        <!-- Staff 1 -->
                        <div class="staff-card">
                            <div class="staff-actions">
                                <button class="action-btn edit"><a href="A+editstaff.html" style="color: white;"><i
                                            class="fas fa-edit"></i></a></button>
                                <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                            </div>
                            <img src="https://randomuser.me/api/portraits/men/11.jpg" alt="Staff Sekolah" class="staff-img">
                            <p class="staff-position">Wakil Kepala Sekolah</p>
                            <p class="staff-name">Drs. Bambang Susanto, M.Pd.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>
@endsection
