@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">{{ $title }}</h1>
        </div>

        <div class="horizontal-scroll">
            <div class="vertical-scroll">

                <div class="tahun-section">

                    <!-- Tombol Edit dan Hapus -->
                    <div class="action-buttons">
                        <button class="btn btn-primary animated delay-1">
                            <i class="fas fa-edit"></i>
                            <a href="{{ url('admin/panel/tahunajaranedit/1') }}"
                                style="color: white; text-decoration: none;">Edit</a>
                        </button>
                        <button class="btn btn-danger animated delay-1">
                            <i class="fas fa-trash"></i>
                            Hapus / Reset
                        </button>
                    </div>

                    <!-- Tahun Pelajaran -->
                    <div class="detail-row">
                        <div class="detail-label">{{ $subtitle }}</div>
                        <div class="detail-value" id="tahun-value">2025/2026</div>
                    </div>

                    <!-- Semester -->
                    <div class="detail-row">
                        <div class="detail-label">Semester</div>
                        <div class="detail-value" id="semester-value">Ganjil</div>
                    </div>

                    <!-- Naik Kelas TBSM -->
                    <div class="section-header">
                        <h2>Naik Kelas TBSM</h2>
                    </div>
                    <div class="search-filter-container">
                        <div class="filter-group animated delay-5">
                            <label class="dari">Dari</label>
                            <label for="darikelastbsm"> Kelas:</label>
                            <select id="darikelastbsm">
                                <option value="">Kelas/Jurusan</option>
                                @foreach ($key as $data )
                                <option value="{{ $data->kelasjurusan }}">{{ $data->kelasjurusan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-group animated delay-5">
                            <label class="naik">Naik Ke</label>
                            <label for="naikkelastbsm"> Kelas:</label>
                            <select id="naikkelastbsm">
                                <option value="">Kelas/Jurusan</option>
                                @foreach ($key as $data )
                                <option value="{{ $data->kelasjurusan }}">{{ $data->kelasjurusan }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Naik Kelas APHP -->
                    <div class="section-header">
                        <h2>Naik Kelas APHP</h2>
                    </div>
                    <div class="search-filter-container">
                        <div class="filter-group animated delay-5">
                            <label class="dari">Dari</label>
                            <label for="darikelasaphp"> Kelas:</label>
                            <select id="darikelasaphp">
                                <option value="">Kelas/Jurusan</option>
                                @foreach ($row as $data )
                                <option value="{{ $data->kelasjurusan }}">{{ $data->kelasjurusan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-group animated delay-5">
                            <label class="naik">Naik Ke</label>
                            <label for="naikkelasaphp"> Kelas:</label>
                            <select id="naikkelasaphp">
                                <option value="">Kelas/Jurusan</option>
                                @foreach ($row as $data )
                                <option value="{{ $data->kelasjurusan }}">{{ $data->kelasjurusan }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </main>
@endsection
