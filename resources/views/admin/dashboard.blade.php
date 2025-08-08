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
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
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

        /* Dashboard Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background-color: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border-left: 5px solid var(--primary-medium);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .stat-title {
            font-size: 20px;
            color: var(--text-medium);
            margin-bottom: 0.5rem;
            color: #1B5E20;
            font-weight: bolder;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-dark);
        }

        .stat-icon {
            position: absolute;
            right: 1.5rem;
            top: 1.5rem;
            font-size: 2.5rem;
            opacity: 0.2;
            color: var(--primary-dark);
        }

        /* Recent Activity */
        .activity-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: var(--shadow);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .activity-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary-dark);
            margin-bottom: 1rem;
        }

        .activity-list {
            list-style: none;
        }

        .activity-item {
            padding: 1rem 0;
            border-bottom: 1px solid #EEE;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary-extra-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-dark);
            font-size: 1.2rem;
        }

        .activity-content {
            flex: 1;
        }

        .activity-text {
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
        }

        .activity-time {
            font-size: 0.8rem;
            color: var(--text-medium);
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

            .stats-grid {
                grid-template-columns: 1fr;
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

        .delay-6 {
            animation-delay: 0.6s;
        }

        .delay-7 {
            animation-delay: 0.7s;
        }

        .delay-8 {
            animation-delay: 0.8s;
        }

        /* scroll */
        .horizontal-scroll {
            overflow-x: auto;
            width: 100%;
        }

        .vertical-scroll {
            overflow-y: auto;
            max-height: 500px;
        }
    </style>
@endsection

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Dashboard</h1>
        </div>

        <div class="horizontal-scroll">
            <div class="vertical-scroll">

                <div class="stats-grid">
                    @if ($role == 'Admin')
                        <div class="stat-card animated delay-1">
                            <div class="stat-title">Tahun Pelajaran</div>
                            <div class="stat-value">{{ $tahunAjaran->tahun }}</div>
                            <i class="fas fa-school stat-icon"></i>
                        </div>
                        <div class="stat-card animated delay-1">
                            <div class="stat-title">Semester</div>
                            <div class="stat-value">{{ $tahunAjaran->semester }}</div>
                            <i class="fas fa-clock stat-icon"></i>
                        </div>
                        <div class="stat-card animated delay-1">
                            <div class="stat-title">Total Siswa</div>
                            <div class="stat-value">{{ $siswa }}</div>
                            <i class="fas fa-user-graduate stat-icon"></i>
                        </div>


                        <div class="stat-card animated delay-3">
                            <div class="stat-title">Siswa TBSM</div>
                            <div class="stat-value">{{ $siswaTbsm }}</div>
                            <i class="fas fa-car stat-icon"></i>
                        </div>

                        <div class="stat-card animated delay-4">
                            <div class="stat-title">Siswa APHP</div>
                            <div class="stat-value">{{ $siswaAphp }}</div>
                            <i class="fas fa-utensils stat-icon"></i>
                        </div>

                        <div class="stat-card animated delay-2">
                            <div class="stat-title">Guru</div>
                            <div class="stat-value">{{ $guru }}</div>
                            <i class="fas fa-chalkboard-teacher stat-icon"></i>
                        </div>

                        <div class="stat-card animated delay-8">
                            <div class="stat-title">PPDB Pendaftar</div>
                            <div class="stat-value">{{ $ppdb }}</div>
                            <i class="fas fa-user-plus stat-icon"></i>
                        </div>
                    @elseif ($role == 'Siswa')
                        <div class="stat-card animated delay-1">
                            <div class="stat-title">Tahun Pelajaran</div>
                            <div class="stat-value">{{ $tahunAjaran->tahun }}</div>
                            <i class="fas fa-school stat-icon"></i>
                        </div>
                        <div class="stat-card animated delay-1">
                            <div class="stat-title">Semester</div>
                            <div class="stat-value">{{ $tahunAjaran->semester }}</div>
                            <i class="fas fa-clock stat-icon"></i>
                        </div>
                    @elseif ($role == 'Wali Kelas')

                        <div class="stat-card animated delay-1">
                            <div class="stat-title">Tahun Pelajaran</div>
                            <div class="stat-value">{{ $tahunAjaran->tahun }}</div>
                            <i class="fas fa-school stat-icon"></i>
                        </div>
                        <div class="stat-card animated delay-1">
                            <div class="stat-title">Semester</div>
                            <div class="stat-value">{{ $tahunAjaran->semester }}</div>
                            <i class="fas fa-clock stat-icon"></i>
                        </div>
                        {{-- <div class="stat-card animated delay-1">
                            <div class="stat-title">Semester <br>{{ $tahunAjaran->semester }}</div>
                            <i class="fas fa-school stat-icon"></i>
                        </div> --}}

                        {{-- <div class="stat-card animated delay-1">
                            <div class="stat-title"><a href="{{ url('walikelas/rekapabsensi') }}"
                                    style="text-decoration: none; color: #1B5E20;">Rekap Absensi Siswa</a></div>
                            <a href="wk-rekapabsensi.html"><i class="fas fa-book-open stat-icon"></i></a>
                        </div>
                        <div class="stat-card animated delay-1">
                            <div class="stat-title"><a href="{{ url('walikelas/nilaisiswa') }}"
                                    style="text-decoration: none; color: #1B5E20;">Raport Siswa</a></div>
                            <a href="wk-raport.html"><i class="fas fa-book stat-icon"></i></a>
                        </div> --}}
                    @endif
                </div>
            </div>

    </main>
@endsection
