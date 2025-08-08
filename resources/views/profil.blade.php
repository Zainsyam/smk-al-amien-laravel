@extends('layouts.home')

@section('content')
    <!-- Main Content -->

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

        /* Hero Section */
        .hero {
            height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80') no-repeat center center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding-top: 80px;
        }

        .hero-content {
            max-width: 800px;
            padding: 0 20px;
            animation: fadeIn 1.5s ease-in-out;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero p {
            font-size: 1.2rem;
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
            box-shadow: 0 6px 20px rgba(17, 238, 54, 0.4);
        }

        /* Main Content */
        main {
            padding: 80px 5%;
        }

        section {
            margin-bottom: 80px;
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s, transform 0.6s;
        }

        section.visible {
            opacity: 1;
            transform: translateY(0);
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
            margin-top: 40px;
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

        /* Welcome Section */
        .welcome-container {
            display: flex;
            align-items: center;
            gap: 40px;
        }

        .principal-photo {
            flex: 1;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .principal-photo:hover {
            transform: scale(1.02);
        }

        .principal-photo img {
            width: 100%;
            height: auto;
            display: block;
        }

        .welcome-message {
            flex: 1;
        }

        .welcome-message h3 {
            font-size: 2rem;
            color: rgb(5, 90, 5);
            margin-bottom: 20px;
        }

        .welcome-message p {
            margin-bottom: 15px;
            color: var(--text-color);
            text-align: justify
        }

        .principal-signature {
            margin-top: 20px;
            font-style: italic;
            font-weight: 600;
        }

        /* Vision Mission Section */
        .vision-mission {
            background: var(--light-color);
            padding: 50px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .vision,
        .mission {
            margin-bottom: 30px;
        }

        .vision h3,
        .mission h3 {
            color: rgb(5, 90, 5);
            font-size: 1.8rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .vision h3::before,
        .mission h3::before {
            content: '';
            display: inline-block;
            width: 30px;
            height: 3px;
            background: rgb(5, 90, 5);
            margin-right: 15px;
        }

        .mission-items {
            padding-left: 20px;
        }

        .mission-items li {
            margin-bottom: 10px;
            position: relative;
            padding-left: 25px;
        }

        .mission-items li::before {
            content: '✓';
            color: rgb(5, 90, 5);
            font-weight: bold;
            position: absolute;
            left: 0;
        }

        /* Motto Section */
        .motto-container {
            text-align: center;
            padding: 60px;
            background: linear-gradient(135deg, rgb(5, 90, 5), rgb(10, 180, 10));
            color: white;
            border-radius: 10px;
            position: relative;
            overflow: hidden;
        }

        .motto-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0) 70%);
            animation: rotate 15s linear infinite;
        }

        .motto-container h3 {
            font-size: 2rem;
            margin-bottom: 20px;
            position: relative;
        }

        .motto-container p {
            font-size: 1.5rem;
            font-style: italic;
            font-weight: 300;
            max-width: 900px;
            margin: 0 auto;
            position: relative;
        }

        /* Staff Section */
        .staff-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px;
        }

        .staff-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            text-align: center;
            padding: 20px;
        }

        .staff-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .staff-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 15px;
            border: 5px solid var(--light-color);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .staff-position {
            color: rgb(5, 90, 5);
            font-weight: 600;
            margin-bottom: 5px;
        }

        .staff-name {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 10px;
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

        @keyframes slideIn {
            from {
                transform: translateX(-50px);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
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

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1rem;
            }
        }

        @media (max-width: 576px) {
            .hero h1 {
                font-size: 2rem;
            }

            .section-title h2 {
                font-size: 1.6rem;
            }

            .school-name {
                font-size: 1.2rem;
            }

            /* Welcome Section */
        .welcome-container {
            /* display: flex; */
            align-items: center;
            gap: 20px;
        }

        .principal-photo {
            /* flex: 1; */
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .principal-photo:hover {
            transform: scale(1);
        }

        .principal-photo img {
            width: 60%;
            height: auto;
            display: block;
        }

        .welcome-message {
            flex: 1;
        }

        .welcome-message h3 {
            font-size: 1.1rem;
            color: rgb(5, 90, 5);
            margin-bottom: 20px;
        }

        .welcome-message p {
            margin-bottom: 12px;
            color: var(--text-color);
            text-align: justify
            font-size: 0.9rem;
        }

        .principal-signature {
            margin-top: 20px;
            font-style: italic;
            font-weight: 500;
        }

        /* Vision Mission Section */
        .vision-mission {
            background: var(--light-color);
            padding: 50px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .vision,
        .mission {
            margin-bottom: 20px;
        }

        .vision h3,
        .mission h3 {
            color: rgb(5, 90, 5);
            font-size: 1.2rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .vision p{
            text-align: justify;
            font-size: 0.9rem;
        }

        .vision h3::before,
        .mission h3::before {
            content: '';
            display: inline-block;
            width: 30px;
            height: 3px;
            background: rgb(5, 90, 5);
            margin-right: 15px;
        }

        .mission-items {
            padding-left: 20px;
        }

        .mission-items li {
            margin-bottom: 8px;
            position: relative;
            padding-left: 20px;
            font-size: 0.9rem;
        }

        .mission-items li::before {
            content: '✓';
            color: rgb(5, 90, 5);
            font-weight: bold;
            position: absolute;
            left: 0;
        }

        /* Motto Section */
        .motto-container {
            text-align: center;
            padding: 20px;
            background: linear-gradient(135deg, rgb(5, 90, 5), rgb(10, 180, 10));
            color: white;
            border-radius: 10px;
            position: relative;
            overflow: hidden;
        }

        .motto-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0) 70%);
            animation: rotate 15s linear infinite;
        }

        .motto-container h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            position: relative;
        }

        .motto-container p {
            font-size: 0.9rem;
            font-style: italic;
            font-weight: 300;
            max-width: 700px;
            margin: 0 auto;
            position: relative;
        }

        
        /* Staff Section */
        .staff-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 10px;
        }

        .staff-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            text-align: center;
            padding: 10px;
        }

        .staff-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .staff-photo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 10px;
            border: 5px solid var(--light-color);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .staff-position {
            color: rgb(5, 90, 5);
            font-weight: 800;
            margin-bottom: 5px;
            font-size: 0.9rem
        }

        .staff-name {
            font-size: 1rem;
            font-weight: 500;
            margin-bottom: 8px;
            color: black;
        }

        }
    </style>

    <main>
        <!-- Sambutan Kepala Sekolah -->
        <section id="profil" class="welcome-section">
            <div class="section-title">
                <h2>Profil Sekolah</h2>
            </div>

            <div class="welcome-container">
                <div class="principal-photo">
                    <img src="{{ asset('uploads/profil/' . $profil->foto) }}" alt="Kepala Sekolah">
                </div>
                <div class="welcome-message">
                    <h3>Sambutan Kepala Sekolah</h3>
                    <p>Assalamualaikum warahmatullahi wabarakatuh,</p>
                    <p>{{ $profil->sambutan }}</p>
                    <p class="principal-signature">Wassalamualaikum warahmatullahi
                        wabarakatuh<br><strong>{{ $profil->kepala_sekolah }}</strong><br>Kepala Sekolah SMK AL-AMIEN TEGAL
                    </p>
                </div>
            </div>
        </section>

        
        <!-- Visi dan Misi -->
        <section class="vision-mission-section">
            <div class="section-title">
                <h2>Visi dan Misi</h2>
            </div>

            <div class="vision-mission">
                <div class="vision">
                    <h3>Visi</h3>
                    <p>"{{ $profil->visi }}"</p>
                </div>

                <div class="mission">
                    <h3>Misi</h3>
                    <ul class="mission-items">
                        @foreach ($profil->misi as $misi)
                            <li>{{ $misi }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        <!-- Motto Sekolah -->
        <section class="motto-section">
            <div class="motto-container">
                <h3>Motto Kami</h3>
                <p>"{{ $profil->motto }}"</p>
            </div>
        </section>

        <!-- Staff Sekolah -->
        <section class="staff-section">
            <div class="section-title">
                <h2>Staff Sekolah</h2>
            </div>

            <div class="staff-grid">
                @foreach ($staffs as $staff)
                    <div class="staff-card">
                        <img src="{{ asset('storage/' . $staff->foto) }}" alt="{{ $staff->jabatan }}" class="staff-photo">
                        <div class="staff-position">{{ $staff->jabatan }}</div>
                        <div class="staff-name">{{ $staff->nama }}</div>
                    </div>
                @endforeach
            </div>
        </section>
    </main>
@endsection
