@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Dashboard</h1>
        </div>

        <div class="horizontal-scroll">
            <div class="vertical-scroll">

                <div class="stats-grid">
                    <div class="stat-card animated delay-1">
                        <div class="stat-title">Tahun Pelajaran</div>
                        <div class="stat-value">(Isi Tahun)</div>
                        <i class="fas fa-school stat-icon"></i>
                    </div>
                    <div class="stat-card animated delay-1">
                        <div class="stat-title">Semester</div>
                        <div class="stat-value">(Isi Ganjil/genap)</div>
                        <i class="fas fa-clock stat-icon"></i>
                    </div>
                    <div class="stat-card animated delay-1">
                        <div class="stat-title">Total Siswa</div>
                        <div class="stat-value">20</div>
                        <i class="fas fa-user-graduate stat-icon"></i>
                    </div>


                    <div class="stat-card animated delay-3">
                        <div class="stat-title">Siswa TBSM</div>
                        <div class="stat-value">412</div>
                        <i class="fas fa-car stat-icon"></i>
                    </div>

                    <div class="stat-card animated delay-4">
                        <div class="stat-title">Siswa APHP</div>
                        <div class="stat-value">326</div>
                        <i class="fas fa-utensils stat-icon"></i>
                    </div>

                    <div class="stat-card animated delay-2">
                        <div class="stat-title">Guru</div>
                        <div class="stat-value">78</div>
                        <i class="fas fa-chalkboard-teacher stat-icon"></i>
                    </div>

                    <div class="stat-card animated delay-8">
                        <div class="stat-title">PPDB Pendaftar</div>
                        <div class="stat-value">24</div>
                        <i class="fas fa-user-plus stat-icon"></i>
                    </div>
                </div>
            </div>

    </main>
@endsection
