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

        .btn i {
            margin-right: 8px;
        }

        .btn-back {
            background-color: rgb(4, 107, 39);
            color: white;
            margin-bottom: 20px;
        }

        .btn-back:hover {
            background-color: #0df53f;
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

            .form-group {
                flex-direction: column;
                align-items: flex-start;
            }

            .form-label {
                width: 100%;
                margin-bottom: 8px;
            }

            .form-control {
                width: 100%;
            }

            .social-input .form-control {
                padding-left: 15px;
            }

            .social-icon {
                position: relative;
                left: 0;
                margin-right: 10px;
            }

        }

        @media (max-width: 480px) {
            .card {
                padding: 20px 15px;
            }

            .section-title {
                font-size: 18px;
            }
        }

        /* Floating animation for button */
        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-5px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .btn-save {
            animation: float 3s ease-in-out infinite;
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




        .card {
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
            padding: 30px;
            margin-bottom: 30px;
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

        .section-title {
            font-size: 20px;
            margin: 25px 0 20px;
            color: green;
            padding-bottom: 10px;
            border-bottom: 2px dashed var(--light-green);
            text-align: center;
            position: relative;
        }

        .section-title:first-child {
            margin-top: 0;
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

        .form-group {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .form-label {
            width: 150px;
            margin-bottom: 0;
            font-weight: 500;
            color: black;
            flex-shrink: 0;
        }

        .form-control {
            flex: 1;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.2);
            outline: none;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: green;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
            background: rgb(16, 245, 16);
        }

        .btn:active {
            transform: translateY(1px);
        }

        .btn-block {
            display: block;
            width: 100%;
            max-width: 200px;
            margin: 30px auto 0;
        }

        .text-center {
            text-align: center;
        }

        /* Social Media Icons */
        .social-input {
            display: flex;
            align-items: center;
        }

        .social-input .form-control {
            padding-left: 40px;
        }

        .social-icon {
            position: absolute;
            left: 15px;
            color: var(--gray);
            font-size: 18px;
        }

        .facebook-icon {
            color: #3b5998;
        }

        .twitter-icon {
            color: black;
        }

        .instagram-icon {
            color: #E1306C;
        }

        .youtube-icon {
            color: #FF0000;
        }
    </style>
@endsection

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Halaman Tentang Sekolah</h1>
        </div>

        <div class="card">

            <div class="horizontal-scroll">
                <div class="vertical-scroll">

                    <button class="btn btn-back"><i class="fas fa-arrow-left"></i><a href="{{ url('admin/panel/beranda') }}"
                            style="text-decoration: none; color: white;">Kembali</a></button>


                    <form action="{{ url('admin/panel/tentangsimpan') }}" method="POST">
                        @csrf
                        <div class="form-section">
                            <h3 class="section-title">Tentang Kami</h3>

                            <div class="form-group">
                                <label for="aboutUs" class="form-label">Tentang Kami</label>
                                <textarea id="aboutUs" name="deskripsi" class="form-control" placeholder="Deskripsi tentang sekolah Anda">{{ $tentang ? $tentang->deskripsi : '' }}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="facebook" class="form-label">Facebook</label>
                                <div class="social-input">
                                    <i class="fab fa-facebook-f social-icon facebook-icon"></i>
                                    <input type="url" value="{{ $tentang ? $tentang->fb : '' }}" name="fb"
                                        id="facebook" class="form-control" placeholder="https://facebook.com/sekolah">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="twitter" class="form-label">Tik Tok</label>
                                <div class="social-input">
                                    <i class="fab fa-tiktok social-icon twitter-icon"></i>
                                    <input type="url" value="{{ $tentang ? $tentang->twitter : '' }}" name="twitter"
                                        id="twitter" class="form-control" placeholder="https://twitter.com/sekolah">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="instagram" class="form-label">Instagram</label>
                                <div class="social-input">
                                    <i class="fab fa-instagram social-icon instagram-icon"></i>
                                    <input type="url" value="{{ $tentang ? $tentang->instagram : '' }}" name="instagram"
                                        id="instagram" class="form-control" placeholder="https://instagram.com/sekolah">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="youtube" class="form-label">YouTube</label>
                                <div class="social-input">
                                    <i class="fab fa-youtube social-icon youtube-icon"></i>
                                    <input type="url" value="{{ $tentang ? $tentang->youtube : '' }}" name="youtube"
                                        id="youtube" class="form-control" placeholder="https://youtube.com/sekolah">
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3 class="section-title">Kontak Kami</h3>

                            <div class="form-group">
                                <label for="address" class="form-label">Alamat</label>
                                <input type="text" value="{{ $tentang ? $tentang->alamat : '' }}" name="alamat"
                                    id="address" class="form-control" placeholder="Alamat lengkap sekolah">
                            </div>

                            <div class="form-group">
                                <label for="phone" class="form-label">No. HP</label>
                                <input type="tel" value="{{ $tentang ? $tentang->nohp : '' }}" name="nohp"
                                    id="phone" class="form-control" placeholder="Nomor telepon sekolah">
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" value="{{ $tentang ? $tentang->email : '' }}" name="email"
                                    id="email" class="form-control" placeholder="Email sekolah">
                            </div>

                            <div class="form-group">
                                <label for="hours" class="form-label">Waktu</label>
                                <input type="text" value="{{ $tentang ? $tentang->waktu : '' }}" name="waktu"
                                    id="hours" class="form-control" placeholder="Jam operasional sekolah">
                            </div>
                        </div>

                        <div class="form-section">
                            <h3 class="section-title">Peta Lokasi</h3>

                            <div class="form-group">
                                <label for="map" class="form-label">Link Google Map</label>
                                <input type="url" value="{{ $tentang ? $tentang->gmaps : '' }}" name="gmaps"
                                    id="map" class="form-control" placeholder="Link Google Maps sekolah">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-block btn-save">
                            <i class="fas fa-save"></i> SIMPAN
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </main>
@endsection
