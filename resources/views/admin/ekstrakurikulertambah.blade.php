@extends('layouts.admin')

@section('content')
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
        .date-inputs {
            flex-direction: column;
            gap: 10px;
        }

        .upload-area {
            flex-direction: column;
            align-items: flex-start;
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

    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.2s; }
    .delay-3 { animation-delay: 0.3s; }
    .delay-4 { animation-delay: 0.4s; }
    .delay-5 { animation-delay: 0.5s; }


    .card {
        background-color: var(--white);
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        padding: 25px;
        margin-bottom: 30px;
        animation: fadeIn 0.5s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .card-title {
        font-size: 20px;
        margin-bottom: 20px;
        color: green;
        border-bottom: 2px solid var(--light-green);
        padding-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: center;

    }

    .card-title h2{
        text-align: center;
    }
    .card-title i {
        margin-right: 10px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: var(--gray);
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.2);
        outline: none;
    }

    .date-inputs {
        display: flex;
        gap: 10px;
    }

    .date-inputs input {
        flex: 1;
    }

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .btn {
        display: inline-block;
        padding: 12px 25px;
        background-color: green;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 500;
        transition: all 0.3s ease;
        text-align: center;
    }

    .btn:hover {
        background-color: rgb(31, 255, 31);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .btn-block {
        display: block;
        width: 100%;
    }

    .text-center {
        text-align: center;
        justify-content: center;
    }

    .image-preview {
        width: 100%;
        max-height: 200px;
        object-fit: cover;
        border-radius: 4px;
        margin-top: 10px;
        display: none;
        border: 1px dashed #ddd;
    }

    .upload-area {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .upload-btn {
        padding: 10px 15px;
        background-color: #f0f0f0;
        border: 1px solid #ddd;
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .upload-btn:hover {
        background-color: #e0e0e0;
    }
</style>
<main class="content" id="mainContent">
    <div class="content-header">
        <h1 class="content-title">Halaman Ekstrakurikuler</h1>
    </div>


        <div class="card">
            <div class="horizontal-scroll">
            <div class="vertical-scroll">

            <button class="btn btn-back"><i class="fas fa-arrow-left"></i><a href="{{ url('admin/panel/jurusan') }}" style="text-decoration: none; color: white;">
                Kembali</a></button>

            <h2 class="card-title" >
                EKSTRAKURIKULER
            </h2>
            <form id="newsForm" action="/admin/panel/ekstrakurikulersimpan" enctype="multipart/form-data" method="post">
                @csrf
                <div class="form-group">
                    <label for="newsImage" class="form-label">Gambar Ekstrakurikuler</label>
                    <div class="upload-area">
                        <label for="newsImage" class="upload-btn">
                            <i class="fas fa-upload"></i> Pilih Gambar
                        </label>
                        <input type="file" id="newsImage" name="gambar" class="form-control" style="display: none;" accept="image/*">
                        <span id="fileName">Belum ada file dipilih</span>
                    </div>
                    <img id="imagePreview" src="#" alt="Preview Gambar" class="image-preview">
                </div>

                <!-- <div class="form-group">
                    <label for="newsDate" class="form-label">Tanggal Berita</label>
                    <div class="date-inputs">
                        <input type="date" id="newsDay" class="form-control" placeholder="tanggal-bulan-tahun" min="1" max="31">
                    </div>
                </div> -->

                <div class="form-group">
                    <label for="jurusan" class="form-label">Nama Ekstrakurikuler</label>
                    <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan Nama Ekstrakurikuler" required>
                </div>

                <div class="form-group">
                    <label for="jurusanDescription" class="form-label">Keterangan Ekstrakurikuler</label>
                    <textarea id="keterangan" name="keterangan" class="form-control" placeholder="Masukkan keterangan Ekstrakurikuler" required></textarea>
                </div>

                <div class="form-group text-center">
                    <button type="submit" class="btn btn-block">
                        <i class="fas fa-save"></i> SIMPAN
                    </button>
                </div>
            </form>
        </div>
        </div>
        </div>

</main>
@endsection

@section('script')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle sidebar on mobile
        const toggleBtn = document.getElementById('toggleBtn');
        const sidebar = document.getElementById('sidebar');

        toggleBtn.addEventListener('click', function() {
            this.classList.toggle('active');
            sidebar.classList.toggle('show');

            // Add overlay when sidebar is open
            if (sidebar.classList.contains('show')) {
                createOverlay();
            } else {
                removeOverlay();
            }
        });

        // Create overlay function
        function createOverlay() {
            const overlay = document.createElement('div');
            overlay.id = 'sidebarOverlay';
            overlay.style.position = 'fixed';
            overlay.style.top = '0';
            overlay.style.left = '0';
            overlay.style.width = '100%';
            overlay.style.height = '100%';
            overlay.style.backgroundColor = 'rgba(0,0,0,0.5)';
            overlay.style.zIndex = '900';
            overlay.style.backdropFilter = 'blur(2px)';
            overlay.addEventListener('click', function() {
                sidebar.classList.remove('show');
                toggleBtn.classList.remove('active');
                removeOverlay();
            });
            document.body.appendChild(overlay);
        }

        // Remove overlay function
        function removeOverlay() {
            const overlay = document.getElementById('sidebarOverlay');
            if (overlay) {
                overlay.remove();
            }
        }

        // Toggle submenus
        const userMenuBtn = document.getElementById('userMenuBtn');
        const userMenuSubmenu = document.getElementById('userMenuSubmenu');
        const userMenuArrow = document.getElementById('userMenuArrow');

        const dataMasterBtn = document.getElementById('dataMasterBtn');
        const dataMasterSubmenu = document.getElementById('dataMasterSubmenu');
        const dataMasterArrow = document.getElementById('dataMasterArrow');

        const profilBtn = document.getElementById('profilBtn');
        const profilSubmenu = document.getElementById('profilSubmenu');
        const profilArrow = document.getElementById('profilArrow');

        userMenuBtn.addEventListener('click', function(e) {
            e.preventDefault();
            userMenuSubmenu.classList.toggle('show');
            userMenuArrow.classList.toggle('fa-chevron-down');
            userMenuArrow.classList.toggle('fa-chevron-up');
        });

        dataMasterBtn.addEventListener('click', function(e) {
            e.preventDefault();
            dataMasterSubmenu.classList.toggle('show');
            dataMasterArrow.classList.toggle('fa-chevron-down');
            dataMasterArrow.classList.toggle('fa-chevron-up');
        });


        profilBtn.addEventListener('click', function(e) {
            e.preventDefault();
            profilSubmenu.classList.toggle('show');
            profilArrow.classList.toggle('fa-chevron-down');
            profilArrow.classList.toggle('fa-chevron-up');
        });

        // Add active class to clicked nav item
        const navItems = document.querySelectorAll('.nav-item:not(.logout)');

        navItems.forEach(item => {
            item.addEventListener('click', function(e) {
                if (!this.querySelector('.submenu')) {
                    // Remove active class from all items
                    navItems.forEach(navItem => {
                        navItem.classList.remove('active');
                    });

                    // Add active class to clicked item
                    this.classList.add('active');
                }

                // Close sidebar on mobile after selection
                if (window.innerWidth < 992 && !this.querySelector('.submenu')) {
                    sidebar.classList.remove('show');
                    toggleBtn.classList.remove('active');
                    removeOverlay();
                }
            });
        });


        // Set current year in footer
        document.getElementById('currentYear').textContent = new Date().getFullYear();

        // Responsive adjustments
        function handleResize() {
            if (window.innerWidth >= 992) {
                sidebar.classList.remove('show');
                toggleBtn.classList.remove('active');
                removeOverlay();
            }
        }

        window.addEventListener('resize', handleResize);
    });



    // Image preview functionality
    document.getElementById('newsImage').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('imagePreview');
        const fileName = document.getElementById('fileName');

        if (file) {
            fileName.textContent = file.name;

            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            fileName.textContent = 'Belum ada file dipilih';
            preview.style.display = 'none';
        }
    });


</script>
@endsection
