<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Informasi PMB | Universitas Aksara</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root {
    --oxford-blue: #002147;
    --oxford-gold: #9B8C5C;
    --oxford-light: #F5F3EF;
    --oxford-gray: #4A5568;
    --oxford-border: #E2E8F0;
    --oxford-white: #FFFFFF;
    --oxford-accent: #1E3A6F;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    background-color: var(--oxford-white);
    color: var(--oxford-gray);
    overflow-x: hidden;
}

h1, h2, h3, h4, h5, .navbar-brand, header h1 {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 600;
    letter-spacing: -0.02em;
}

::-webkit-scrollbar {
    width: 8px;
}
::-webkit-scrollbar-track {
    background: var(--oxford-light);
}
::-webkit-scrollbar-thumb {
    background: var(--oxford-blue);
    border-radius: 20px;
}

/* NAVBAR - sama seperti halaman utama */
.navbar {
    background: rgba(255, 255, 255, 0.96);
    padding: 18px 0;
    transition: all 0.4s ease;
    border-bottom: 1px solid rgba(155, 140, 92, 0.3);
    backdrop-filter: blur(8px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.02);
}

.navbar.scrolled {
    padding: 10px 0;
    background: rgba(255,255,255,0.98);
    box-shadow: 0 8px 25px rgba(0,33,71,0.05);
}

.navbar-brand {
    font-weight: 700;
    font-size: 1.8rem;
    color: var(--oxford-blue) !important;
    letter-spacing: -0.5px;
    font-family: 'Cormorant Garamond', serif;
    background: linear-gradient(135deg, var(--oxford-blue), var(--oxford-accent));
    background-clip: text;
    -webkit-background-clip: text;
    color: transparent !important;
}

.navbar .nav-link {
    color: var(--oxford-gray) !important;
    font-weight: 500;
    font-size: 0.9rem;
    padding: 8px 18px !important;
    transition: all 0.3s;
    font-family: 'Inter', sans-serif;
    border-radius: 40px;
}

.navbar .nav-link:hover {
    color: var(--oxford-blue) !important;
    background: rgba(0,33,71,0.04);
}

.navbar .btn-login {
    background: transparent;
    color: var(--oxford-blue) !important;
    border: 1.5px solid var(--oxford-blue);
    padding: 8px 28px;
    border-radius: 40px;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.3s;
    margin-left: 15px;
    letter-spacing: 0.5px;
}

.navbar .btn-login:hover {
    background: var(--oxford-blue);
    color: white !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(0,33,71,0.15);
}

/* HEADER - soft, rounded */
header {
    background: linear-gradient(120deg, var(--oxford-light) 0%, #FFFFFF 100%);
    padding: 140px 20px 60px;
    text-align: center;
    position: relative;
    border-radius: 0 0 48px 48px;
    margin-bottom: 40px;
}

header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--oxford-gold), var(--oxford-blue));
}

header h1 {
    font-size: 3rem;
    font-weight: 700;
    color: var(--oxford-blue);
    margin-bottom: 15px;
}

header p {
    font-size: 1.1rem;
    color: var(--oxford-gray);
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
}

/* NAV TABS - softer design */
.nav-tabs {
    justify-content: center;
    border-bottom: none;
    margin-bottom: 30px;
    gap: 10px;
    flex-wrap: wrap;
}

.nav-tabs .nav-link {
    border: none;
    color: var(--oxford-gray);
    font-weight: 500;
    font-size: 0.9rem;
    padding: 10px 28px;
    border-radius: 60px;
    background: var(--oxford-light);
    transition: all 0.3s;
    font-family: 'Inter', sans-serif;
}

.nav-tabs .nav-link:hover {
    background: rgba(155, 140, 92, 0.15);
    color: var(--oxford-blue);
}

.nav-tabs .nav-link.active {
    background: var(--oxford-blue);
    color: white;
    box-shadow: 0 6px 14px rgba(0,33,71,0.2);
}

/* TAB CONTENT - card style rounded */
.tab-content {
    background: var(--oxford-white);
    border-radius: 32px;
    padding: 40px 38px;
    box-shadow: 0 12px 30px rgba(0,33,71,0.05);
    border: 1px solid rgba(155, 140, 92, 0.2);
    margin-bottom: 50px;
}

