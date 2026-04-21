<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>PMB | Universitas Aksara</title>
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

h1, h2, h3, h4, h5, .navbar-brand, .hero h1, .section-header h3 {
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

/* NAVBAR - softer edges */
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

/* HERO SECTION - softer, rounded */
.hero {
    background: linear-gradient(120deg, var(--oxford-light) 0%, #FFFFFF 100%);
    padding: 150px 0 90px;
    position: relative;
    border-radius: 0 0 48px 48px;
}

.hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--oxford-gold), var(--oxford-blue));
}

.hero::after {
    content: 'EST. 1998';
    position: absolute;
    bottom: 30px;
    right: 40px;
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.75rem;
    color: rgba(0,33,71,0.08);
    letter-spacing: 2px;
}

.hero-badge {
    display: inline-block;
    background: rgba(155, 140, 92, 0.12);
    color: var(--oxford-gold);
    padding: 6px 18px;
    font-size: 0.75rem;
    font-weight: 600;
    margin-bottom: 25px;
    letter-spacing: 2px;
    text-transform: uppercase;
    border-radius: 40px;
}

.hero h1 {
    font-size: 3.8rem;
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 20px;
    color: var(--oxford-blue);
}

.hero .highlight {
    color: var(--oxford-gold);
    position: relative;
}

.hero p {
    font-size: 1.05rem;
    color: var(--oxford-gray);
    margin-bottom: 35px;
    max-width: 550px;
    line-height: 1.65;
}

.hero .btn-primary {
    background: var(--oxford-blue);
    border: none;
    padding: 12px 38px;
    border-radius: 60px;
    font-weight: 600;
    transition: all 0.3s;
    margin-right: 15px;
    letter-spacing: 0.5px;
    font-size: 0.85rem;
}

.hero .btn-primary:hover {
    background: var(--oxford-accent);
    transform: translateY(-3px);
    box-shadow: 0 12px 22px rgba(0,33,71,0.2);
}

.hero .btn-outline {
    border: 1.5px solid var(--oxford-blue);
    color: var(--oxford-blue);
    background: transparent;
    padding: 11px 34px;
    border-radius: 60px;
    font-weight: 600;
    transition: all 0.3s;
    letter-spacing: 0.5px;
    font-size: 0.85rem;
}

.hero .btn-outline:hover {
    background: var(--oxford-blue);
    color: white;
    transform: translateY(-2px);
}

.hero-stats {
    margin-top: 55px;
    display: flex;
    gap: 50px;
    flex-wrap: wrap;
    border-top: 1px solid rgba(0,33,71,0.08);
    padding-top: 35px;
}

.stat-item h4 {
    font-size: 2.2rem;
    font-weight: 700;
    color: var(--oxford-blue);
    margin-bottom: 5px;
    font-family: 'Cormorant Garamond', serif;
}

.stat-item p {
    font-size: 0.75rem;
    color: var(--oxford-gray);
    margin-bottom: 0;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.hero-image {
    position: relative;
    border-radius: 32px;
    overflow: hidden;
    background: var(--oxford-white);
    box-shadow: 0 25px 40px -20px rgba(0,33,71,0.15);
    transition: transform 0.4s ease;
}

.hero-image:hover {
    transform: translateY(-6px);
}

.hero-image img {
    width: 100%;
    height: auto;
    transition: transform 0.5s;
}

/* Section Header - softer underline */
.section-header {
    text-align: center;
    margin-bottom: 60px;
}

.section-header .subtitle {
    display: inline-block;
    background: rgba(155, 140, 92, 0.1);
    color: var(--oxford-gold);
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 18px;
    padding: 5px 18px;
    border-radius: 40px;
}

.section-header h3 {
    font-size: 2.6rem;
    font-weight: 700;
    margin-bottom: 18px;
    color: var(--oxford-blue);
    position: relative;
    display: inline-block;
}

.section-header h3::after {
    content: '';
    position: absolute;
    bottom: -12px;
    left: 50%;
    transform: translateX(-50%);
    width: 70px;
    height: 2px;
    background: linear-gradient(90deg, var(--oxford-gold), var(--oxford-blue));
    border-radius: 2px;
}

.section-header p {
    color: var(--oxford-gray);
    max-width: 600px;
    margin: 28px auto 0;
    font-size: 1rem;
    line-height: 1.6;
}

/* Cards - softer rounded corners, less boxy */
.card-oxford {
    background: var(--oxford-white);
    border: 1px solid rgba(155, 140, 92, 0.2);
    border-radius: 28px;
    padding: 38px 32px;
    transition: all 0.4s ease;
    height: 100%;
    position: relative;
    box-shadow: 0 8px 20px rgba(0,0,0,0.02);
}

.card-oxford:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 40px rgba(0,33,71,0.08);
    border-color: var(--oxford-gold);
}

