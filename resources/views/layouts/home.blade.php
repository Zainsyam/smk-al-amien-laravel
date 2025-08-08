<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK Al-Amien Tegal</title>
    <link rel="shortcut icon" href="{{ asset('assets/image/logo2.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.1/dist/sweetalert2.min.css">
    
</head>

<body>
    <!-- Header dengan Logo dan Menu -->
    <header>
        <div class="logo-container">
            <img src="{{ asset('assets/image/logo2.png') }}" alt="Logo SMK Al-Amien Tegal" class="logo">
            <h1 class="school-name">SMK AL-AMIEN TEGAL</h1>
        </div>

        <nav>
            <ul id="nav-menu">
                <li><a href="{{ url('/') }}">Beranda</a></li>
                <li><a href="{{ url('profil') }}">Profil</a></li>
                <li><a href="{{ url('jurusan') }}">Jurusan</a></li>
                <li><a href="{{ url('ppdb') }}">PPDB</a></li>
                <li><a href="{{ url('login') }}">Login</a></li>
            </ul>
            <div class="mobile-menu-btn" id="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </div>
        </nav>
    </header>

    @yield('content')

    <style>
        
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

        @media (max-width:576px){

            /* Footer */
        footer {
            background: var(--dark-color);
            color: white;
            padding: 55px 0 25px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .footer-column h3 {
            font-size: 16px;
            margin-bottom: 10px;
            position: relative;
            padding-bottom: 9px;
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

        .footer-column p{
            font-size: 12px;
            margin-bottom: 8px
        }

        .contact-info {
            margin-bottom: 10px;
        }

        .contact-info p {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            font-size: 11px
        }

        .contact-info i {
            margin-right: 10px;
            color: white;
            width: 10px;
        }

        .social-links {
            display: flex;
            gap: 10px;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 10px;
            height: 10px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: rgb(11, 218, 11);
            transform: translateY(-3px);
        }

        .map-container {
            width: 340px;
            height: 110px;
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
            padding-top: 20px;
            font-size: 12px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        }
    </style>
    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Tentang Kami</h3>
                    <p style="text-align: justify">
                        {{ $tentang
                            ? $tentang->deskripsi
                            : 'SMK Al-Amien Tegal adalah sekolah kejuruan yang berkomitmen untuk menghasilkan lulusan yang
                                kompeten di bidangnya dan berakhlak mulia.' }}
                    </p>
                    <div class="social-links">
                        <a href="{{ $tentang ? $tentang->fb : '#' }}"><i class="fab fa-facebook-f"></i></a>
                        <a href="{{ $tentang ? $tentang->twitter : '#' }}"><i class="fab fa-tiktok"></i></a>
                        <a href="{{ $tentang ? $tentang->instagram : '#' }}"><i class="fab fa-instagram"></i></a>
                        <a href="{{ $tentang ? $tentang->youtube : '#' }}"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <div class="footer-column">
                    <h3>Kontak Kami</h3>
                    <div class="contact-info">
                        <p><i class="fas fa-map-marker-alt"></i>
                            {{ $tentang ? $tentang->alamat : 'Jl. Pendidikan No. 123, Tegal, Jawa Tengah' }}</p>
                        <p><i class="fas fa-phone"></i> {{ $tentang ? $tentang->nohp : '(0283) 1234567' }}</p>
                        <p><i class="fas fa-envelope"></i>
                            {{ $tentang ? $tentang->email : 'info@smkal-amientegal.sch.id' }}</p>
                        <p><i class="fas fa-clock"></i>
                            {{ $tentang ? $tentang->waktu : 'Senin-Jumat: 07.00 - 16.00 WIB' }}</p>
                    </div>
                </div>

                <div class="footer-column">
                    <h3>Peta Lokasi</h3>
                    <div class="map-container">
                        <iframe
                            src="{{ $tentang ? $tentang->gmaps : 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.8195613507864!3d-6.194741395493371!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5390917b759%3A0x6b45e839560a85ab!2sMonumen%20Nasional!5e0!3m2!1sen!2sid!4v1623191098046!5m2!1sen!2sid' }}"
                            allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2025 SMK Al-Amien Tegal. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.1/dist/sweetalert2.all.min.js"></script>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '{{ session('success') }}',
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '{{ session('error') }}',
            });
        </script>
    @endif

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
            anchor.addEventListener('click', function(e) {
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
</body>

</html>
