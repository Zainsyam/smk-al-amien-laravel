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
            color:white;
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
            color:white;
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
            box-shadow: 0 4px 15px rgba(20, 228, 1, 0.3);
        }

        .btn:hover {
            background:  rgb(11, 218, 11);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
        }

        /* Main Content */
        main {
            padding: 80px 0;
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

        /* News Section */
        .news-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .news-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }

        .news-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .news-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .news-content {
            padding: 20px;
        }

        .news-date {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .news-title {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: rgb(5, 90, 5);
        }

        .news-excerpt {
            margin-bottom: 15px;
        }

        .read-more {
            color: var(--secondary-color);
            font-weight: 600;
            display: inline-flex;
            align-items: center;
        }

        .read-more i {
            margin-left: 5px;
            transition: transform 0.3s;
        }

        .read-more:hover i {
            transform: translateX(5px);
        }

        /* Facilities Section */
        .facilities-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .facility-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            text-align: center;
        }

        .facility-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .facility-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .facility-name {
            padding: 15px;
            font-size: 1.1rem;
            font-weight: 600;
            color: rgb(5, 90, 5);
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
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            from { transform: translateX(-50px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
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
                background:rgb(5, 90, 5);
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
                font-size: 1.6rem;
            }



            .section-title h2 {
                font-size: 1.2rem;
            }

            .btn {
            display: inline-block;
            padding: 9px 18px;
            background: rgb(5, 90, 5);
            color: white;
            border-radius: 30px;
            font-weight: 300;
            font-size: 0.9rem;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(20, 228, 1, 0.3);
        }

            /* News Section */
        /* .news-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 0.6fr));
            gap: 20px;
        }

        .news-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }

        .news-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .news-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .news-content {
            padding: 15px;
        } */

        .news-date {
            color: var(--text-light);
            font-size: 0.7rem;
            margin-bottom: 7px;
        }

        .news-title {
            font-size: 0.9rem;
            margin-bottom: 7px;
            color: rgb(5, 90, 5);
        }

        .news-excerpt {
            margin-bottom: 15px;
            font-size: 0.8rem;
            text-align: justify
        }

            .school-name {
                font-size: 1.2rem;
            }

            .facilities-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(125px, 0.5fr));
            gap: 15px;
            }

            .facility-card {
            background: white;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            text-align: center;
            }

        .facility-image {
            width: 100%;
            height: 100px;
            object-fit: cover;
        }

        .facility-name {
            padding: 4px;
            font-size: 0.5rem;
            font-weight: 300;
            color: rgb(5, 90, 5);
        }

        }
    </style>

    <!-- Hero Section -->
    <section class="hero" id="beranda">
        <div class="hero-content">
            <h1>Selamat Datang di SMK Al-Amien Tegal</h1>
            <p>Mewujudkan generasi muda yang berkarakter, berprestasi, dan berwawasan global</p>
            <a href="#berita" class="btn">Lihat Kegiatan Terbaru</a>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container">
        <!-- Berita Section -->
        <section id="berita" class="news-section">
            <div class="section-title">
                <h2>Berita & Kegiatan</h2>
            </div>

            <div class="news-container">
                @foreach ($beritas as $berita)
                    <div class="news-card">
                        <img src="{{ asset('storage/' . $berita->foto) }}" alt="Kegiatan Sekolah" class="news-image">
                        <div class="news-content">
                            <div class="news-date">{{ $berita->tanggal->format('d F Y') }} | <span>{{ $berita->created_at -> diffForHumans() }}</span> </div>
                            <h3 class="news-title">{{ $berita->judul }}</h3>
                            <p class="news-excerpt">{{ $berita->keterangan }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Fasilitas Section -->
        <section id="fasilitas" class="facilities-section">
            <div class="section-title">
                <h2>Fasilitas Sekolah</h2>
            </div>

            <div class="facilities-container">
                @foreach ($fasilitases as $fasilitas)
                    <div class="facility-card">
                        <img src="{{ asset('storage/' . $fasilitas->foto) }}" alt="Laboratorium Komputer"
                            class="facility-image">
                        <div class="facility-name">{{ $fasilitas->namafasilitas }}</div>
                    </div>
                @endforeach
            </div>
        </section>
    </main>

    <script>
        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const navMenu = document.getElementById('nav-menu');

        mobileMenuBtn.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            mobileMenuBtn.innerHTML = navMenu.classList.contains('active') ? 
                '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
        });

        // Smooth Scrolling for Anchor Links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                if (navMenu.classList.contains('active')) {
                    navMenu.classList.remove('active');
                    mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
                }
                
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Scroll Animation
        const sections = document.querySelectorAll('section');

        function checkScroll() {
            sections.forEach(section => {
                const sectionTop = section.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;
                
                if (sectionTop < windowHeight - 100) {
                    section.classList.add('visible');
                }
            });
        }

        // Run on initial load
        window.addEventListener('load', checkScroll);
        
        // Run on scroll
        window.addEventListener('scroll', checkScroll);

        // Header Scroll Effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.style.padding = '10px 5%';
                header.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.1)';
            } else {
                header.style.padding = '15px 5%';
                header.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.1)';
            }
        });
    </script>
@endsection
