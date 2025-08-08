@extends('layouts.home')

@section('content')
    <style>
        /* Reset dan Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: rgb(5, 90, 5);
            --text-color: #333;
            --text-light: #7f8c8d;
        }

        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        body {
            color: var(--text-color);
            line-height: 1.6;
            overflow-x: hidden;
            background-color: #dddddd91;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul {
            list-style: none;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header Styles */
        header {
            background-color: rgb(5, 90, 5);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .logo-container {
            display: flex;
            align-items: center;
        }

        .logo {
            width: 55px;
            height: 55px;
            margin-right: 15px;
            animation: float 3s ease-in-out infinite;
            background-color: white;
            border-radius: 20px;
        }

        .school-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
        }

        nav ul {
            display: flex;
        }

        nav ul li {
            margin-left: 30px;
            position: relative;
        }

        nav ul li a {
            font-weight: 600;
            color: white;
            transition: color 0.3s;
            position: relative;
            font-size: 1rem;
        }

        nav ul li a:hover {
            color: white;
        }

        nav ul li a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: white;
            bottom: -5px;
            left: 0;
            transition: width 0.3s;
        }

        nav ul li a:hover::after {
            width: 100%;
        }

        .mobile-menu-btn {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: white;
        }

        /* Hero Section PPDB */
        .ppdb-hero {
            height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80') no-repeat center center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding-top: 80px;
        }

        .ppdb-hero-content {
            max-width: 800px;
            padding: 0 20px;
            animation: fadeIn 1.5s ease-in-out;
        }

        .ppdb-hero h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .ppdb-hero p {
            font-size: 1.5rem;
            margin-bottom: 30px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: rgb(5, 90, 5);
            color: white;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }

        .btn:hover {
            background: rgb(11, 218, 11);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(11, 243, 30, 0.4);
        }

        /* PPDB Process Section */
        .ppdb-process {
            padding: 80px 0;
            background-color: white;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
        }

        .section-title h2 {
            font-size: 2.5rem;
            color: rgb(5, 90, 5);
            display: inline-block;
            position: relative;
        }

        .section-title h2::after {
            content: '';
            position: absolute;
            width: 70%;
            height: 3px;
            background: rgb(5, 90, 5);
            bottom: -10px;
            left: 15%;
        }

        .process-container {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
            padding-left: 50px;
        }

        .process-container::before {
            content: '';
            position: absolute;
            height: 100%;
            width: 3px;
            background: rgb(5, 90, 5);
            left: 20px;
            top: 0;
        }

        .process-step {
            position: relative;
            margin-bottom: 40px;
            padding: 20px;
            background: var(--light-color);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }

        .process-step:hover {
            transform: translateX(10px);
            box-shadow: 0 10px 25px rgb(5, 90, 5);
        }

        .process-step::before {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: rgb(5, 90, 5);
            left: -40px;
            top: 30px;
            border: 4px solid white;
        }

        .step-number {
            position: absolute;
            left: -55px;
            top: 25px;
            font-weight: bold;
            color: rgb(5, 90, 5);
            z-index: 2;
        }

        .step-content {
            margin-left: 10px;
        }

        .step-content h3 {
            color: rgb(5, 90, 5);
            margin-bottom: 10px;
        }

        .register-btn-container {
            text-align: center;
            margin-top: 50px;
        }

        .register-note {
            margin-top: 20px;
            font-size: 0.9rem;
            color: black;
        }

        /* Footer */
        footer {
            background: var(--dark-color);
            color: white;
            padding: 60px 0 30px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            width: 50px;
            height: 3px;
            background: white;
            bottom: 0;
            left: 0;
        }

        .contact-info {
            margin-bottom: 20px;
        }

        .contact-info p {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .contact-info i {
            margin-right: 10px;
            color: white;
            width: 20px;
        }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: rgb(11, 218, 11);
            transform: translateY(-3px);
        }

        .map-container {
            height: 200px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }


        /* Animations */
        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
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

        /* Responsive Styles */
        @media (max-width: 992px) {
            .section-title h2 {
                font-size: 2rem;
            }
        }

        @media (max-width: 768px) {
            header {
                padding: 15px 20px;
            }

            nav ul {
                position: fixed;
                top: 80px;
                left: -100%;
                width: 100%;
                height: calc(100vh - 80px);
                background: rgb(5, 90, 5);
                flex-direction: column;
                align-items: center;
                justify-content: center;
                transition: all 0.5s ease;
                box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
            }

            nav ul.active {
                left: 0;
            }

            nav ul li {
                margin: 15px 0;
            }

            .mobile-menu-btn {
                display: block;
            }

            .ppdb-hero h1 {
                font-size: 2.5rem;
            }

            .ppdb-hero p {
                font-size: 1.2rem;
            }

            .process-container {
                padding-left: 40px;
            }

            .process-container::before {
                left: 15px;
            }

            .process-step::before {
                left: -35px;
            }

            .step-number {
                left: -50px;
            }
        }

        @media (max-width: 576px) {
            .ppdb-hero h1 {
                font-size: 2rem;
            }

            .section-title h2 {
                font-size: 1.6rem;
            }

            .school-name {
                font-size: 1.2rem;
            }

            .process-container {
                padding-left: 30px;
            }

            .process-container::before {
                left: 10px;
            }

            .process-step::before {
                left: -30px;
                width: 15px;
                height: 15px;
            }

            .step-number {
                left: -40px;
                font-size: 0.8rem;
            }



            
        /* Hero Section PPDB */
        .ppdb-hero {
            height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80') no-repeat center center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding-top: 80px;
        }

        .ppdb-hero-content {
            max-width: 800px;
            padding: 0 20px;
            animation: fadeIn 1.5s ease-in-out;
        }

        .ppdb-hero h1 {
            font-size: 1.3rem;
            margin-bottom: 14px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .ppdb-hero p {
            font-size: 1rem;
            margin-bottom: 15px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }

        .btn {
            display: inline-block;
            padding: 9px 20px;
            font-size: 12px;
            background: rgb(5, 90, 5);
            color: white;
            border-radius: 30px;
            font-weight: 500;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }

        .btn:hover {
            background: rgb(11, 218, 11);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(11, 243, 30, 0.4);
        }

        /* PPDB Process Section */
        .ppdb-process {
            padding: 80px 0;
            background-color: white;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
        }

        .section-title h2 {
            font-size: 1.6rem;
            color: rgb(5, 90, 5);
            display: inline-block;
            position: relative;
        }

        .section-title h2::after {
            content: '';
            position: absolute;
            width: 70%;
            height: 3px;
            background: rgb(5, 90, 5);
            bottom: -10px;
            left: 15%;
        }

        .process-container {
            position: relative;
            max-width: 700px;
            margin: 0 auto;
            padding-left: 50px;
        }

        .process-container::before {
            content: '';
            position: absolute;
            height: 100%;
            width: 3px;
            background: rgb(5, 90, 5);
            left: 20px;
            top: 0;
        }

        .process-step {
            position: relative;
            margin-bottom: 20px;
            padding: 10px;
            background: var(--light-color);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }

        .process-step:hover {
            transform: translateX(10px);
            box-shadow: 0 10px 25px rgb(5, 90, 5);
        }

        .process-step::before {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: rgb(5, 90, 5);
            left: -40px;
            top: 30px;
            border: 4px solid white;
        }

        .step-number {
            position: absolute;
            left: -55px;
            top: 25px;
            font-weight: bold;
            color: rgb(5, 90, 5);
            z-index: 2;
            font-size: 11px;
        }

        .step-content {
            margin-left: 10px;
        }

        .step-content h3 {
            color: rgb(5, 90, 5);
            margin-bottom: 9px;
            font-size: 1rem;
        }

        .step-content p{
            font-size: 12px
        }

        .register-btn-container {
            text-align: center;
            margin-top: 30px;
            font-size: 13px
        }

        .register-note {
            margin-top: 20px;
            font-size: 12px;
            color: black;
        }

        }
    </style>

    <!-- Hero Section PPDB -->
    <section class="ppdb-hero" id="ppdb">
        <div class="ppdb-hero-content">
            <h1>{{ $profil->kalimat_ppdb }}</h1>
            <p>{{ $profil->keterangan_ppdb }}</p>
            <a href="#process" class="btn">Lihat Alur Pendaftaran</a>
        </div>
    </section>

    <!-- PPDB Process Section -->
    <section class="ppdb-process" id="process">
        <div class="container">
            <div class="section-title">
                <h2>Alur Pendaftaran PPDB</h2>
            </div>

            <div class="process-container">
                <div class="process-step">
                    <span class="step-number">1</span>
                    <div class="step-content">
                        <h3>Mulai Pendaftaran</h3>
                        <p>Silahkan klik tombol "Daftar PPDB" di bawah ini untuk memulai proses pendaftaran.</p>
                    </div>
                </div>

                <div class="process-step">
                    <span class="step-number">2</span>
                    <div class="step-content">
                        <h3>Isi Formulir Pendaftaran</h3>
                        <p>Lengkapi formulir pendaftaran dengan data lengkap: nama, tempat/tanggal lahir, alamat, NISN, asal
                            sekolah, nomor HP, nama orang tua, dan unggah berkas-berkas yang dibutuhkan.</p>
                    </div>
                </div>

                <div class="process-step">
                    <span class="step-number">3</span>
                    <div class="step-content">
                        <h3>Cetak Surat Pendaftaran</h3>
                        <p>Setelah mengisi formulir, cetak surat pendaftaran yang telah diberikan oleh sistem.</p>
                    </div>
                </div>

                <div class="process-step">
                    <span class="step-number">4</span>
                    <div class="step-content">
                        <h3>Verifikasi Pembayaran</h3>
                        <p>Lakukan verifikasi pembayaran ke sekolah dengan membawa surat pendaftaran yang sudah dicetak.</p>
                    </div>
                </div>

                <div class="process-step">
                    <span class="step-number">5</span>
                    <div class="step-content">
                        <h3>Tes Tulis</h3>
                        <p>Ikuti tes tulis yang akan dilaksanakan pada tanggal 6 Agustus 2025 di kampus SMK Al-Amien Tegal.
                        </p>
                    </div>
                </div>
            </div>

            <div class="register-btn-container">
                @if ($profil->status_ppdb)
                    <a href="{{ url('ppdb/daftar') }}" class="btn">DAFTAR PPDB SMK AL-AMIEN TEGAL</a>
                @endif
                <p class="register-note">*Jika ada hal yang ingin ditanyakan silahkan hubungi nomor pada kontak di bawah ini
                </p>
            </div>
        </div>
    </section>
@endsection
