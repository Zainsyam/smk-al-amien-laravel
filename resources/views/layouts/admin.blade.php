<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIAS SMK Al-Amien Tegal Prenduan</title>
    <link rel="shortcut icon" href="{{ asset('assets/image/logo2.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.1/dist/sweetalert2.min.css">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

    <style>
        .text-danger {
            color: red;
        }

        .btn-hidden {
            display: none !important;
        }
    </style>
    @yield('styles')
</head>

<body>
    <header>
        <div class="user-info">
            <div class="user-avatar">
                @php
                    $user = auth()->user();
                    if (
                        $user->siswa &&
                        $user->siswa->photo &&
                        file_exists(public_path('uploads/foto/' . $user->siswa->photo))
                    ) {
                        $url = asset('uploads/foto/' . $user->siswa->photo);
                    } elseif (
                        $user->guru &&
                        $user->guru->photo &&
                        file_exists(public_path('uploads/foto/' . $user->guru->photo))
                    ) {
                        $url = asset('uploads/foto/' . $user->guru->photo);
                    } elseif (
                        $user->staff &&
                        $user->staff->photo &&
                        file_exists(public_path('uploads/foto/' . $user->staff->photo))
                    ) {
                        $url = asset('uploads/foto/' . $user->staff->photo);
                    } elseif (
                        $user->walikelas &&
                        $user->walikelas->guru &&
                        $user->walikelas->guru->photo &&
                        file_exists(public_path('uploads/foto/' . $user->walikelas->guru->photo))
                    ) {
                        $url = asset('uploads/foto/' . $user->walikelas->guru->photo);
                    } else {
                        $url = asset('uploads/foto/default.png');
                    }
                @endphp

                <img src="{{ $url }}" alt="User Avatar">
            </div>
            <div class="user-details">
                @if ($siswa = $user->siswa)
                    <div class="user-name">{{ ucwords($siswa->name) }}</div>
                    <div class="user-role">{{ $siswa->nis }}</div>
                    <div class="user-role">{{ $siswa->kelas->namakelas }}</div>
                @elseif ($guru = $user->guru)
                    <div class="user-name">{{ $guru->name }}</div>
                    <div class="user-role">{{ $guru->nig }}</div>
                    <div class="user-role">{{ $guru->matapelajaran }}</div>
                @elseif ($staff = $user->staff)
                    <div class="user-name">{{ $staff->name }}</div>
                    <div class="user-role">{{ $staff->nig }}</div>
                    <div class="user-role">{{ $staff->status }}</div>
                @elseif ($walikelas = $user->walikelas)
                    <div class="user-name">{{ $walikelas->name }}</div>
                    <div class="user-role">{{ $walikelas->nig }}</div>
                    <div class="user-role">Wali Kelas {{ $walikelas->kelas->namakelas }}</div>
                @endif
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
                @if (auth()->user()->role == 'Admin')
                    <li class="nav-item {{ Request::is('panel') ? 'active' : '' }}">
                        <a href="{{ url('panel') }}">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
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
                    <li class="nav-item {{ Request::is('guru/jadwalmengajar*') ? 'active' : '' }}">
                        <a href="{{ url('guru/jadwalmengajar') }}">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Jadwal Mengajar</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('guru/inputnilai*') ? 'active' : '' }}">
                        <a href="{{ url('guru/inputnilai') }}">
                            <i class="fas fa-book-open"></i>
                            <span>Input Nilai</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('guru/nilaiafektif*') ? 'active' : '' }}">
                        <a href="{{ url('guru/nilaiafektif') }}">
                            <i class="fas fa-book-open"></i>
                            <span>Nilai Afektif & Psikomotorik</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('guru/absensisiswa*') ? 'active' : '' }}">
                        <a href="{{ url('guru/absensisiswa') }}">
                            <i class="fas fa-book"></i>
                            <span>Absensi Siswa</span>
                        </a>
                    </li>
                @endif

                @if (auth()->user()->role == 'Wali Kelas')
                    <li class="nav-item {{ Request::is('panel') ? 'active' : '' }}">
                        <a href="{{ url('panel') }}">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('walikelas/rekapabsensi*') ? 'active' : '' }}">
                        <a href="{{ url('walikelas/rekapabsensi') }}">
                            <i class="fas fa-book-open"></i>
                            <span>Rekap Absensi</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('walikelas/nilaisiswa*') ? 'active' : '' }}">
                        <a href="{{ url('walikelas/nilaisiswa') }}">
                            <i class="fas fa-book"></i>
                            <span>Nilai Siswa</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('walikelas/afektifpsikomotorik*') ? 'active' : '' }}">
                        <a href="{{ url('walikelas/afektifpsikomotorik') }}">
                            <i class="fas fa-book"></i>
                            <span>Afektif & Psikomotorik Siswa</span>
                        </a>
                    </li>
                @endif

                @if (auth()->user()->role == 'Siswa')
                    <li class="nav-item {{ Request::is('panel') ? 'active' : '' }}">
                        <a href="{{ url('panel') }}">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('siswa/datapribadi*') ? 'active' : '' }}">
                        <a href="{{ url('siswa/datapribadi') }}">
                            <i class="fas fa-user"></i>
                            <span>Data Pribadi</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('siswa/rekapabsensi*') ? 'active' : '' }}">
                        <a href="{{ url('siswa/rekapabsensi') }}">
                            <i class="fas fa-book"></i>
                            <span>Rekap Absensi</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('siswa/jadwal*') ? 'active' : '' }}">
                        <a href="{{ url('siswa/jadwal') }}">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Jadwal Pelajaran</span>
                        </a>
                    </li>
                @endif

                <li class="nav-item logout">
                    <a href="{{ url('login') }}">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Log Out</span>
                    </a>
                </li>
            </ul>
            
        </nav>

        @yield('content')
    </div>

    <footer>
        <p>Hak Cipta &copy; {{ date('Y') }} SMK Al-Amien Tegal Prenduan. All Rights Reserved.</p>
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

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables core -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

    <!-- Ekspor dependencies -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#datatable').DataTable();

            const title = "{{ $titleExport ?? 'Data Kelas' }}";

            let exportExcel = $('#dataExcel').DataTable({
                dom: 't',
                paging: false,
                searching: false,
                info: false,
                ordering: false,
                buttons: [{
                    extend: 'excelHtml5',
                    className: 'btn-hidden-excel',
                    text: 'Export Excel',
                    title: title,
                    exportOptions: {
                        columns: ':visible'
                    }
                }],
                responsive: true
            });

            let exportExcelFull = $('#dataExcelFull').DataTable({
                dom: 'frtip',
                buttons: [{
                    extend: 'excelHtml5',
                    className: 'btn-hidden-excel',
                    text: 'Export Excel',
                    title: title,
                    exportOptions: {
                        columns: function(idx, data, node) {
                            return idx < $('#dataExcelFull thead th').length - 1;
                        },
                        format: {
                            body: function(data, row, column, node) {
                                const img = $('img', node);
                                if (img.length) {
                                    return img.attr('src');
                                }

                                return $(node).text().trim();
                            }
                        }
                    }
                }],
                responsive: true
            });

            let table = $('#attendance-table').DataTable({
                dom: 't',
                paging: false,
                searching: false,
                info: false,
                ordering: false,
                buttons: [{
                    extend: 'print',
                    className: 'btn-hidden',
                    text: 'Cetak PDF',
                    title: '',
                    customize: function(win) {
                        const header = document.getElementById('custom-header').innerHTML;

                        $(win.document.body)
                            .prepend('<div style="text-align:center; margin-bottom:20px;">' +
                                header + '</div>');

                        let css = `
                            th, td {
                                border: 1px solid #1B5E20 !important; /* border sama dengan warna bg */
                            }
                            th {
                                background-color: #1B5E20 !important;
                                color: white !important;
                                font-weight: bold;
                                -webkit-print-color-adjust: exact !important;
                                print-color-adjust: exact !important;
                            }
                            table {
                                border-collapse: collapse !important;
                                width: 100% !important;
                                font-size: 10pt;
                            }
                        `;

                        const ths = $(win.document.body).find('table thead tr th');
                        const lastThText = ths.last().text().trim().toLowerCase();

                        if (lastThText === 'aksi') {
                            css += `
                                th:last-child,
                                td:last-child {
                                    display: none !important;
                                }
                            `;
                        }

                        const style = win.document.createElement('style');
                        style.innerHTML = css;
                        win.document.head.appendChild(style);
                    }
                }],
                responsive: true
            });

            let ppdb = $('#dataPpdb').DataTable({
                dom: 'frtip',
                buttons: [{
                    extend: 'excelHtml5',
                    text: 'Export ke Excel',
                    title: 'Data PPDB',
                    className: 'btn-hidden-excel',
                    exportOptions: {
                        columns: function(idx, data, node) {
                            return idx < $('#dataPpdb thead th').length - 1;
                        },
                        format: {
                            body: function(data, row, column, node) {
                                const link = $('a', node);
                                if (link.length) {
                                    return link.attr('href');
                                }

                                const img = $('img', node);
                                if (img.length) {
                                    return img.attr('src');
                                }

                                const span = $('button span', node);
                                if (span.length) {
                                    return span.text()
                                        .trim();
                                }

                                return $(node).text().trim();
                            }
                        }
                    }
                }]
            });

            $('#exportPpdb').on('click', function() {
                ppdb.button('.buttons-excel').trigger();
            });


            $('#cetakAbsensi').on('click', function() {
                table.button('.buttons-print').trigger();
            });

            $('#exportExcel').on('click', function() {
                exportExcel.button('.buttons-excel').trigger();
            });

            $('#exportExcelFull').on('click', function() {
                exportExcelFull.button('.buttons-excel').trigger();
            });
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

            if (userMenuBtn) {
                userMenuBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    userMenuSubmenu.classList.toggle('show');
                    userMenuArrow.classList.toggle('fa-chevron-down');
                    userMenuArrow.classList.toggle('fa-chevron-up');
                });
            }

            if (dataMasterBtn) {
                dataMasterBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    dataMasterSubmenu.classList.toggle('show');
                    dataMasterArrow.classList.toggle('fa-chevron-down');
                    dataMasterArrow.classList.toggle('fa-chevron-up');
                });
            }

            if (profilBtn) {
                profilBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    profilSubmenu.classList.toggle('show');
                    profilArrow.classList.toggle('fa-chevron-down');
                    profilArrow.classList.toggle('fa-chevron-up');
                });
            }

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
            // document.getElementById('currentYear').textContent = new Date().getFullYear();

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
