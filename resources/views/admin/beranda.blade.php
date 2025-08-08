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

                <a href="{{ url('admin/panel/berita') }}" style="text-decoration: none; color: white;">
                    <button class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Berita</button>
                </a>

                <div class="news-container">
                    <!-- Berita 1 -->
                    @foreach ($beritas as $berita)
                        <div class="news-card">
                            <img src="{{ asset('storage/' . $berita->foto) }}" alt="{{ $berita->judul }}"
                                class="news-image">
                            <div class="card-actions">
                                <button class="action-btn edit"><a href="{{ url('admin/panel/beritaedit', $berita->id) }}"
                                        style="text-decoration: none; color: white;"><i class="fas fa-edit"></i></a>
                                </button>
                                <form action="{{ url('admin/panel/beritahapus', $berita->id) }}" method="POST"
                                    onclick="confirm('Anda yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('delete')
                                    <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                            <div class="news-date">{{ $berita->tanggal->format('d/m/Y') }} | <span>{{ $berita->created_at->diffForHumans() }}</div>
                            <h3 class="news-title">{{ $berita->judul }}</h3>
                            <p class="news-desc">{{ $berita->keterangan }}</p>
                        </div>
                    @endforeach
                </div>

                <!-- Fasilitas Section -->
                <div class="section-title">
                    <h2>Fasilitas</h2>
                </div>

                <button class="btn btn-primary"><a href="{{ url('admin/panel/fasilitas') }}"
                        style="text-decoration: none; color: white;"><i class="fas fa-plus"></i> Tambah
                        Fasilitas</a></button>

                <div class="facilities-container">
                    <!-- Fasilitas 1 -->
                    @foreach ($fasilitases as $fasilitas)
                        <div class="facility-card">
                            <img src="{{ asset('storage/' . $fasilitas->foto) }}" alt="{{ $fasilitas->namafasilitas }}"
                                class="facility-image">
                            <div class="card-actions">
                                <form action="{{ url('admin/panel/fasilitashapus', $fasilitas->id) }}" method="POST"
                                    onclick="confirm('Anda yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('delete')
                                    <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                            <p class="facility-desc">{{ $fasilitas->namafasilitas }}</p>
                        </div>
                    @endforeach
                </div>

                <!-- Tentang Kami Section -->
                <div class="about-container">
                    <div class="section-title">
                        <h2>Tentang Kami</h2>
                    </div>

                    <button class="btn btn-primary" style="margin: 0 auto; display: block;"><a
                            href="{{ url('admin/panel/tentang') }}" style="text-decoration: none; color: white;"><i
                                class="fas fa-edit"></i> Edit Tentang
                            Kami</a></button>

                    <p class="about-text">
                        {{ $tentang ? $tentang->deskripsi : '' }}
                    </p>

                    <div class="social-links">
                        <a href="{{ $tentang ? $tentang->fb : '' }}" class="social-link"><i
                                class="fab fa-facebook-f"></i></a>
                        <a href="{{ $tentang ? $tentang->twitter : '' }}" class="social-link"><i
                                class="fab fa-tiktok"></i></a>
                        <a href="{{ $tentang ? $tentang->instagram : '' }}" class="social-link"><i
                                class="fab fa-instagram"></i></a>
                        <a href="{{ $tentang ? $tentang->youtube : '' }}" class="social-link"><i
                                class="fab fa-youtube"></i></a>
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
                                {{ $tentang ? $tentang->alamat : '' }}
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-text">
                                <strong>Telepon</strong>
                                {{ $tentang ? $tentang->nohp : '' }}
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-text">
                                <strong>Email</strong>
                                {{ $tentang ? $tentang->email : '' }}
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="contact-text">
                                <strong>Jam Operasional</strong>
                                {{ $tentang ? $tentang->waktu : '' }}
                            </div>
                        </div>
                    </div>

                    <div class="section-title">
                        <h2>Lokasi Kami</h2>
                    </div>

                    <div class="map-container">
                        <iframe src="{{ $tentang ? $tentang->gmaps : '' }}" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>

        </div>
        </div>
    </main>
@endsection
