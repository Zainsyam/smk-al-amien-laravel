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

            --primary-color: #1B5E20;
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
            margin-bottom: 10px;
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

        .btn-back {
            background-color: #1B5E20;
            color: white;
        }

        .btn-back:hover {
            background-color: #049c0e;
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

            .student-info-form {
                grid-template-columns: 1fr 1fr;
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


            .grades-table th,
            .grades-table td {
                padding: 10px 8px;
                font-size: 13px;
            }

            .student-info-form {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 480px) {
            .section-title {
                font-size: 18px;
            }

            .card {
                padding: 15px;
            }

            .grades-table th,
            .grades-table td {
                padding: 8px 6px;
                font-size: 12px;
            }

            .form-title {
                font-size: 18px;
            }


            /* .detail-row {
                                                                                        flex-direction: column;
                                                                                        align-items: flex-start;
                                                                                    }

                                                                                    .detail-label {
                                                                                        width: 100%;
                                                                                        margin-bottom: 3px;
                                                                                    }

                                                                                    .detail-value {
                                                                                        width: 100%;
                                                                                    } */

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


        .card {
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            padding: 25px;
            margin-bottom: 25px;
            animation: fadeIn 0.6s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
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

        /* Form Styles */
        .form-title {
            text-align: center;
            margin-bottom: 25px;
            color: #1B5E20;
            font-size: 20px;
            font-weight: 600;
            padding-bottom: 10px;
            border-bottom: 1px dashed #ddd;
        }

        /* Table Styles */
        .table-container {
            overflow-x: auto;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .grades-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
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

        .grades-table th,
        .grades-table td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #eee;
            font-weight: bold;
            border: 1px solid white;
        }

        .grades-table th {
            background: #1B5E20;
            color: var(--white);
            font-weight: 600;
            position: sticky;
            top: 0;
        }

        .grades-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .grades-table tr:hover {
            background-color: #f1f1f1;
        }

        .grades-table td {
            color: #555;
        }


        .detail-row {
            display: flex;
            margin-bottom: 15px;
            align-items: center;
            margin: 2px;
        }

        .detail-label {
            width: 150px;
            font-weight: 500;
            color: var(--gray);
            flex-shrink: 0;
        }

        .detail-value {
            flex: 1;
            padding: 10px 15px;
            background-color: var(--light-gray);
            border-radius: 6px;
        }
    </style>
@endsection
@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Cetak Nilai Siswa</h1>
        </div>

        <div class="action-buttons">
            <button class="btn btn-back animated delay-2">
                <a href="{{ url('walikelas/nilaisiswa') }}" style="text-decoration: none; color: white;">
                    Kembali</a>
            </button>
            <button class="btn btn-secondary animated delay-2" onclick="printTable()">
                <i class="fas fa-file-export"></i>
                Cetak Nilai
            </button>
        </div>

        <div class="card">
            <h3 class="form-title">SMK Al Amien Tegal
                <br> Penilaian Akhir Semester (PAS)
                <br> Tahun Pelajaran {{ $tahunAjaran->tahun }}
            </h3>

            <div class="horizontal-scroll">
                <div class="vertical-scroll">

                    <form class="student-info-form">
                        <!-- nama -->
                        <div class="detail-row">
                            <div class="detail-label">Nama :</div>
                            <div class="detail-value" id="nama">{{ $siswa->name }}</div>
                        </div>

                        <!-- nisn -->
                        <div class="detail-row">
                            <div class="detail-label">NISN :</div>
                            <div class="detail-value" id="nisn">{{ $siswa->nisn }}</div>
                        </div>

                        <!-- kelas -->
                        <div class="detail-row">
                            <div class="detail-label">Kelas/Jurusan :</div>
                            <div class="detail-value" id="kelas/jurusan">{{ $siswa->kelas->namakelas }}</div>
                        </div>

                        <!-- semester -->
                        <div class="detail-row">
                            <div class="detail-label">Semester :</div>
                            <div class="detail-value" id="semester">{{ $tahunAjaran->semester }}</div>
                        </div>

                        <!-- tahun -->
                        <div class="detail-row">
                            <div class="detail-label">Tahun Pelajaran :</div>
                            <div class="detail-value" id="tahunajaran">{{ $tahunAjaran->tahun }}</div>
                        </div>
                    </form>

                    <div class="table-container">
                        <table class="grades-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Mata Pelajaran</th>
                                    <th>PAS</th>
                                    <th>Afektif</th>
                                    <th>Psikomotorik</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $siswa)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $siswa->mapel }}</td>
                                        <td>{{ $siswa->nilai }}</td>
                                        <td>{{ $siswa->afektif }}</td>
                                        <td>{{ $siswa->psikomotorik }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="table-container">
                        <table class="grades-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Rekap Absensi</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Hadir</td>
                                    <td>{{ $total['hadir'] }}</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Alpa</td>
                                    <td>{{ $total['alpa'] }}</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>Sakit</td>
                                    <td>{{ $total['sakit'] }}</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>Izin</td>
                                    <td>{{ $total['izin'] }}</td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>Pulang</td>
                                    <td>{{ $total['pulang'] }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function printTable() {
            const content = document.querySelector('.card').innerHTML;

            const style = `
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        padding: 20px;
                    }
                    h3.form-title {
                        text-align: center;
                        margin-bottom: 20px;
                        color: #1B5E20 !important;
                        padding-bottom: 10px;
                        border-bottom: 1px dashed #ddd;
                    }
                    .detail-row {
                        display: flex;
                        margin-bottom: 5px;
                    }
                    .detail-label {
                        width: 150px;
                        font-weight: bold;
                    }
                    .detail-value {
                        flex: 1;
                    }
                    table {
                        border-collapse: collapse;
                        width: 100%;
                        margin-top: 15px;
                    }
                    th, td {
                        border: 1px solid #1B5E20;
                        padding: 8px;
                        text-align: center;
                        font-size: 12px;
                    }
                    th {
                        background-color: #1B5E20;
                        color: white;
                        font-weight: bold;
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }
                </style>
            `;

            const win = window.open('', '', 'width=900,height=600');
            win.document.write(`
            <html>
                <head>
                    <title>Cetak Absensi</title>
                    ${style}
                </head>
                <body onload="window.print(); window.close();">
                    ${content}
                </body>
            </html>
        `);
            win.document.close();
        }
    </script>
@endsection