.card-icon {
    width: 64px;
    height: 64px;
    background: rgba(155, 140, 92, 0.08);
    border-radius: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 28px;
    transition: all 0.3s;
}

.card-icon i {
    font-size: 30px;
    color: var(--oxford-blue);
}

.card-oxford:hover .card-icon {
    background: var(--oxford-blue);
}

.card-oxford:hover .card-icon i {
    color: white;
}

.card-oxford h5 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 16px;
    color: var(--oxford-blue);
    font-family: 'Cormorant Garamond', serif;
}

.card-oxford p {
    color: var(--oxford-gray);
    line-height: 1.65;
    margin-bottom: 0;
    font-size: 0.95rem;
}

.card-oxford ul {
    padding-left: 0;
    list-style: none;
}

.card-oxford ul li {
    margin-bottom: 12px;
    color: var(--oxford-gray);
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.95rem;
}

.card-oxford ul li i {
    color: var(--oxford-gold);
    font-size: 1rem;
}

/* Feature Cards - softer, rounded */
.feature-oxford {
    background: var(--oxford-white);
    border: 1px solid rgba(155, 140, 92, 0.2);
    border-radius: 32px;
    padding: 38px 28px;
    text-align: center;
    transition: all 0.3s;
    height: 100%;
}

.feature-oxford:hover {
    border-color: var(--oxford-gold);
    transform: translateY(-6px);
    box-shadow: 0 20px 30px rgba(0,33,71,0.05);
}

.feature-icon {
    width: 80px;
    height: 80px;
    background: rgba(155, 140, 92, 0.08);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 22px;
    border-radius: 50%;
    transition: all 0.3s;
}

.feature-icon i {
    font-size: 32px;
    color: var(--oxford-blue);
}

.feature-oxford:hover .feature-icon {
    background: var(--oxford-blue);
}

.feature-oxford:hover .feature-icon i {
    color: white;
}

.feature-oxford h5 {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 12px;
    color: var(--oxford-blue);
    font-family: 'Cormorant Garamond', serif;
}

.feature-oxford p {
    color: var(--oxford-gray);
    font-size: 0.9rem;
    line-height: 1.6;
}

/* Jadwal Cards - softer, with rounded edges */
.jadwal-card {
    background: var(--oxford-white);
    border: 1px solid rgba(155, 140, 92, 0.2);
    border-radius: 28px;
    padding: 32px 34px;
    margin-bottom: 28px;
    transition: all 0.3s;
    position: relative;
    box-shadow: 0 6px 14px rgba(0,0,0,0.02);
}

.jadwal-card:hover {
    border-left: 4px solid var(--oxford-gold);
    transform: translateX(6px);
    box-shadow: 0 18px 32px rgba(0,33,71,0.06);
}

.gelombang-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(155, 140, 92, 0.1);
    color: var(--oxford-blue);
    padding: 6px 20px;
    font-weight: 600;
    font-size: 0.7rem;
    margin-bottom: 22px;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-radius: 40px;
}

.gelombang-badge i {
    font-size: 0.85rem;
    color: var(--oxford-gold);
}

.bonus-alert {
    background: rgba(155, 140, 92, 0.06);
    border: 1px solid rgba(155, 140, 92, 0.2);
    border-radius: 20px;
    padding: 12px 24px;
    margin-top: 22px;
    color: var(--oxford-blue);
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 0.85rem;
}

/* CTA Section - softer edges */
.cta-section {
    background: var(--oxford-blue);
    padding: 70px 0;
    position: relative;
    border-radius: 48px;
    margin: 20px;
}

.cta-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--oxford-gold), rgba(155,140,92,0.5));
    border-radius: 48px 48px 0 0;
}

