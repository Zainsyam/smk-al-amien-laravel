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

                    <button class="btn btn-primary btn-center"><a href="{{ url('admin/panel/profilupdate') }}"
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
                        <p class="headmaster-name">{{ $profil->kepala_sekolah }}</p>
                        <p>Kepala SMK Al-Amien Tegal</p>
                    </div>
                </div>

                <!-- Visi & Misi Section -->
                <div class="profile-section">
                    <div class="section-header">
                        <h2>Visi & Misi</h2>
                    </div>

                    <button class="btn btn-primary btn-center"><a href="{{ url('admin/panel/visi') }}"
                            style="text-decoration: none; color: white;"><i class="fas fa-edit"></i> Edit Visi & Misi
                        </a></button>

                    <div class="vision-mission-container">
                        <h3 class="vision-title">Visi Sekolah</h3>
                        <p class="vision-text">
                            "{{ $profil->visi }}"
                        </p>

                        <h3 class="mission-title">Misi Sekolah</h3>
                        <ul class="mission-list">
                            @foreach ($profil->misi as $misi)
                                <li>{{ $misi }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Motto Section -->
                <div class="profile-section">
                    <div class="section-header">
                        <h2>Motto Sekolah</h2>
                    </div>

                    <button class="btn btn-primary btn-center"><a href="{{ url('admin/panel/motto') }}"
                            style="text-decoration: none; color: white;"><i class="fas fa-edit"></i> Edit Motto</a></button>

                    <div class="motto-container">
                        <p class="motto-text">"{{ $profil->motto }}"</p>
                    </div>
                </div>

                <!-- Staff Section -->
                <div class="profile-section">
                    <div class="section-header">
                        <h2>Staff Sekolah</h2>
                    </div>

                    <button class="btn btn-primary"><a href="{{ url('admin/panel/staffsekolah') }}"
                            style="text-decoration: none; color: white;"><i class="fas fa-plus"></i> Tambah
                            Staff</a></button>

                    <div class="staff-container">
                        <!-- Staff 1 -->
                        @foreach ($staffs as $staff)
                            <div class="staff-card">
                                <div class="staff-actions">
                                    <button class="action-btn edit"><a
                                            href="{{ url('admin/panel/staffsekolahedit', $staff->id) }}"
                                            style="color: white;"><i class="fas fa-edit"></i></a></button>
                                    <form action="{{ url('admin/panel/staffsekolahhapus', $staff->id) }}" method="POST"
                                        onclick="confirm('Anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('delete')
                                        <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                                <img src="{{ asset('storage/' . $staff->foto) }}" alt="Staff Sekolah" class="staff-img">
                                <p class="staff-position">{{ $staff->jabatan }}</p>
                                <p class="staff-name">{{ $staff->nama }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </main>
@endsection
