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

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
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
        .date-filter-container {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .date-box {
            flex: 1;
            min-width: 250px;
            position: relative;
        }

        .date-box input {
            width: 100%;
            padding: 0.6rem 1.2rem 0.6rem 2.5rem;
            border-radius: 6px;
            border: 1px solid #ddd;
            font-size: 0.9rem;
        }

        .date-box i {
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

        /* Table Container with Double Scroll */
        .table-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: var(--shadow);
            background-color: white;
            margin-bottom: 2rem;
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

            th,
            td {
                padding: 8px 10px;
                font-size: 14px;
            }

            .table-controls {
                flex-direction: column;
            }

            .status-checkbox {
                width: 18px;
                height: 18px;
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




        /* Table Styles */
        .table-container {
            overflow-x: auto;
            margin-top: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            background-color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: var(--white);
        }

        th,
        td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--light-gray);
            text-align: center;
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

        /* Custom Checkbox Styles */
        .status-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
        }

        .status-checkbox {
            appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            position: relative;
        }

        .status-checkbox:checked {
            background-color: white !important;
        }

        .status-checkbox:checked::after {
            content: "✓";
            color: var(--black);
            font-weight: bold;
            font-size: 14px;
            position: absolute;
        }

        .hadir-checkbox {
            background-color: var(--primary-color);
            border: 2px solid var(--dark-green);
        }

        .alpa-checkbox {
            background-color: var(--red);
            border: 2px solid #C62828;
        }

        .izin-checkbox {
            background-color: var(--yellow);
            border: 2px solid #FBC02D;
        }

        .sakit-checkbox {
            background-color: var(--gray-bg);
            border: 2px solid #9E9E9E;
        }

        .pulang-checkbox {
            background-color: rgb(80, 77, 77);
            border: 2px solid rgb(80, 77, 77);
        }


        /* Save Button */
        .save-btn {
            display: block;
            margin: 30px auto 0;
            padding: 12px 30px;
            background: #1B5E20;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .save-btn:hover {
            background: #1ba820;
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .save-btn:active {
            transform: translateY(1px);
        }

        .save-btn .ripple {
            position: absolute;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.4);
            transform: scale(0);
            animation: ripple 0.6s linear;
            pointer-events: none;
        }

        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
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
            <h1 class="content-title">Absensi Siswa</h1>
            <div class="action-buttons">
            </div>
        </div>


        <button class="btn btn-primary animated delay-1">
            <i class="fas fa-back   "></i>
            <a href="{{ url('guru/absensisiswa') }}" style="color: white; text-decoration: none;">Kembali</a>
        </button>
        <br>
        <div class="date-filter-container">
            <div class="filter-group animated delay-5">
                <label for="filter-kelas">Kelas:</label>
                <select id="filter-kelas">
                    <option value="" selected disabled>Kelas/Jurusan</option>
                    @foreach ($kelas as $value)
                        <option value="{{ $value->id }}" {{ $value->id == request('kelas') ? 'selected' : '' }}>
                            {{ $value->namakelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="date-box">
                <i class="fas fa-calendar"></i>
                <input type="date" id="filter-tanggal" value="{{ request('tanggal') }}">
            </div>
        </div>

        <form action="{{ url('guru/absensisiswa/simpan') }}" method="POST">
            @csrf
            <input type="hidden" name="kelas_id" value="{{ request('kelas') }}">
            <input type="hidden" name="tanggal" value="{{ request('tanggal') }}">
            <div class="table-container">
                <h4 class="kettabel">ABSENSI SISWA</h4>
                <h4 class="kettabel">TAHUN PELAJARAN {{ $tahunAjaran->tahun }}</h4>
                <h4 class="kettabel">SEMESTER {{ strtoupper($tahunAjaran->semester) }}</h4>
                <table id="attendance-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas/Jurusan</th>
                            <th>Hadir</th>
                            <th>Alpa</th>
                            <th>Izin</th>
                            <th>Sakit</th>
                            <th>Pulang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $i => $siswa)
                            <tr>
                                <input type="hidden" name="siswa[{{ $i }}][id]"
                                    value="{{ $siswa->siswa_id }}">
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $siswa->nis }}</td>
                                <td>{{ $siswa->nama }}</td>
                                <td>{{ $siswa->kelas }}</td>
                                <td>
                                    <div class="status-container">
                                        <input type="checkbox" class="status-checkbox hadir-checkbox"
                                            name="siswa[{{ $i }}][status]" data-index="{{ $i }}"
                                            value="hadir" {{ $siswa->is_hadir ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td>
                                    <div class="status-container">
                                        <input type="checkbox" class="status-checkbox alpa-checkbox"
                                            name="siswa[{{ $i }}][status]" data-index="{{ $i }}"
                                            value="alpa" {{ $siswa->is_alpa ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td>
                                    <div class="status-container">
                                        <input type="checkbox" class="status-checkbox izin-checkbox"
                                            name="siswa[{{ $i }}][status]" data-index="{{ $i }}"
                                            value="izin" {{ $siswa->is_izin ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td>
                                    <div class="status-container">
                                        <input type="checkbox" class="status-checkbox sakit-checkbox"
                                            name="siswa[{{ $i }}][status]" data-index="{{ $i }}"
                                            value="sakit" {{ $siswa->is_sakit ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td>
                                    <div class="status-container">
                                        <input type="checkbox" class="status-checkbox pulang-checkbox"
                                            name="siswa[{{ $i }}][status]" data-index="{{ $i }}"
                                            value="pulang" {{ $siswa->is_pulang ? 'checked' : '' }}>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <button type="submit" class="save-btn" id="save-btn">
                SIMPAN ABSEN
            </button>
        </form>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterKelas = document.getElementById('filter-kelas');
            const filterTanggal = document.getElementById('filter-tanggal');

            function checkAndRedirect() {
                const kelas = filterKelas.value;
                const tanggal = filterTanggal.value;

                if (kelas && tanggal) {
                    const params = new URLSearchParams({
                        'kelas': kelas,
                        'tanggal': tanggal
                    });

                    window.location.href = `${window.location.pathname}?${params.toString()}`;
                }
            }

            filterKelas.addEventListener('change', checkAndRedirect);
            filterTanggal.addEventListener('change', checkAndRedirect);

            document.querySelectorAll('.status-checkbox').forEach(el => {
                el.addEventListener('change', function() {
                    if (this.checked) {
                        const index = this.dataset.index;
                        document.querySelectorAll(`.status-checkbox[data-index="${index}"]`)
                            .forEach(cb => {
                                if (cb !== this) cb.checked = false;
                            });
                    }
                });
            });
        });
    </script>
@endsection