.cta-section h3 {
    font-size: 2.3rem;
    font-weight: 700;
    margin-bottom: 15px;
    font-family: 'Cormorant Garamond', serif;
    color: white;
}

.cta-section p {
    font-size: 1rem;
    opacity: 0.9;
    margin-bottom: 30px;
    color: rgba(255,255,255,0.85);
}

.cta-section .btn-cta {
    background: transparent;
    color: white;
    padding: 12px 42px;
    border: 2px solid var(--oxford-gold);
    font-weight: 600;
    transition: all 0.3s;
    letter-spacing: 1px;
    font-size: 0.85rem;
    border-radius: 60px;
}

.cta-section .btn-cta:hover {
    background: var(--oxford-gold);
    color: var(--oxford-blue);
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

/* Footer - softer top radius */
.footer {
    background: var(--oxford-blue);
    color: white;
    padding: 60px 0 30px;
    position: relative;
    border-radius: 48px 48px 0 0;
    margin-top: 40px;
}

.footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, var(--oxford-gold), rgba(155,140,92,0.4));
}

.footer h5 {
    font-weight: 600;
    margin-bottom: 20px;
    font-size: 1.1rem;
    font-family: 'Cormorant Garamond', serif;
    letter-spacing: 1px;
}

.footer p, .footer a {
    color: rgba(255,255,255,0.7);
    text-decoration: none;
    transition: all 0.3s;
    font-size: 0.85rem;
    line-height: 1.8;
}

.footer a:hover {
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
    margin-top: 40px;
    text-align: center;
    font-size: 0.75rem;
    opacity: 0.7;
}

/* Responsive */
@media (max-width: 991px) {
    .hero {
        padding: 110px 0 60px;
        border-radius: 0 0 32px 32px;
    }
    
    .hero h1 {
        font-size: 2.5rem;
    }
    
    .section-header h3 {
        font-size: 2rem;
    }
    
    .hero-stats {
        justify-content: center;
        text-align: center;
        gap: 35px;
    }
    
    .cta-section {
        border-radius: 32px;
        margin: 15px;
        padding: 50px 20px;
    }
    
    .cta-section h3 {
        font-size: 1.8rem;
    }
}

