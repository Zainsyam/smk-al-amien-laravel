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


        /* Main Content */
        main {
            padding: 100px 0 0;
        }

        /* PPDB Form Section */
        .ppdb-section {
            background-color: rgb(6, 148, 6);
            padding: 50px 0;
        }

        .form-container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .form-title {
            text-align: center;
            margin-bottom: 30px;
            color: green;
            font-size: 2rem;
        }

        .form-group {
            margin-bottom: 20px;
            align-items: center;
            display: flex;
        }

        .form-label {
            width: 200px;
            font-weight: 500;
            color: var(--black);
            margin-right: 10px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-color);
        }

        .form-control {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            flex-direction: row;
            flex: 2;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(39, 174, 96, 0.2);
            outline: none;
        }

        .photo-preview-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            margin-top: 10px;
        }

        .photo-preview {
            width: 100px;
            height: 100px;
            border: 2px dashed #ccc;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .photo-preview img {
            max-width: 100%;
            max-height: 100%;
            display: none;
        }

        .form-note {
            font-size: 0.9rem;
            color: var(--text-light);
            margin-top: 30px;
            text-align: center;
        }

        .submit-btn {
            display: block;
            width: 200px;
            margin: 30px auto 0;
            padding: 12px;
            background-color: green;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .submit-btn:hover {
            background-color: rgb(59, 230, 59);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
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
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        /* Responsive Styles */
        @media (max-width: 992px) {
            .section-title h2 {
                font-size: 2rem;
            }

            .form-group {
                flex-direction: column;
                align-items: flex-start;
            }

            .form-label {
                width: 100%;
                margin-bottom: 8px;
                margin-right: 0;
            }

            .form-control,
            .file-input-container {
                width: 100%;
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

        }



        /* Responsive Styles */
        @media (max-width: 768px) {

            .form-container {
                padding: 30px 20px;
            }

            .form-title {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .school-name {
                font-size: 1.2rem;
            }

            .photo-preview-container {
                flex-direction: column;
                align-items: flex-start;
            }

            .submit-btn {
                width: 100%;
            }
        }
    </style>

    <main>
        <!-- PPDB Form Section -->
        <section id="ppdb" class="ppdb-section">
            <div class="container">
                <div class="form-container">
                    <h2 class="form-title">Daftar Siswa Baru <br> SMK Al-Amien Tegal Prenduan</h2>

                    <form id="ppdb-form" action="{{ url('ppdb/simpan') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Foto -->
                        <div class="form-group">
                            <label for="foto" class="form-label">Foto (3x4)</label>
                            <input type="file" name="foto" id="foto" class="form-control" accept="image/*"
                                required>
                            <div class="photo-preview-container">
                                <div class="photo-preview">
                                    <img id="preview-foto" src="#" alt="Preview Foto">
                                    <span id="no-photo-text">Preview Foto</span>
                                </div>
                                <span>Format JPG/PNG, maksimal 5MB</span>
                            </div>
                        </div>

                        <!-- Nama Lengkap -->
                        <div class="form-group">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                                class="form-control" placeholder="Masukkan Nama Nengkap" required>
                        </div>

                        <!-- Tempat, Tanggal Lahir -->
                        <div class="form-group">
                            <label for="birth" class="form-label">Tempat, Tanggal Lahir</label>
                            <input type="text" id="birthPlace" value="{{ old('tempat_lahir') }}" name="tempat_lahir"
                                class="form-control" placeholder="Masukkan tempat" style="flex: 1;" required>
                            <input type="date" id="birthDate" value="{{ old('tanggal_lahir') }}" name="tanggal_lahir"
                                class="form-control" required>
                        </div>

                        <!-- Alamat -->
                        <div class="form-group">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea id="alamat" name="alamat" class="form-control" rows="3"
                                placeholder="Masukkan alamat lengkap : RT/RW, Dusun, Desa, Kecamtan, Kabupaten" required>{{ old('alamat') }}</textarea>
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="form-group">
                            <label for="jenis-kelamin" class="form-label">Jenis Kelamin</label>
                            <select id="jenis-kelamin" name="jenis_kelamin" class="form-control" required>
                                <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan</option>
                            </select>
                        </div>

                        <!-- Agama -->
                        <div class="form-group">
                            <label for="agama" class="form-label">Agama</label>
                            <input type="text" id="agama" value="{{ old('agama') }}" name="agama"
                                class="form-control" rows="3" placeholder="Agama" required>
                        </div>

                        <!-- NIK -->
                        <div class="form-group">
                            <label for="nik" class="form-label">Nomor Induk Kependudukan (NIK)</label>
                            <input type="number" id="nik" value="{{ old('nik') }}" name="nik"
                                class="form-control" placeholder="Masukkan NIK" required>
                        </div>

                        <!-- NISN -->
                        <div class="form-group">
                            <label for="nisn" class="form-label">Nomor Induk Siswa Nasional (NISN)</label>
                            <input type="number" id="nisn" value="{{ old('nisn') }}" name="nisn"
                                class="form-control" placeholder="Masukkan NISN" required>
                        </div>

                        <!-- Asal Sekolah -->
                        <div class="form-group">
                            <label for="asal-sekolah" class="form-label">Asal Sekolah</label>
                            <input type="text" id="asal-sekolah" value="{{ old('asal_sekolah') }}" name="asal_sekolah"
                                class="form-control" placeholder="Masukkan asal sekolah" required>
                        </div>

                        <!-- Nama Ayah -->
                        <div class="form-group">
                            <label for="nama-ayah" class="form-label">Nama Ayah</label>
                            <input type="text" id="nama-ayah" value="{{ old('nama_ayah') }}" name="nama_ayah"
                                class="form-control" placeholder="Masukkan nama ayah" required>
                        </div>

                        <!-- Pekerjaan Ayah -->
                        <div class="form-group">
                            <label for="kerjayah" class="form-label">Pekerjaan Ayah</label>
                            <select id="kerjayah" name="pekerjaan_ayah" class="form-control" required>
                                <option value="" disabled selected>Pilih Pekerjaan</option>
                                <option value="pns" {{ old('pekerjaan_ayah') == 'pns' ? 'selected' : '' }}>Pegawai
                                    Negeri Sipil (PNS)</option>
                                <option value="ps" {{ old('pekerjaan_ayah') == 'ps' ? 'selected' : '' }}>Pegawai
                                    Swasta</option>
                                <option value="guru" {{ old('pekerjaan_ayah') == 'guru' ? 'selected' : '' }}>Guru
                                </option>
                                <option value="tni" {{ old('pekerjaan_ayah') == 'tni' ? 'selected' : '' }}>TNI/POLRI
                                </option>
                                <option value="petani" {{ old('pekerjaan_ayah') == 'petani' ? 'selected' : '' }}>Petani
                                </option>
                                <option value="nelayan" {{ old('pekerjaan_ayah') == 'nelayan' ? 'selected' : '' }}>Nelayan
                                </option>
                                <option value="wiraswasta" {{ old('pekerjaan_ayah') == 'wiraswasta' ? 'selected' : '' }}>
                                    Wiraswasta</option>
                                <option value="wirausaha" {{ old('pekerjaan_ayah') == 'wirausaha' ? 'selected' : '' }}>
                                    Wirausaha</option>
                            </select>
                        </div>

                        <!-- Nama Ibu -->
                        <div class="form-group">
                            <label for="nama-ibu" class="form-label">Nama Ibu</label>
                            <input type="text" name="nama_ibu" value="{{ old('nama_ibu') }}" id="nama-ibu"
                                class="form-control" placeholder="Masukkan nama ibu" required>
                        </div>

                        <!-- Pekerjaan Ibu -->
                        <div class="form-group">
                            <label for="kerjaibu" class="form-label">Pekerjaan Ibu</label>
                            <select id="kerjaibu" name="pekerjaan_ibu" class="form-control" required>
                                <option value="" disabled selected>Pilih Pekerjaan</option>
                                <option value="pns" {{ old('pekerjaan_ibu') == 'pns' ? 'selected' : '' }}>Pegawai
                                    Negeri Sipil (PNS)</option>
                                <option value="ps" {{ old('pekerjaan_ibu') == 'ps' ? 'selected' : '' }}>Pegawai
                                    Swasta</option>
                                <option value="guru" {{ old('pekerjaan_ibu') == 'guru' ? 'selected' : '' }}>Guru
                                </option>
                                <option value="tni" {{ old('pekerjaan_ibu') == 'tni' ? 'selected' : '' }}>TNI/POLRI
                                </option>
                                <option value="petani" {{ old('pekerjaan_ibu') == 'petani' ? 'selected' : '' }}>Petani
                                </option>
                                <option value="irt" {{ old('pekerjaan_ibu') == 'irt' ? 'selected' : '' }}>Ibu Rumah
                                    Tangga</option>
                                <option value="wiraswasta" {{ old('pekerjaan_ibu') == 'wiraswasta' ? 'selected' : '' }}>
                                    Wiraswasta</option>
                                <option value="wirausaha" {{ old('pekerjaan_ibu') == 'wirausaha' ? 'selected' : '' }}>
                                    Wirausaha</option>>
                            </select>
                        </div>

                        <!-- Nomor HP -->
                        <div class="form-group">
                            <label for="no-hp" class="form-label">Nomor HP (WhatsApp)</label>
                            <input type="tel" id="no-hp" value="{{ old('no_hp') }}" name="no_hp"
                                class="form-control" placeholder="Masukkan nomor HP" required>
                        </div>

                        <!-- Jurusan -->
                        <div class="form-group">
                            <label for="jurusan" class="form-label">Jurusan</label>
                            <select id="jurusan" name="jurusan" class="form-control" required>
                                <option value="" disabled selected>Pilih Jurusan</option>
                                <option value="APHP" {{ old('jurusan') == 'APHP' ? 'selected' : '' }}>Agribisnis
                                    Pengolahan Hasil Pertanian (APHP)</option>
                                <option value="TBSM" {{ old('jurusan') == 'TBSM' ? 'selected' : '' }}>Teknik Berbasis
                                    Sepeda Motor (TBSM)</option>
                            </select>
                        </div>

                        <!-- Kartu Keluarga -->
                        <div class="form-group">
                            <label for="kk" class="form-label">Kartu Keluarga (KK)</label>
                            <input type="file" id="kk" name="kk" class="form-control"
                                accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>


                        <!-- Akta Kelahiran -->
                        <div class="form-group">
                            <label for="akta" class="form-label">Akta Kelahiran</label>
                            <input type="file" id="akta" name="akta" class="form-control"
                                accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>

                        <!-- Ijazah/SKL -->
                        <div class="form-group">
                            <label for="ijazah" class="form-label">Ijazah atau Surat Keterangan Lulus (SKL)</label>
                            <input type="file" id="ijazah" name="ijazah" class="form-control"
                                accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>

                        <p class="form-note">*Dimohon untuk cek kembali formulir pendaftaran yang telah diisi diatas</p>

                        <button type="submit" class="submit-btn">Daftar</button>
                    </form>
                </div>
            </div>
        </section>
    </main>
    <script>
        const fotoInput = document.getElementById('foto');
        const fotoPreview = document.getElementById('preview-foto');
        const noPhotoText = document.getElementById('no-photo-text');

        fotoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();

                reader.addEventListener('load', function() {
                    fotoPreview.src = this.result;
                    fotoPreview.style.display = 'block';
                    noPhotoText.style.display = 'none';
                });

                reader.readAsDataURL(file);
            } else {
                fotoPreview.src = '#';
                fotoPreview.style.display = 'none';
                noPhotoText.style.display = 'block';
            }
        });
    </script>
@endsection
