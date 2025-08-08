<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil - SMK Al-Amien Tegal Prenduan</title>
    <link rel="shortcut icon" href="/image/logo2.png" type="image/x-icon">
    <style>
        :root {
            --primary-color: #2e7d32;
            --secondary-color: #4caf50;
            --light-color: #e8f5e9;
            --dark-color: #1b5e20;
            --accent-color: #81c784;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
            padding: 20px;
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .header {
            background-color: var(--primary-color);
            padding: 20px;
            text-align: center;
            color: white;
        }

        .logo {
            width: 100px;
            height: 100px;
            margin: 0 auto 15px;
            background-color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        .logo img {
            max-width: 80%;
            max-height: 80%;
        }

        .school-name {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .greeting {
            font-size: 1.2rem;
            margin: 20px 0;
            font-weight: 500;
        }

        .instructions {
            background-color: var(--light-color);
            padding: 15px;
            border-radius: 5px;
            margin: 20px;
            border-left: 5px solid var(--dark-color);
            animation: slideInLeft 0.5s ease-out;
            text-align: center;
        }

        @keyframes slideInLeft {
            from {
                transform: translateX(-20px);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .form-container {
            margin: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            overflow: hidden;
            position: relative;
        }

        .form-title {
            background-color: var(--dark-color);
            color: white;
            padding: 10px 15px;
            font-weight: bold;
            text-align: center;
        }

        .form-content {
            padding: 20px;
            display: flex;
            flex-wrap: wrap;
        }

        .form-left {
            flex: 1;
            min-width: 250px;
        }

        .form-group {
            margin-bottom: 15px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
        }

        .form-group label {
            width: 150px;
            font-weight: 500;
            color: black;
        }

        .form-group .form-field {
            flex: 1;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #f9f9f9;
            min-width: 200px;
        }

        .photo-container {
            width: 100px;
            height: 130px;
            border: 1px solid #ddd;
            background-color: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 20px;
            margin-top: 20px;
        }

        .photo-container img {
            max-width: 100%;
            max-height: 100%;
        }

        .button-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 30px 0;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-secondary {
            background-color: #616161;
            color: white;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
        }

        .btn:active {
            transform: translateY(0);
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #666;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .form-content {
                flex-direction: column;
            }

            .photo-container {
                margin: 20px auto;
            }

            .form-group label {
                width: 100%;
                margin-bottom: 5px;
            }

            .form-group .form-field {
                width: 100%;
            }

            .button-container {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                max-width: 300px;
                margin-bottom: 10px;
            }
        }

        /* Animation for print button */
        @keyframes bounce {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateY(0);
            }

            40% {
                transform: translateY(-15px);
            }

            60% {
                transform: translateY(-5px);
            }
        }

        .btn-print:hover {
            animation: bounce 1s;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="logo">
                <img src="{{ asset('assets/image/logo2.png') }}" alt="Logo SMK Al-Amien">
            </div>
            <div class="school-name">SMK Al-Amien Tegal Prenduan</div>
        </div>

        <div style="padding: 20px;">
            <h2 class="greeting">Selamat anda telah mendaftar sebagai Calon Peserta Didik Baru di SMK AL-Amien Tegal
                Prenduan</h2>

            <div class="instructions">
                Silahkan Download Formulir Data pendaftaran anda dengan menekan tombol Cetak Formulir yang ada di bagian
                bawah. Kemudian serahkan Formulir dan lakukan pembayaran ke Panitia PPDB di SMK Al-Amien Tegal Prenduan
                untuk melakukan Verifikasi pendaftaran.
            </div>

            <div class="form-container" id="formulir">
                <div class="form-title">Formulir Pendaftaran <br> SMK Al-Amien Tegal Prenduan</div>
                <div class="form-content">
                    <div class="form-left">
                        <!-- <div class="form-group">
                            <label>Nomor Registrasi:</label>
                            <div class="form-field" id="registration-number">PDB20230001</div>
                        </div> -->
                        <div class="form-group">
                            <label>Nama :</label>
                            <div class="form-field" id="student-name">{{ $ppdb->nama }}</div>
                        </div>

                        <div class="form-group">
                            <label>Te-Ta-La :</label>
                            <div class="form-field" id="birth-place-date">{{ $ppdb->tempat_lahir }},
                                {{ $ppdb->tanggal_lahir->format('d/m/Y') }}</div>
                        </div>

                        <div class="form-group">
                            <label>Alamat :</label>
                            <div class="form-field" id="address">{{ $ppdb->alamat }}</div>
                        </div>

                        <div class="form-group">
                            <label>Jenis Kelamin :</label>
                            <div class="form-field" id="jenis-kelamin">{{ $ppdb->jenis_kelamin }}</div>
                        </div>

                        <div class="form-group">
                            <label>Agama :</label>
                            <div class="form-field" id="agama">{{ $ppdb->agama }}</div>
                        </div>


                        <div class="form-group">
                            <label>Nomor Induk Kependudukan (NIK) :</label>
                            <div class="form-field" id="nik">{{ $ppdb->nik }}</div>
                        </div>

                        <div class="form-group">
                            <label>Nomor Induk Siswa Nasional (NISN) :</label>
                            <div class="form-field" id="nisn">{{ $ppdb->nisn }}</div>
                        </div>

                        <div class="form-group">
                            <label>Asal Sekolah :</label>
                            <div class="form-field" id="previous-school">{{ $ppdb->asal_sekolah }}</div>
                        </div>

                        <div class="form-group">
                            <label>Ayah :</label>
                            <div class="form-field" id="father-name">{{ ucwords($ppdb->nama_ayah) }}</div>
                        </div>

                        <div class="form-group">
                            <label>Pekerjaan Ayah :</label>
                            <div class="form-field" id="pekerjaan-ayah">{{ strtoupper($ppdb->pekerjaan_ayah) }}</div>
                        </div>

                        <div class="form-group">
                            <label>Ibu :</label>
                            <div class="form-field" id="mother-name">{{ ucwords($ppdb->nama_ibu) }}</div>
                        </div>
                        <div class="form-group">
                            <label>Pekerjaan Ibu :</label>
                            <div class="form-field" id="pekerjaan-ibu">{{ strtoupper($ppdb->pekerjaan_ibu) }}</div>
                        </div>

                        <div class="form-group">
                            <label>No HP :</label>
                            <div class="form-field" id="phone-number">{{ $ppdb->no_hp }}</div>
                        </div>

                        <div class="form-group">
                            <label>Jurusan :</label>
                            <div class="form-field" id="jurusan">{{ $ppdb->jurusan }}</div>
                        </div>
                    </div>


                    <div class="photo-container">
                        <!-- Ganti dengan path foto siswa yang sebenarnya -->
                        <img src="{{ asset('storage/' . $ppdb->foto) }}" alt="Foto Siswa 3x4" id="student-photo">
                    </div>
                </div>
            </div>

            <div class="button-container">
                <button class="btn btn-primary btn-print" id="print-btn">Cetak Formulir</button>
            </div>
            <div class="button-container">
                <button class="btn btn-secondary" id="home-btn"><a href="/"
                        style="text-decoration: none; color: white;">Kembali Ke Beranda Sekolah</a></button>
            </div>
        </div>

        <div class="footer">
            © 2025 SMK Al-Amien Tegal Prenduan.
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animasi saat tombol dihover
            const printBtn = document.getElementById('print-btn');
            const homeBtn = document.getElementById('home-btn');

            printBtn.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#1b5e20';
            });

            printBtn.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '#2e7d32';
            });

            homeBtn.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#424242';
            });

            homeBtn.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '#616161';
            });

            // Fungsi untuk kembali ke beranda
            homeBtn.addEventListener('click', function() {
                // Simulasi navigasi ke beranda
                alert('Anda akan kembali ke beranda sekolah.');
                // window.location.href = 'index.html'; // Uncomment ini untuk implementasi nyata
            });

            // Responsive adjustments
            function adjustLayout() {
                const container = document.querySelector('.container');
                if (window.innerWidth < 768) {
                    container.style.margin = '10px';
                } else {
                    container.style.margin = '0 auto';
                }
            }

            window.addEventListener('resize', adjustLayout);
            adjustLayout();
        });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script>
        document.getElementById("print-btn").addEventListener("click", async function() {
            const element = document.getElementById('formulir');
            if (!element) {
                console.error("formulir tidak ditemukan!");
                return;
            }

            const canvas = await html2canvas(element, {
                scale: 2,
                useCORS: true
            });

            const imgData = canvas.toDataURL('image/jpeg', 1.0);

            // Ukuran PDF (A4)
            const pdfWidth = 210; // mm
            const pdfHeight = 297; // mm

            // Ukuran gambar
            const imgProps = {
                width: pdfWidth,
                height: (canvas.height * pdfWidth) / canvas.width
            };

            // Buat PDF
            const {
                jsPDF
            } = window.jspdf;
            const pdf = new jsPDF('p', 'mm', 'a4');

            let heightLeft = imgProps.height;
            let position = 0;

            // Jika melebihi 1 halaman
            if (heightLeft > pdfHeight) {
                while (heightLeft > 0) {
                    pdf.addImage(imgData, 'JPEG', 0, position, imgProps.width, imgProps.height);
                    heightLeft -= pdfHeight;
                    position -= pdfHeight;

                    if (heightLeft > 0) {
                        pdf.addPage();
                    }
                }
            } else {
                // 1 halaman cukup
                pdf.addImage(imgData, 'JPEG', 0, 0, imgProps.width, imgProps.height);
            }

            // Simpan PDF
            pdf.save('formulir-ppdb.pdf');
        });
    </script>

</body>

</html>
