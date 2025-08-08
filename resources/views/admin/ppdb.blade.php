@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Halaman PPDB</h1>
        </div>

        <div class="horizontal-scroll">
            <div class="vertical-scroll">

                <div class="ppdb-status">
                    <h3>STATUS PPDB</h3>
                    <div class="switch-container">
                        <span class="switch-label">TUTUP PPDB</span>
                        <label class="switch">
                            <input type="checkbox" name="status" id="ppdbToggle"
                                {{ $profil->status_ppdb ? 'checked' : '' }}>
                            <span class="slider"></span>
                        </label>
                        <span class="switch-label">BUKA PPDB</span>
                    </div>
                </div>

                <!-- PPDB Info Section -->
                <div class="ppdb-section">
                    <div class="section-header">
                        <h2>PPDB</h2>
                    </div>

                    <button class="btn btn-primary btn-center"><a href="{{ url('admin/panel/ppdbedit') }}"
                            style="text-decoration: none; color: white;"><i class="fas fa-edit"></i> Edit PPDB</a></button>

                    <div class="ppdb-info">
                        <h3 class="ppdb-title">{{ $profil->kalimat_ppdb }}</h3>
                        <p class="ppdb-desc">
                            {{ $profil->keterangan_ppdb }}
                        </p>
                    </div>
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

        // Animation for steps
        const steps = document.querySelectorAll('.process-step');
        steps.forEach((step, index) => {
            step.style.animation = `fadeIn 0.5s ease ${index * 0.1}s forwards`;
            step.style.opacity = '0';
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

        // PPDB Toggle Switch
        const ppdbToggle = document.getElementById('ppdbToggle');
        ppdbToggle.addEventListener('change', function() {
            const isOpen = this.checked;

            fetch('/admin/panel/ppdbstatus', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    },
                    body: JSON.stringify({
                        status_ppdb: isOpen ? '1' : '0'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    alert(isOpen ? 'PPDB DI BUKA!' : 'PPDB DI TUTUP!');
                })
                .catch(error => {
                    alert('Terjadi kesalahan!');
                    console.error('Error:', error);
                });
        });
    </script>
@endsection