.tab-content h5 {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 700;
    font-size: 1.6rem;
    color: var(--oxford-blue);
    margin-bottom: 28px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.tab-content h5 i {
    color: var(--oxford-gold);
    font-size: 1.6rem;
}

/* Step styling */
.step {
    display: flex;
    align-items: flex-start;
    gap: 18px;
    margin-bottom: 20px;
    padding: 8px 0;
    border-bottom: 1px dashed rgba(155, 140, 92, 0.2);
}

.step:last-child {
    border-bottom: none;
}

.step .icon-step {
    background: var(--oxford-blue);
    color: white;
    font-weight: 600;
    border-radius: 50%;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-family: 'Inter', sans-serif;
    font-size: 1rem;
}

.step p {
    margin: 0;
    font-size: 0.98rem;
    line-height: 1.55;
    color: var(--oxford-gray);
}

.step p strong {
    color: var(--oxford-blue);
    font-weight: 600;
}

/* List styling */
ul {
    list-style: none;
    padding-left: 0;
}

ul li {
    margin-bottom: 14px;
    padding-left: 28px;
    position: relative;
    line-height: 1.55;
    color: var(--oxford-gray);
}

ul li::before {
    content: "▹";
    position: absolute;
    left: 0;
    color: var(--oxford-gold);
    font-weight: 500;
}

/* Table styling - soft and elegant */
.table {
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
}

.table th {
    background: var(--oxford-blue);
    color: white;
    font-weight: 600;
    padding: 14px 20px;
    font-family: 'Inter', sans-serif;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
    border: none;
}

.table td {
    padding: 14px 20px;
    background: var(--oxford-white);
    border-bottom: 1px solid rgba(155, 140, 92, 0.15);
    color: var(--oxford-gray);
}

.table tr:last-child td {
    border-bottom: none;
}

/* FOOTER - sama seperti halaman utama */
footer {
    background: var(--oxford-blue);
    color: white;
    padding: 50px 0 30px;
    position: relative;
    border-radius: 48px 48px 0 0;
    margin-top: 40px;
}

footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, var(--oxford-gold), rgba(155,140,92,0.4));
}

footer .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.footer-content {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 30px;
    margin-bottom: 40px;
}

.footer-col {
    flex: 1;
    min-width: 200px;
}

.footer-col h5 {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 600;
    margin-bottom: 20px;
    font-size: 1.2rem;
    color: white;
}

.footer-col p, .footer-col a {
    color: rgba(255,255,255,0.7);
    text-decoration: none;
    transition: all 0.3s;
    font-size: 0.85rem;
    line-height: 1.8;
    display: block;
}

.footer-col a:hover {
    color: var(--oxford-gold);
    padding-left: 6px;
}

.social-links {
    display: flex;
    gap: 12px;
    margin-top: 20px;
}

.social-links a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 50%;
    transition: all 0.3s;
}

.social-links a:hover {
    border-color: var(--oxford-gold);
    background: var(--oxford-gold);
    color: var(--oxford-blue);
    padding-left: 0;
    transform: translateY(-3px);
}

.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.08);
    padding-top: 28px;
    text-align: center;
    font-size: 0.75rem;
    opacity: 0.7;
}

/* Responsive */
@media (max-width: 991px) {
    header {
        padding: 110px 20px 50px;
        border-radius: 0 0 32px 32px;
    }
    
    header h1 {
        font-size: 2.2rem;
    }
    
    .tab-content {
        padding: 28px 24px;
        border-radius: 28px;
    }
    
    .tab-content h5 {
        font-size: 1.4rem;
    }
}

@media (max-width: 768px) {
    .navbar .btn-login {
        margin-left: 0;
        margin-top: 10px;
        display: inline-block;
        width: auto;
    }
    
    .nav-tabs .nav-link {
        padding: 6px 18px;
        font-size: 0.8rem;
    }
    
    .tab-content {
        padding: 24px 20px;
    }
    
    .step .icon-step {
        width: 32px;
        height: 32px;
        font-size: 0.9rem;
    }
    
    .table th, .table td {
        padding: 10px 12px;
        font-size: 0.85rem;
    }
}
</style>
</head>
<body>

<!-- NAVBAR - sama seperti halaman utama -->
<nav class="navbar navbar-expand-lg fixed-top" id="navbar">
<div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Universitas Aksara</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
            <li class="nav-item"><a class="nav-link active" href="informasi.php">Informasi</a></li>
            <li class="nav-item"><a class="nav-link" href="index.php#jalur">Jalur Masuk</a></li>
            <li class="nav-item"><a class="nav-link" href="index.php#jadwal">Jadwal</a></li>
            <li class="nav-item"><a class="nav-link btn-login" href="login.php">Login</a></li>
        </ul>
    </div>
