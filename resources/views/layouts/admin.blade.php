<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAS SMK Al-Amien Tegal Prenduan</title>
    <link rel="shortcut icon" href="/image/logo2.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.1/dist/sweetalert2.min.css">
    <style>
        .text-danger{
            color: red;
        }
    </style>

</head>

<body>
    <header>
        <div class="user-info">
            <div class="user-avatar">
                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User Avatar">
            </div>
            <div class="user-details">
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->nig }}</div>
                <div class="user-role">{{ auth()->user()->status }}</div>
            </div>
        </div>

        <div class="school-info">
            <div class="school-name">SMK Al-Amien Tegal</div>
        </div>

        <button class="toggle-btn" id="toggleBtn">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </header>

    <div class="main-container">
        <nav class="sidebar" id="sidebar">
            <ul class="nav-menu">
                <li class="nav-item {{ Request::is('panel') ? 'active' : '' }}">
                    <a href="{{ url('panel') }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                @if (auth()->user()->role == 'Admin')
                    <li class="nav-item">
                        <a href="#" id="userMenuBtn">
                            <i class="fas fa-users-cog"></i>
                            <span>Kelola User</span>
                            <i class="fas fa-chevron-down ml-auto" id="userMenuArrow"></i>
                        </a>
                        <ul class="submenu" id="userMenuSubmenu">
                            <li class="nav-item {{ Request::is('admin/panel/admin*') ? 'active' : '' }}">
                                <a href="{{ url('admin/panel/admin') }}">
                                    <i class="fas fa-user-shield"></i>
                                    <span>User Admin</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Request::is('admin/panel/guru*') ? 'active' : '' }}">
                                <a href="{{ url('admin/panel/guru') }}">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                    <span>User Guru</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Request::is('admin/panel/walikelas*') ? 'active' : '' }}">
                                <a href="{{ url('admin/panel/walikelas') }}">
                                    <i class="fas fa-user-tie"></i>
                                    <span>Wali Kelas</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Request::is('admin/panel/siswa*') ? 'active' : '' }}">
                                <a href="{{ url('admin/panel/siswa') }}">
                                    <i class="fas fa-user-graduate"></i>
                                    <span>User Siswa</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="#" id="dataMasterBtn">
                            <i class="fas fa-database"></i>
                            <span>Data Master</span>
                            <i class="fas fa-chevron-down ml-auto" id="dataMasterArrow"></i>
                        </a>
                        <ul class="submenu" id="dataMasterSubmenu">
                            <li class="nav-item {{ Request::is('admin/panel/datastaff*') ? 'active' : '' }}">
                                <a href="{{ url('admin/panel/datastaff') }}">
                                    <i class="fas fa-user-tie"></i>
                                    <span>Data Staff Sekolah</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Request::is('admin/panel/dataguru*') ? 'active' : '' }}">
                                <a href="{{ url('admin/panel/dataguru') }}">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                    <span>Data Guru</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Request::is('admin/panel/datawalikelas*') ? 'active' : '' }}">
                                <a href="{{ url('admin/panel/datawalikelas') }}">
                                    <i class="fas fa-user-tie"></i>
                                    <span>Data Wali Kelas</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Request::is('admin/panel/datasiswa*') ? 'active' : '' }}">
                                <a href="{{ url('admin/panel/datasiswa') }}">
                                    <i class="fas fa-user-graduate"></i>
                                    <span>Data Siswa</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item {{ Request::is('admin/panel/tahunajaran*') ? 'active' : '' }}">
                        <a href="{{ url('admin/panel/tahunajaran') }}">
                            <i class="fas fa-book-open"></i>
                            <span>Tahun Pelajaran</span>
                        </a>
                    </li>

                    <li class="nav-item {{ Request::is('admin/panel/matapelajaran*') ? 'active' : '' }}">
                        <a href="{{ url('admin/panel/matapelajaran') }}">
                            <i class="fas fa-book"></i>
                            <span>Mata Pelajaran</span>
                        </a>
                    </li>

                    <li class="nav-item {{ Request::is('admin/panel/jadwalpelajaran*') ? 'active' : '' }}">
                        <a href="{{ url('admin/panel/jadwalpelajaran') }}">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Jadwal Pelajaran</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('admin/panel/datakelas*') ? 'active' : '' }}">
                        <a href="{{ url('admin/panel/datakelas') }}">
                            <i class="fas fa-school"></i>
                            <span>Data Kelas</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" id="profilBtn">
                            <i class="fas fa-info-circle"></i>
                            <span>Profil Sekolah</span>
                            <i class="fas fa-chevron-down ml-auto" id="profilArrow"></i>
                        </a>
                        <ul class="submenu" id="profilSubmenu">
                            <li class="nav-item {{ Request::is('admin/panel/beranda*') ? 'active' : '' }}">
                                <a href="{{ url('admin/panel/beranda') }}">
                                    <i class="fas fa-home"></i>
                                    <span>Beranda</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Request::is('admin/panel/profil*') ? 'active' : '' }}">
                                <a href="{{ url('admin/panel/profil') }}">
                                    <i class="fas fa-school"></i>
                                    <span>Profil</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Request::is('admin/panel/jurusan*') ? 'active' : '' }}">
                                <a href="{{ url('admin/panel/jurusan') }}">
                                    <i class="fas fa-graduation-cap"></i>
                                    <span>Jurusan & Ekstrakurikuler</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Request::is('admin/panel/ppdb*') ? 'active' : '' }}">
                                <a href="{{ url('admin/panel/ppdb') }}">
                                    <i class="fas fa-user-plus"></i>
                                    <span>PPDB</span>
                                </a>
                            </li>

                        </ul>
                    </li>

                    <li class="nav-item {{ Request::is('admin/panel/datappdb*') ? 'active' : '' }}">
                        <a href="{{ url('admin/panel/datappdb') }}">
                            <i class="fas fa-user-plus"></i>
                            <span>PPDB</span>
                        </a>
                    </li>
                @endif

                @if (auth()->user()->role == 'Guru')
                    <li class="nav-item {{ Request::is('panel/jammengajar*') ? 'active' : '' }}">
                        <a href="{{ url('admin/panel/jammengajar') }}">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Jadwal Mengajar</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('panel/inputnilai*') ? 'active' : '' }}">
                        <a href="{{ url('admin/panel/inputnilai') }}">
                            <i class="fas fa-book-open"></i>
                            <span>Input Nilai</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('panel/nilaiaktif*') ? 'active' : '' }}">
                        <a href="{{ url('admin/panel/nilaiaktif') }}">
                            <i class="fas fa-book-open"></i>
                            <span>Nilai Afektif & Psikomotorik</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('panel/absensiswa*') ? 'active' : '' }}">
                        <a href="{{ url('admin/panel/absensiswa') }}">
                            <i class="fas fa-book"></i>
                            <span>Absensi Siswa</span>
                        </a>
                    </li>
                @endif

                @if (auth()->user()->role == 'Wali Kelas')
                    <li class="nav-item {{ Request::is('panel/rekapabsensi*') ? 'active' : '' }}">
                        <a href="{{ url('admin/panel/rekapabsensi') }}">
                            <i class="fas fa-book-open"></i>
                            <span>Rekap Absensi</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('panel/nilaisiswa*') ? 'active' : '' }}">
                        <a href="{{ url('admin/panel/nilaisiswa') }}">
                            <i class="fas fa-book"></i>
                            <span>Nilai Siswa</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('panel/afektifpsikomotorik*') ? 'active' : '' }}">
                        <a href="{{ url('admin/panel/afektifpsikomotorik') }}">
                            <i class="fas fa-book"></i>
                            <span>Afektif & Psikomotorik Siswa</span>
                        </a>
                    </li>
                @endif

                @if (auth()->user()->role == 'Siswa')
                    <li class="nav-item {{ Request::is('panel/datapribadi*') ? 'active' : '' }}">
                        <a href="{{ url('admin/panel/datapribadi') }}">
                            <i class="fas fa-user"></i>
                            <span>Data Pribadi</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('panel/rekapabsensi*') ? 'active' : '' }}">
                        <a href="{{ url('admin/panel/rekapabsensi') }}">
                            <i class="fas fa-book"></i>
                            <span>Rekap Absensi</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('panel/jadwalpelajaran*') ? 'active' : '' }}">
                        <a href="{{ url('admin/panel/jadwalpelajaran') }}">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Jadwal Pelajaran</span>
                        </a>
                    </li>
                @endif

                <li class="nav-item logout">
                    <a href="{{ url('logout') }}">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Log Out</span>
                    </a>
                </li>
            </ul>
            <!-- <div class="sidebar-footer">
                Versi 1.0.0
            </div> -->
        </nav>

        @yield('content')
    </div>

    <footer>
        <p>Hak Cipta &copy; <span id="currentYear"></span> SMK Al-Amien Tegal Prenduan. All Rights Reserved.</p>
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

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#datatable').DataTable();
        });
    </script>

    @yield('script')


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

            // const mapelBtn = document.getElementById('mapelBtn');
            // const mapelSubmenu = document.getElementById('mapelSubmenu');
            // const mapelArrow = document.getElementById('mapelArrow');

            // const jadwalBtn = document.getElementById('jadwalBtn');
            // const jadwalSubmenu = document.getElementById('jadwalSubmenu');
            // const jadwalArrow = document.getElementById('jadwalArrow');

            // const kelasBtn = document.getElementById('kelasBtn');
            // const kelasSubmenu = document.getElementById('kelasSubmenu');
            // const kelasArrow = document.getElementById('kelasArrow');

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

        // Smooth scrolling for content
        const content = document.querySelector('.content');
        content.addEventListener('wheel', function(e) {
            if (e.deltaY > 0 && this.scrollTop + this.clientHeight >= this.scrollHeight - 10) {
                this.scrollTo({
                    top: this.scrollHeight,
                    behavior: 'smooth'
                });
            } else if (e.deltaY < 0 && this.scrollTop <= 10) {
                this.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
        });
    </script>
</body>

</html>
