@extends('layouts.admin')
@section('styles')
    <style>
        :root {
            --primary-dark: #1B5E20;
            --primary-medium: #2E7D32;
            --primary-light: #81C784;
            --primary-extra-light: #E8F5E9;
            --accent-color: #FFD600;
            --text-dark: #212121;
            --text-medium: #424242;
            --text-light: #FAFAFA;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);

            --primary-color: #2ecc71;
            --secondary-color: #27ae60;
            --light-green: #d5f5e3;
            --dark-green: #239b56;
            --white: #ffffff;
            --black: #333333;
            --red: #e74c3c;
            --yellow: #f39c12;
            --blue: #3498db;
            --gray: #ecf0f1;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #F5F5F5;
            color: var(--text-dark);
        }

        /* Header Styles */
        header {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-medium));
            color: var(--text-light);
            padding: 0.8rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: var(--shadow);
            position: relative;
            z-index: 1000;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 2px solid var(--accent-color);
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            font-size: 1rem;
        }

        .user-role {
            font-size: 0.8rem;
            opacity: 0.9;
            font-weight: 300;
        }

        .school-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo {
            width: 50px;
            height: 50px;
            background-color: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 5px;
        }

        .logo img {
            width: 100%;
            height: auto;
        }

        .school-name {
            font-size: 1.2rem;
            font-weight: 700;
        }

        /* Main Content Layout */
        .main-container {
            display: flex;
            flex: 1;
        }

        /* Premium Sidebar/Navbar Styles */
        .sidebar {
            width: 280px;
            background: var(--primary-extra-light);
            color: var(--text-dark);
            transition: var(--transition);
            transform: translateX(0);
            position: relative;
            z-index: 900;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            padding: 1.5rem;
            background-color: rgba(255, 255, 255, 0.5);
            text-align: center;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        .sidebar-title {
            font-size: 1.2rem;
            font-weight: 600;
            letter-spacing: 1px;
            color: var(--primary-dark);
        }

        .nav-menu {
            list-style: none;
            padding: 1rem 0;
            flex: 1;
            overflow-y: auto;
        }

        .nav-item {
            position: relative;
            margin: 0.3rem 1rem;
            border-radius: 8px;
            overflow: hidden;
        }

        .nav-item a {
            display: flex;
            align-items: center;
            padding: 0.9rem 1.5rem;
            color: var(--text-dark);
            text-decoration: none;
            transition: var(--transition);
            position: relative;
            font-weight: 500;
            gap: 1rem;
            background-color: rgba(255, 255, 255, 0.3);
        }

        .nav-item a i {
            width: 24px;
            text-align: center;
            font-size: 1.1rem;
            color: var(--primary-dark);
        }

        .nav-item a:hover {
            background-color: rgba(255, 255, 255, 0.7);
            transform: translateX(5px);
        }

        .nav-item a::after {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 4px;
            height: 100%;
            background-color: var(--accent-color);
            transform: scaleY(0);
            transition: var(--transition);
            transform-origin: bottom;
        }

        .nav-item a:hover::after {
            transform: scaleY(1);
            transform-origin: top;
        }

        .nav-item.active a {
            background-color: white;
        }

        .nav-item.active a::after {
            transform: scaleY(1);
        }

        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.65, 0, 0.35, 1);
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 0 0 8px 8px;
        }

        .submenu.show {
            max-height: 500px;
        }

        .submenu .nav-item {
            margin: 0;
        }

        .submenu .nav-item a {
            padding-left: 3.5rem;
            font-size: 0.9rem;
            font-weight: 400;
            background-color: rgba(255, 255, 255, 0.2);
        }

        .submenu .nav-item a i {
            font-size: 0.9rem;
        }

        .sidebar-footer {
            padding: 1rem;
            text-align: center;
            font-size: 0.8rem;
            opacity: 0.7;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            color: var(--text-dark);
        }

        /* Toggle Button */
        .toggle-btn {
            display: none;
            position: fixed;
            right: 20px;
            top: 20px;
            background: var(--accent-color);
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            z-index: 1000;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .toggle-btn:hover {
            transform: scale(1.1);
        }

        .toggle-btn span {
            display: block;
            width: 24px;
            height: 2px;
            background: var(--text-dark);
            margin: 5px auto;
            transition: var(--transition);
        }

        .toggle-btn.active span:nth-child(1) {
            transform: translateY(7px) rotate(45deg);
        }

        .toggle-btn.active span:nth-child(2) {
            opacity: 0;
        }

        .toggle-btn.active span:nth-child(3) {
            transform: translateY(-7px) rotate(-45deg);
        }

        /* Main Content Styles */
        .content {
            flex: 1;
            padding: 2rem;
            transition: var(--transition);
            background-color: #F9F9F9;
            overflow-x: auto;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #EEE;
        }

        .content-title {
            font-size: 1.8rem;
            color: var(--primary-dark);
            font-weight: 600;
            position: relative;
        }

        .content-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -12px;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-medium), var(--accent-color));
            border-radius: 2px;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            border: none;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
            box-shadow: var(--shadow);
        }

        .btn-primary {
            background-color: var(--primary-medium);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: #E0E0E0;
            color: var(--text-dark);
        }

        .btn-secondary:hover {
            background-color: #BDBDBD;
            transform: translateY(-2px);
        }

        .btn-danger {
            background-color: #F44336;
            color: white;
        }

        .btn-danger:hover {
            background-color: #D32F2F;
            transform: translateY(-2px);
        }

        /* Search and Filter */
        .search-filter-container {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 0.6rem 1.2rem 0.6rem 2.5rem;
            border-radius: 6px;
            border: 1px solid #ddd;
            font-size: 0.9rem;
        }

        .search-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #777;
        }

        .filter-group {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-group label {
            font-size: 0.9rem;
            color: var(--text-medium);
        }

        .filter-group select {
            padding: 0.6rem 1rem;
            border-radius: 6px;
            border: 1px solid #ddd;
            background-color: white;
            font-size: 0.9rem;
            min-width: 150px;
        }

        .horizontal-scroll {
            overflow-x: auto;
            width: 100%;
        }

        .vertical-scroll {
            overflow-y: auto;
            max-height: 500px;
        }

        /* Footer Styles */
        footer {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-medium));
            color: var(--text-light);
            text-align: center;
            padding: 1.2rem;
            font-size: 0.9rem;
            margin-top: auto;
        }

        /* Responsive Styles */
        @media (max-width: 1200px) {
            .sidebar {
                width: 250px;
            }
        }

        @media (max-width: 992px) {
            .sidebar {
                position: fixed;
                height: 100vh;
                transform: translateX(-280px);
                z-index: 950;
            }

            .sidebar.show {
                transform: translateX(0);
                box-shadow: 2px 0 20px rgba(0, 0, 0, 0.2);
            }

            .content {
                margin-left: 0;
            }

            .toggle-btn {
                display: block;
            }

            .school-name {
                display: none;
            }
        }

        @media (max-width: 768px) {
            header {
                padding: 0.8rem 1rem;
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .user-info {
                justify-content: center;
                width: 100%;
            }

            .school-info {
                justify-content: center;
                width: 100%;
            }

            .content {
                padding: 1.5rem;
            }

            .content-title {
                font-size: 1.5rem;
            }

            .action-buttons,
            .search-filter-container {
                flex-direction: column;
                gap: 0.8rem;
            }

            .search-box,
            .filter-group {
                width: 100%;
            }

            .filter-group select {
                width: 100%;
            }

            .attendance-table th,
            .attendance-table td {
                padding: 8px 5px;
                font-size: 12px;
            }
        }

        @media (max-width: 576px) {

            .card {
                padding: 15px;
            }

            .attendance-table th,
            .attendance-table td {
                padding: 6px 3px;
                font-size: 10px;
            }
        }

        /* Animation Styles */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animated {
            animation: fadeInUp 0.6s ease forwards;
            opacity: 0;
        }

        .delay-1 {
            animation-delay: 0.1s;
        }

        .delay-2 {
            animation-delay: 0.2s;
        }

        .delay-3 {
            animation-delay: 0.3s;
        }

        .delay-4 {
            animation-delay: 0.4s;
        }

        .delay-5 {
            animation-delay: 0.5s;
        }

        .ketnilai p {
            color: rgb(73, 71, 71);
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            margin: 4px;
            padding-left: 25px;
        }

        .card {
            background-color: var(--white);
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Attendance Table Styles */
        .attendance-title {
            text-align: center;
            margin-bottom: 20px;
            color: var(--dark-green);
        }

        .table-container {
            overflow-x: auto;
        }

        .attendance-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .attendance-table th,
        .attendance-table td {
            padding: 10px 10px;
            text-align: center;
            border: 1px solid #ddd;
        }

        .attendance-table th {
            background-color: #1B5E20;
            color: var(--white);
            font-weight: 500;
            position: sticky;
            top: 0;
        }

        .attendance-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .attendance-table tr:hover {
            background-color: #f1f1f1;
        }

        .present {
            background-color: #239b56;
        }

        .absent {
            background-color: #fa200c;
        }

        .sick {
            background-color: #a8a8a8;
        }

        .permission {
            background-color: #e2fa09;
        }

        .kettabel {
            text-align: center;
            padding: 3px;
            margin: 2px;
            font-family: Arial, Helvetica, sans-serif;
            font-weight: bolder;
            font-size: 16px;
            color: #1B5E20;
        }
    </style>
@endsection
@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Rekap Absensi Siswa - {{ $bulanList[request('bulan')] ?? '' }}</h1>
        </div>

        <div class="action-buttons">
            <button class="btn btn-primary animated delay-1">
                <a href="{{ url('guru/absensisiswa') }}" style="color: white; text-decoration: none;">Kembali</a>
            </button>
            <button id="cetakAbsensi" class="btn btn-secondary animated delay-2">
                <i class="fas fa-file-export"></i>
                Cetak Absensi
            </button>
        </div>

        <div class="search-filter-container">
            <div class="filter-group animated delay-5">
                <label for="semester"> Semester:</label>
                <select id="semester">
                    <option value="" disabled selected>Semester</option>
                    @foreach ($dataTahunAjaran as $tahunAjaranValue)
                        <option value="{{ $tahunAjaranValue->idtahunajaran }}"
                            {{ $tahunAjaranValue->idtahunajaran == $tahunAjaran->idtahunajaran ? 'selected' : '' }}>
                            {{ $tahunAjaranValue->semester }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group animated delay-5">
                <label for="filter-kelas"> Kelas:</label>
                <select id="filter-kelas">
                    <option value="" selected disabled>Kelas/Jurusan</option>
                    @foreach ($kelas as $value)
                        <option value="{{ $value->id }}" {{ $value->id == request('kelas') ? 'selected' : '' }}>
                            {{ $value->namakelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group animated delay-5">
                <label for="filter-bulan"> Bulan:</label>
                <select id="filter-bulan">
                    <option value="" selected disabled>Bulan</option>
                    @foreach ($bulanList as $key => $bulan)
                        <option value="{{ $key }}" {{ $key == request('bulan') ? 'selected' : '' }}>
                            {{ $bulan }}</option>
                    @endforeach
                </select>
            </div>
        </div>


        <div class="card">

            <div id="custom-header">
                <h4 class="kettabel">REKAP ABSENSI SISWA</h4>
                <h4 class="kettabel">MATA PELAJARAN {{ strtoupper($guru->matapelajaran) }}</h4>
                <h4 class="kettabel">TAHUN PELAJARAN {{ $tahunAjaran->tahun }}</h4>
                <h4 class="kettabel">SEMESTER
                    {{ strtoupper($dataTahunAjaran[request('semester', $tahunAjaran->idtahunajaran)]->semester) }}
                </h4>
            </div>

            <div class="horizontal-scroll">
                <div class="vertical-scroll">

                    <div class="table-container">
                        <table class="attendance-table" id="attendance-table">
                            <thead>
                                <tr>
                                    <th rowspan="2">No</th>
                                    <th rowspan="2">NIS</th>
                                    <th rowspan="2">Nama</th>
                                    <th rowspan="2">Kelas/Jurusan</th>
                                    <th colspan="31">Bulan {{ $bulanList[request('bulan')] ?? '' }}</th>
                                    <th colspan="5">Total</th>
                                </tr>
                                <tr>
                                    @for ($i = 1; $i <= 31; $i++)
                                        <th>{{ $i }}</th>
                                    @endfor
                                    <th>Hadir</th>
                                    <th>Alpa</th>
                                    <th>Sakit</th>
                                    <th>Izin</th>
                                    <th>Pulang</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $index => $siswa)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $siswa->nis }}</td>
                                        <td>{{ $siswa->nama }}</td>
                                        <td>{{ $siswa->kelas }}</td>

                                        @for ($i = 1; $i <= 31; $i++)
                                            @php
                                                $dayKey = str_pad($i, 2, '0', STR_PAD_LEFT);
                                                $absenTanggal = $siswa->tanggal[$dayKey] ?? collect();

                                                if ($absenTanggal->isNotEmpty()) {
                                                    $absen = $absenTanggal->first();
                                                    if ($absen->is_hadir) {
                                                        $status = 'H';
                                                    } elseif ($absen->is_alpa) {
                                                        $status = 'A';
                                                    } elseif ($absen->is_izin) {
                                                        $status = 'I';
                                                    } elseif ($absen->is_sakit) {
                                                        $status = 'S';
                                                    } elseif ($absen->is_pulang) {
                                                        $status = 'P';
                                                    } else {
                                                        $status = '-';
                                                    }
                                                } else {
                                                    $status = '-';
                                                }
                                            @endphp
                                            <td>{{ $status }}</td>
                                        @endfor

                                        <td>{{ $siswa->is_hadir }}</td>
                                        <td>{{ $siswa->is_alpa }}</td>
                                        <td>{{ $siswa->is_sakit }}</td>
                                        <td>{{ $siswa->is_izin }}</td>
                                        <td>{{ $siswa->is_pulang }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterKelas = document.getElementById('filter-kelas');
            const filterSemester = document.getElementById('semester');
            const filterBulan = document.getElementById('filter-bulan');

            function checkAndRedirect() {
                const kelas = filterKelas.value;
                const semester = filterSemester.value;
                const bulan = filterBulan.value;

                if (kelas && semester && bulan) {
                    const params = new URLSearchParams({
                        'kelas': kelas,
                        'semester': semester,
                        'bulan': bulan
                    });

                    window.location.href = `${window.location.pathname}?${params.toString()}`;
                }
            }

            filterKelas.addEventListener('change', checkAndRedirect);
            filterSemester.addEventListener('change', checkAndRedirect);
            filterBulan.addEventListener('change', checkAndRedirect);
        });
    </script>
@endsection
