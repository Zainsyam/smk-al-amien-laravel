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

            --primary-color: #4CAF50;
            --light-green: #E8F5E9;
            --dark-green: #2E7D32;
            --white: #FFFFFF;
            --black: #333333;
            --gray: #757575;
            --light-gray: #F5F5F5;
            --red: #F44336;
            --yellow: #FFEB3B;
            --gray-bg: #E0E0E0;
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

            .card {
                padding: 20px;
            }

            th,
            td {
                padding: 8px 10px;
                font-size: 14px;
            }

            .table-controls {
                flex-direction: column;
            }

        }

        @media (max-width: 480px) {
            .section-title {
                font-size: 18px;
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


        .horizontal-scroll {
            overflow-x: auto;
            width: 100%;
        }

        .vertical-scroll {
            overflow-y: auto;
            max-height: 500px;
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

        .section-title {
            font-size: 20px;
            margin: 0 0 20px 0;
            color: var(--primary-color);
            padding-bottom: 10px;
            border-bottom: 2px dashed var(--light-green);
            text-align: center;
            position: relative;
        }

        .section-title::after {
            content: "";
            position: absolute;
            bottom: -2px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 2px;
            background-color: var(--primary-color);
        }

        /* Table Styles */
        .table-container {
            overflow-x: auto;
            margin-top: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: var(--white);
        }

        th,
        td {
            padding: 11px 15px;
            text-align: center;
            border-bottom: 1px solid var(--light-gray);
            border: 1px solid white;
        }

        th {
            background-color: #1B5E20;
            color: white;
            font-weight: 500;
            position: sticky;
            top: 0;
        }

        tr:hover {
            background-color: var(--light-green);
        }

        .raport {
            background-color: rgb(0, 92, 5);
            text-align: center;
            font-weight: bold;
            border-radius: 19px;
        }

        .afektif {
            text-align: center;
            font-weight: bold;
        }

        .psikomotorik {
            text-align: center;
            font-weight: bold;
        }

        /* Search and Filter */
        .search-filter-container {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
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

        .afek {
            font-weight: bolder;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.6rem 1rem;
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
    </style>
@endsection
@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Afektif & Psikomotorik</h1>
        </div>

        <div class="action-buttons">
            <button class="btn btn-primary animated delay-1">
                <a href="{{ url('walikelas/afektifpsikomotorik/klasifikasi') }}"
                    style="color: white; text-decoration: none;">KLASIFIKASI</a>
            </button>
        </div>

        <div class="search-filter-container">
            <div class="filter-group animated delay-5">
                <label for="semester"> Semester:</label>
                <select id="semester">
                    <option value="" disabled selected>Semester</option>
                    @foreach ($dataTahunAjaran as $tahunAjaranValue)
                        <option value="{{ $tahunAjaranValue->idtahunajaran }}"
                            {{ $tahunAjaranValue->idtahunajaran == request('semester', $tahunAjaran->idtahunajaran) ? 'selected' : '' }}>
                            {{ $tahunAjaranValue->semester }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="table-container">
            <h4 class="kettabel">NILAI AFEKTIF DAN PSIKOMOTORIK SISWA</h4>
            <h4 class="kettabel">TAHUN PELAJARAN {{ $tahunAjaran->tahun }}</h4>
            <h4 class="kettabel">SEMESTER
                {{ strtoupper($dataTahunAjaran[request('semester', $tahunAjaran->idtahunajaran)]->semester) }}
            </h4>

            <div class="horizontal-scroll">
                <div class="vertical-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th rowspan="2">No</th>
                                <th rowspan="2">NIS</th>
                                <th rowspan="2">Nama</th>
                                <th rowspan="2">Kelas/Jurusan</th>
                                <th colspan="3">Afektif</th>
                                <th colspan="3">Psikomotorik</th>
                                <!-- <th>Tampil</th> -->
                            </tr>
                            <tr>
                                <!-- Afektif -->
                                <th>Baik</th>
                                <th>Kurang Baik</th>
                                <th>Buruk</th>

                                <!-- psikomotorik -->
                                <th>Baik</th>
                                <th>Kurang Baik</th>
                                <th>Buruk</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $siswaId => $nilaiList)
                                <tr class="animated delay-1">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $nilaiList->nis }}</td>
                                    <td>{{ $nilaiList->nama }}</td>
                                    <td>{{ $nilaiList->kelas }}</td>
                                    <!-- afektif -->
                                    <td class="afektif">{{ $nilaiList->afektif_baik }}</td>
                                    <td class="afektif">{{ $nilaiList->afektif_kurangbaik }}</td>
                                    <td class="afektif">{{ $nilaiList->afektif_buruk }}</td>
                                    <!-- psikomotorik -->
                                    <td class="psikomotorik">{{ $nilaiList->psikomotorik_baik }}</td>
                                    <td class="psikomotorik">{{ $nilaiList->psikomotorik_kurangbaik }}</td>
                                    <td class="psikomotorik">{{ $nilaiList->psikomotorik_buruk }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>


        </div>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterSemester = document.getElementById('semester');

            function checkAndRedirect() {
                const semester = filterSemester.value;

                if (semester) {
                    const params = new URLSearchParams({
                        'semester': semester
                    });

                    window.location.href = `${window.location.pathname}?${params.toString()}`;
                }
            }

            filterSemester.addEventListener('change', checkAndRedirect);
        });
    </script>
@endsection
