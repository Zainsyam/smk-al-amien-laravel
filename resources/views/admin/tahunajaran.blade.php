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
                            <a href="{{ url('admin/panel/tahunajaranedit') }}"
                                style="color: white; text-decoration: none;">Edit</a>
                        </button>
                        <form action="{{ url('admin/panel/tahunajaranhapus') }}" method="post"
                            onclick="confirm('Anda yakin ingin menghapus data Absensi dan Nilai sesuai tahun ajaran ini?')">
                            @csrf
                            @method('delete')
                            <button class="btn btn-danger animated delay-1">
                                <i class="fas fa-trash"></i>
                                Hapus / Reset
                            </button>
                        </form>
                    </div>

                    <!-- Tahun Pelajaran -->
                    <div class="detail-row">
                        <div class="detail-label">{{ $subtitle }}</div>
                        <div class="detail-value" id="tahun-value">{{ $data->tahun }}</div>
                    </div>

                    <!-- Semester -->
                    <div class="detail-row">
                        <div class="detail-label">Semester</div>
                        <div class="detail-value" id="semester-value">{{ $data->semester }}</div>
                    </div>

                    <!-- Naik Kelas TBSM -->
                    <div class="section-header">
                        <h2>Naik Kelas TBSM</h2>
                    </div>
                    <div class="search-filter-container">
                        <div class="filter-group animated delay-5">
                            <label class="dari">Dari</label>
                            <label for="darikelastbsm"> Kelas:</label>
                            <select id="darikelastbsm" name="darikelastbsm">
                                <option value="">Kelas/Jurusan</option>
                                @foreach ($fromOptions['TBSM'] ?? [] as $kelas)
                                    <option value="{{ $kelas->id }}">{{ $kelas->namakelas }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-group animated delay-5">
                            <label class="naik">Naik Ke</label>
                            <label for="naikkelastbsm"> Kelas:</label>
                            <select id="naikkelastbsm" name="naikkelastbsm">
                                <option value="">Kelas/Jurusan</option>
                                @foreach ($toOptions['TBSM'] ?? [] as $kelas)
                                    <option value="{{ $kelas->id }}">{{ $kelas->namakelas }}</option>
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
                            <select id="darikelasaphp" name="darikelasaphp">
                                <option value="">Kelas/Jurusan</option>
                                @foreach ($fromOptions['APHP'] ?? [] as $kelas)
                                    <option value="{{ $kelas->id }}">{{ $kelas->namakelas }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-group animated delay-5">
                            <label class="naik">Naik Ke</label>
                            <label for="naikkelasaphp"> Kelas:</label>
                            <select id="naikkelasaphp" name="naikkelasaphp">
                                <option value="">Kelas/Jurusan</option>
                                @foreach ($toOptions['APHP'] ?? [] as $kelas)
                                    <option value="{{ $kelas->id }}">{{ $kelas->namakelas }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const setupAutoUpdate = (jurusan) => {
                const dariSelect = document.querySelector(`#darikelas${jurusan.toLowerCase()}`);
                const naikSelect = document.querySelector(`#naikkelas${jurusan.toLowerCase()}`);

                const checkAndConfirm = async () => {
                    const dari = dariSelect.value;
                    const ke = naikSelect.value;

                    if (dari && ke) {
                        const dariText = dariSelect.options[dariSelect.selectedIndex].text;
                        const keText = naikSelect.options[naikSelect.selectedIndex].text;

                        const confirmed = confirm(
                            `Apakah Anda yakin ingin memindahkan siswa dari kelas "${dariText}" ke kelas "${keText}"?`
                        );

                        if (confirmed) {
                            try {
                                const response = await fetch(`/admin/panel/tahunajaranupdatesiswa`, {
                                    method: 'PUT',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({
                                        from: dari,
                                        to: ke
                                    })
                                });

                                const result = await response.json();
                                console.log(result);
                                alert(result.message || "Berhasil memperbarui kelas.");
                            } catch (error) {
                                console.error(error);
                                alert("Terjadi kesalahan saat memperbarui kelas.");
                            }
                        } else {
                            naikSelect.value = "";
                        }
                    }
                };

                dariSelect.addEventListener('change', checkAndConfirm);
                naikSelect.addEventListener('change', checkAndConfirm);
            };

            setupAutoUpdate('TBSM');
            setupAutoUpdate('APHP');
        });
    </script>
@endsection
