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

        /* PPDB Switch */
        .ppdb-status {
            background-color: var(--white);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            justify-items: center;
        }

        .ppdb-status h3 {
            margin-bottom: 15px;
            color: var(--black);
            font-size: 18px;
            color: #1B5E20;
            text-align: center;
        }

        .switch-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 400px;
            margin-bottom: 15px;
        }

        .switch-label {
            font-weight: 500;
            color: #2E7D32;
            text-align: center;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
            margin: 20px 20px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgb(207, 200, 200);
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: rgb(4, 124, 4);
            transition: .4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: greenyellow;
        }

        input:checked+.slider:before {
            transform: translateX(26px);
        }

        /* Search and Filter */
        .search-filter-container {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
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

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1200px;
        }

        thead {
            background: linear-gradient(90deg, var(--primary-medium), var(--primary-dark));
            color: white;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        th,
        td {
            padding: 1rem;
            text-align: center;
            border-bottom: 1px solid #EEE;
            white-space: nowrap;
            border: 1px solid white;
        }

        th {
            font-weight: 600;
            position: sticky;
            top: 0;
        }

        tbody tr {
            transition: var(--transition);
        }

        tbody tr:hover {
            background-color: rgba(129, 199, 132, 0.1);
        }

        .student-avatar {
            width: 40px;
            height: 40px;
            border-radius: 20%;
            background-color: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .student-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .status-active {
            color: #4CAF50;
            font-weight: 500;
        }

        .status-inactive {
            color: #F44336;
            font-weight: 500;
        }

        .action-cell {
            display: flex;
            gap: 0.5rem;
        }

        .btn-action {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-edit {
            background-color: #FFC107;
            color: white;
        }

        .btn-edit:hover {
            background-color: #FFA000;
            transform: scale(1.1);
        }

        .btn-delete {
            background-color: #F44336;
            color: white;
        }

        .btn-delete:hover {
            background-color: #D32F2F;
            transform: scale(1.1);
        }

        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-badge a {
            text-decoration: none;
            color: #4CAF50;

        }

        .status-verified {
            background-color: #E8F5E9;
            color: #2E7D32;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 1.5rem;
            margin-bottom: 1rem;
        }

        .page-item {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: white;
            box-shadow: var(--shadow);
            cursor: pointer;
            transition: var(--transition);
        }

        .page-item:hover {
            background-color: var(--primary-extra-light);
        }

        .page-item.active {
            background-color: var(--primary-medium);
            color: white;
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

        .verivikasi {
            border: none;
            border-radius: 10px;
            padding: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .verivikasi:hover {
            background-color: green;
        }
    </style>
@endsection

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Data PPDB</h1>
        </div>

        <div class="action-buttons">
            <button class="btn btn-primary animated delay-1">
                <a href="{{ url('admin/panel/datappdbtambah') }}" style="text-decoration: none; color: whitesmoke;"><i
                        class="fas fa-plus"></i>
                    Tambah Pendaftar</a>
            </button>
            <button id="exportPpdb" class="btn btn-secondary animated delay-2">
                <i class="fas fa-file-export"></i>
                Export Data
            </button>
            <form action="{{ url('admin/panel/datappdbhapus') }}" method="POST"
                onsubmit="return confirm('Yakin ingin menghapus semua data ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger animated delay-3" title="Hapus">
                    <i class="fas fa-trash"></i>
                    Hapus Semua
                </button>
            </form>
        </div>

        {{-- <div class="search-filter-container">
            <div class="search-box animated delay-4">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Cari Pendaftar...">
            </div>

            <div class="filter-group animated delay-5">
                <label for="filter-kelas">Filter:</label>
                <select id="filter-kelas">
                    <option value=""></option>
                    <option value="">TBSM</option>
                    <option value="">APHP</option>
                    <option value="">Laki-Laki</option>
                    <option value="">Perempuan</option>
                </select>

            </div>
        </div> --}}

        <div class="table-container table-responsive">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">
                    <table id="dataPpdb" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Te-ta-La</th>
                                <th>Alamat</th>
                                <th>Jenis Kelamin</th>
                                <th>Agama</th>
                                <th>NIK</th>
                                <th>NISN</th>
                                <th>Asal Sekolah</th>
                                <th>Jurusan</th>
                                <th>Ayah</th>
                                <th>Pekerjaan Ayah</th>
                                <th>Ibu</th>
                                <th>Pekerjaan Ibu</th>
                                <th>No HP</th>
                                <th>KK</th>
                                <th>Akta</th>
                                <th>Ijazah</th>
                                <th width="100px">Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $no => $item)
                                <tr>
                                    <td>{{ $no + 1 }}</td>
                                    <td><img src="{{ asset('storage/' . $item->foto) }}" width="60"></td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->tempat_lahir }}, {{ $item->tanggal_lahir }}</td>
                                    <td>{{ $item->alamat }}</td>
                                    <td>{{ $item->jenis_kelamin }}</td>
                                    <td>{{ $item->agama }}</td>
                                    <td>{{ $item->nik }}</td>
                                    <td>{{ $item->nisn }}</td>
                                    <td>{{ $item->asal_sekolah }}</td>
                                    <td>{{ $item->jurusan }}</td>
                                    <td>{{ $item->nama_ayah }}</td>
                                    <td>{{ strtoupper($item->pekerjaan_ayah) }}</td>
                                    <td>{{ $item->nama_ibu }}</td>
                                    <td>{{ strtoupper($item->pekerjaan_ibu) }}</td>
                                    <td>{{ $item->no_hp }}</td>
                                    <td><a href="{{ asset('storage/' . $item->kk) }}" target="_blank">Lihat</a></td>
                                    <td><a href="{{ asset('storage/' . $item->akta) }}" target="_blank">Lihat</a>
                                    </td>
                                    <td><a href="{{ asset('storage/' . $item->ijazah) }}" target="_blank">Lihat</a>
                                    </td>
                                    <td>
                                        @if ($item->status)
                                            TERVERIFIKASI
                                        @else
                                            <a href="{{ url('admin/panel/datappdbverifikasi', $item->id) }}"
                                                class="verivikasi"
                                                onclick="return confirm('Anda yakin ingin verifikasi data ini?')">
                                                <span class="status-badge status-verified">VERIFIKASI</span>
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ url('admin/panel/datappdbhapus/' . $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action btn-delete" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </main>
@endsection