</div>
</nav>

<!-- HEADER -->
<header>
    <div class="container">
        <h1>Informasi Penerimaan Mahasiswa Baru</h1>
        <p>Panduan lengkap untuk calon mahasiswa baru Universitas Aksara</p>
    </div>
</header>

<div class="container">
    <!-- NAV TABS -->
    <ul class="nav nav-tabs" id="infoTab" role="tablist">
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#cara" role="tab">Cara Pendaftaran</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#jalur" role="tab">Jalur Pendaftaran</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#syarat" role="tab">Persyaratan</a></li>
    </ul>

    <!-- TAB CONTENT -->
    <div class="tab-content">
        <!-- Cara Pendaftaran -->
        <div class="tab-pane fade show active" id="cara" role="tabpanel">
            <h5><i class="bi bi-list-check"></i> Langkah-Langkah Pendaftaran</h5>
            <div class="step"><div class="icon-step">1</div><p>Buat akun dan isi formulir pendaftaran online</p></div>
            <div class="step"><div class="icon-step">2</div><p>Pilih program studi yang diinginkan</p></div>
            <div class="step"><div class="icon-step">3</div><p>Upload dokumen persyaratan (foto, ijazah, KK)</p></div>
            <div class="step"><div class="icon-step">4</div><p>Ikuti tes seleksi sesuai jadwal yang telah ditentukan</p></div>
            <div class="step"><div class="icon-step">5</div><p>Lihat pengumuman kelulusan dan lakukan daftar ulang</p></div>
        </div>

        <!-- Jalur Pendaftaran -->
        <div class="tab-pane fade" id="jalur" role="tabpanel">
            <h5><i class="bi bi-diagram-3"></i> Jalur Pendaftaran yang Tersedia</h5>
            <ul>
                <li><strong>Jalur Prestasi</strong> — Seleksi tanpa tes berdasarkan nilai rapor dan prestasi akademik/non-akademik siswa.</li>
                <li><strong>Jalur Tes</strong> — Seleksi melalui ujian tertulis yang diadakan oleh Universitas Aksara secara langsung atau daring.</li>
                <li><strong>Jalur Beasiswa</strong> — Program beasiswa khusus bagi calon mahasiswa berprestasi atau kurang mampu secara ekonomi.</li>
            </ul>
        </div>

        <!-- Persyaratan -->
        <div class="tab-pane fade" id="syarat" role="tabpanel">
            <h5><i class="bi bi-file-earmark-text"></i> Persyaratan Umum</h5>
            <ul>
                <li>Fotokopi ijazah SMA/SMK/MA sederajat yang telah dilegalisir</li>
                <li>Transkrip nilai atau rapor semester akhir</li>
                <li>Pas foto berwarna ukuran 3x4 (3 lembar)</li>
                <li>Fotokopi KTP/Kartu Pelajar</li>
                <li>Fotokopi Kartu Keluarga (KK)</li>
                <li>Surat keterangan sehat dari dokter</li>
            </ul>
        </div>
    </div>
</div>

<!-- FOOTER - sama seperti halaman utama -->
<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-col">
                <h5>Universitas Aksara</h5>
                <p>Membangun Generasi Unggul, Berkarakter, dan Berdaya Saing Global.</p>
                <div class="social-links">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h5>Kontak</h5>
                <p><i class="bi bi-geo-alt-fill me-2"></i> Jl. Pendidikan No. 123, Jakarta Selatan</p>
                <p><i class="bi bi-telephone-fill me-2"></i> (021) 1234-5678</p>
                <p><i class="bi bi-envelope-fill me-2"></i> info@universitasaksara.ac.id</p>
                <p><i class="bi bi-clock-fill me-2"></i> Senin - Jumat, 08:00 - 17:00</p>
            </div>
            <div class="footer-col">
                <h5>Link Penting</h5>
                <a href="index.php#informasi">Informasi PMB</a>
                <a href="index.php#jalur">Jalur Pendaftaran</a>
                <a href="index.php#jadwal">Jadwal PMB</a>
                <a href="login.php">Login Mahasiswa</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2026 Universitas Aksara | Penerimaan Mahasiswa Baru</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});
</script>
</body>
</html>