@media (max-width: 768px) {
    .navbar .btn-login {
        margin-left: 0;
        margin-top: 10px;
        display: inline-block;
        text-align: center;
        width: auto;
    }
    
    .hero .btn-primary, .hero .btn-outline {
        display: block;
        width: 100%;
        margin: 8px 0;
        text-align: center;
    }
    
    .card-oxford {
        padding: 28px 24px;
        border-radius: 24px;
    }
    
    .jadwal-card {
        padding: 24px;
        border-radius: 24px;
    }
    
    .hero::after {
        display: none;
    }
    
    .feature-oxford {
        padding: 28px 20px;
        border-radius: 28px;
    }
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top" id="navbar">
<div class="container">
    <a class="navbar-brand fw-bold" href="#">Universitas Aksara</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item"><a class="nav-link" href="#hero">Beranda</a></li>
            <li class="nav-item"><a class="nav-link" href="informasi.php">Informasi</a></li>
            <li class="nav-item"><a class="nav-link" href="#jalur">Jalur Masuk</a></li>
            <li class="nav-item"><a class="nav-link" href="#jadwal">Jadwal</a></li>
            <li class="nav-item"><a class="nav-link btn-login" href="login.php">Login</a></li>
        </ul>
    </div>
</div>
</nav>

<!-- HERO SECTION -->
<section class="hero" id="hero">
  <div class="container">
      <div class="row align-items-center gy-5">
          <div class="col-lg-7">
              <div class="hero-badge">
                  PENERIMAAN MAHASISWA BARU 2026/2027
              </div>
              <h1>Raih Masa Depan <span class="highlight">Gemilang</span><br>di Universitas Aksara</h1>
              <p>Bergabunglah dengan komunitas akademik yang terkemuka. Kami mendidik pemimpin masa depan dengan tradisi keunggulan dan inovasi.</p>
              <div class="d-flex flex-wrap gap-3">
                  <a href="register.php" class="btn btn-primary">Daftar Sekarang</a>
                  <a href="informasi.php" class="btn btn-primary">Informasi Lengkap</a>
                
              </div>
              <div class="hero-stats">
                  <div class="stat-item">
                      <h4>5+</h4>
                      <p>Program Studi</p>
                  </div>
                  <div class="stat-item">
                      <h4>5000+</h4>
                      <p>Mahasiswa Aktif</p>
                  </div>
                  <div class="stat-item">
                      <h4>95%</h4>
                      <p>Lulusan Terserap</p>
                  </div>
              </div>
          </div>
          <div class="col-lg-5 d-none d-lg-block">
              <div class="hero-image">
                  <img src="Oxford England.jpg" alt="Ilustrasi Kampus">
              </div>
          </div>
      </div>
  </div>
</section>

<!-- VISI & MISI -->
<section class="py-5" id="informasi" style="background: var(--oxford-white);">
<div class="container">
    <div class="section-header">
        <span class="subtitle">TENTANG KAMI</span>
        <h3>Visi & Misi Universitas Aksara</h3>
        <p>Mewujudkan keunggulan akademik dan karakter unggul</p>
    </div>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card-oxford">
                <div class="card-icon">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <h5>Visi</h5>
                <p>Menjadi universitas unggul yang menghasilkan lulusan berkualitas, berkarakter, dan berdaya saing global pada tahun 2030.</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-oxford">
                <div class="card-icon">
                    <i class="bi bi-award-fill"></i>
                </div>
                <h5>Misi</h5>
                <ul>
                    <li><i class="bi bi-check-lg"></i> Menyelenggarakan pendidikan tinggi berkualitas dan inovatif</li>
                    <li><i class="bi bi-check-lg"></i> Mengembangkan penelitian yang bermanfaat bagi masyarakat</li>
                    <li><i class="bi bi-check-lg"></i> Membentuk karakter dan jiwa kepemimpinan mahasiswa</li>
                    <li><i class="bi bi-check-lg"></i> Membangun kemitraan dengan industri dan institusi global</li>
                </ul>
            </div>
        </div>
    </div>
</div>
</section>

<!-- JALUR PENDAFTARAN -->
<section class="py-5" id="jalur" style="background: var(--oxford-light);">
<div class="container">
    <div class="section-header">
        <span class="subtitle">PILIHAN JALUR</span>
        <h3>Jalur Pendaftaran</h3>
        <p>Pilih jalur yang paling sesuai dengan potensi dan prestasi Anda</p>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="feature-oxford">
                <div class="feature-icon">
                    <i class="bi bi-stars"></i>
                </div>
                <h5>Jalur Prestasi</h5>
                <p>Seleksi tanpa tes berdasarkan nilai rapor dan prestasi akademik/non-akademik siswa.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-oxford">
                <div class="feature-icon">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <h5>Jalur Tes</h5>
                <p>Seleksi melalui ujian tertulis yang diadakan oleh Universitas Aksara secara langsung atau daring.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-oxford">
                <div class="feature-icon">
                    <i class="bi bi-gift-fill"></i>
                </div>
                <h5>Jalur Beasiswa</h5>
                <p>Program beasiswa khusus bagi calon mahasiswa berprestasi atau kurang mampu secara ekonomi.</p>
            </div>
        </div>
    </div>
</div>
</section>

<!-- JADWAL PMB -->
<section class="py-5" id="jadwal" style="background: var(--oxford-white);">
<div class="container">
    <div class="section-header">
        <span class="subtitle">JADWAL RESMI</span>
        <h3>Jadwal Penerimaan Mahasiswa Baru</h3>
        <p>Tahun Akademik 2026 / 2027</p>
    </div>

<div class="jadwal-card">
    <div class="gelombang-badge">
        <i class="bi bi-calendar-check"></i> GELOMBANG 1
    </div>
    <div class="row">
        <div class="col-md-6">
            <p><i class="bi bi-calendar3 me-2"></i> <strong>Pendaftaran:</strong> 1 Februari - 15 Maret 2026</p>
            <p><i class="bi bi-megaphone me-2"></i> <strong>Pengumuman:</strong> 25 Maret 2026</p>
        </div>
        <div class="col-md-6">
            <p><i class="bi bi-journal-bookmark-fill me-2"></i> <strong>Test Seleksi:</strong> 18 - 22 Maret 2026</p>
            <p><i class="bi bi-check2-circle me-2"></i> <strong>Daftar Ulang:</strong> 26 - 31 Maret 2026</p>
        </div>
    </div>
    <div class="bonus-alert">
        <i class="bi bi-gift-fill"></i> <strong>Bonus Spesial:</strong> Potongan biaya kuliah 20% + Gratis seragam
    </div>
</div>

<div class="jadwal-card">
    <div class="gelombang-badge">
        <i class="bi bi-calendar-check"></i> GELOMBANG 2
    </div>
    <div class="row">
        <div class="col-md-6">
            <p><i class="bi bi-calendar3 me-2"></i> <strong>Pendaftaran:</strong> 1 April - 15 Juni 2026</p>
            <p><i class="bi bi-megaphone me-2"></i> <strong>Pengumuman:</strong> 25 Juni 2026</p>
        </div>
        <div class="col-md-6">
            <p><i class="bi bi-journal-bookmark-fill me-2"></i> <strong>Test Seleksi:</strong> 18 - 22 Juni 2026</p>
            <p><i class="bi bi-check2-circle me-2"></i> <strong>Daftar Ulang:</strong> 26 - 30 Juni 2026</p>
        </div>
    </div>
    <div class="bonus-alert">
        <i class="bi bi-gift-fill"></i> <strong>Bonus Spesial:</strong> Potongan biaya kuliah 15%
    </div>
</div>

<div class="jadwal-card">
    <div class="gelombang-badge">
        <i class="bi bi-calendar-check"></i> GELOMBANG 3
    </div>
    <div class="row">
        <div class="col-md-6">
            <p><i class="bi bi-calendar3 me-2"></i> <strong>Pendaftaran:</strong> 1 Juli - 31 Agustus 2026</p>
            <p><i class="bi bi-megaphone me-2"></i> <strong>Pengumuman:</strong> 10 September 2026</p>
        </div>
        <div class="col-md-6">
            <p><i class="bi bi-journal-bookmark-fill me-2"></i> <strong>Test Seleksi:</strong> 1 - 5 September 2026</p>
            <p><i class="bi bi-check2-circle me-2"></i> <strong>Daftar Ulang:</strong> 11 - 15 September 2026</p>
        </div>
    </div>
    <div class="bonus-alert">
        <i class="bi bi-gift-fill"></i> <strong>Bonus Spesial:</strong> Gratis biaya pendaftaran
    </div>
</div>
</div>
</section>

<!-- CTA SECTION -->
<section class="cta-section text-center">
<div class="container">
    <h3>Mulai Perjalanan Akademik Anda</h3>
    <p>Bergabunglah dengan kami dan raih masa depan gemilang bersama Universitas Aksara</p>
    <a href="register.php" class="btn btn-cta">Daftar Sekarang</a>
</div>
</section>

<!-- FOOTER -->
<footer class="footer">
<div class="container">
    <div class="row">
        <div class="col-lg-4 mb-4">
            <h5>Universitas Aksara</h5>
            <p>Membangun Generasi Unggul, Berkarakter, dan Berdaya Saing Global.</p>
            <div class="social-links">
                <a href="#"><i class="bi bi-facebook"></i></a>
                <a href="#"><i class="bi bi-twitter-x"></i></a>
                <a href="#"><i class="bi bi-instagram"></i></a>
                <a href="#"><i class="bi bi-youtube"></i></a>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <h5>Kontak</h5>
            <p><i class="bi bi-geo-alt-fill me-2"></i> Jl. Pendidikan No. 123, Jakarta Selatan</p>
            <p><i class="bi bi-telephone-fill me-2"></i> (021) 1234-5678</p>
            <p><i class="bi bi-envelope-fill me-2"></i> info@universitasaksara.ac.id</p>
            <p><i class="bi bi-clock-fill me-2"></i> Senin - Jumat, 08:00 - 17:00</p>
        </div>
        <div class="col-lg-4 mb-4">
            <h5>Link Penting</h5>
            <p><a href="#informasi">Informasi PMB</a></p>
            <p><a href="#jalur">Jalur Pendaftaran</a></p>
            <p><a href="#jadwal">Jadwal PMB</a></p>
            <p><a href="login.php">Login Mahasiswa</a></p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© 2026 Universitas Aksara | Penerimaan Mahasiswa Baru</p>
    </div>
</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});
</script>
</body>
</html>