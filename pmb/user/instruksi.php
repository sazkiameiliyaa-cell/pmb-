<?php
session_start();
include '../config/database.php';

// CEK LOGIN USER
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user'){
    header("Location: ../login.php");
    exit;
}

$user = $_SESSION['user'];
$user_id = $user['id'];

// CEK APAKAH SUDAH MENGERJAKAN TES
$cek = mysqli_query($conn, "SELECT id FROM jawaban_user WHERE user_id='$user_id' LIMIT 1");
$sudah_tes = mysqli_num_rows($cek) > 0;

// Ambil nomor test dari database
$query_no_test = mysqli_query($conn, "SELECT no_test, nama_lengkap, jurusan FROM users WHERE id='$user_id'");
$data_user = mysqli_fetch_assoc($query_no_test);
$nomor_test = $data_user['no_test'] ?? "PMB" . str_pad($user_id, 4, '0', STR_PAD_LEFT);
$nama_lengkap = $data_user['nama_lengkap'] ?? $user['nama_lengkap'];
$jurusan = $data_user['jurusan'] ?? '-';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Instruksi Tes | Universitas Aksara</title>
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
    background: var(--oxford-light);
    color: var(--oxford-gray);
}

/* SIDEBAR - Oxford Style */
.sidebar {
    width: 280px;
    height: 100vh;
    background: var(--oxford-white);
    position: fixed;
    top: 0;
    left: 0;
    padding: 30px 20px;
    border-right: 1px solid rgba(155, 140, 92, 0.2);
    box-shadow: 4px 0 20px rgba(0,33,71,0.03);
    overflow-y: auto;
}

.sidebar .logo {
    text-align: center;
    margin-bottom: 35px;
    padding-bottom: 20px;
    border-bottom: 2px solid var(--oxford-gold);
}

.sidebar .logo i {
    font-size: 42px;
    color: var(--oxford-blue);
    margin-bottom: 10px;
}

.sidebar .logo h5 {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 700;
    font-size: 1.4rem;
    color: var(--oxford-blue);
    margin: 0;
}

.sidebar .logo p {
    font-size: 0.7rem;
    color: var(--oxford-gray);
    margin: 5px 0 0;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 18px;
    text-decoration: none;
    color: var(--oxford-gray);
    font-weight: 500;
    font-size: 0.85rem;
    border-radius: 12px;
    margin-bottom: 8px;
    transition: all 0.3s;
}

.sidebar a i {
    font-size: 1.2rem;
    width: 24px;
    color: var(--oxford-gold);
}

.sidebar a:hover {
    background: rgba(155, 140, 92, 0.1);
    color: var(--oxford-blue);
    transform: translateX(3px);
}

.sidebar .active {
    background: var(--oxford-blue);
    color: white;
}

.sidebar .active i {
    color: white;
}

.sidebar hr {
    margin: 20px 0;
    border-color: rgba(155, 140, 92, 0.2);
}

/* MAIN CONTENT */
.main-content {
    margin-left: 280px;
    padding: 30px 40px;
}

/* Header Section */
.page-header {
    margin-bottom: 30px;
}

.page-header h4 {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 700;
    font-size: 1.8rem;
    color: var(--oxford-blue);
    margin-bottom: 8px;
}

.page-header p {
    color: var(--oxford-gray);
    font-size: 0.9rem;
    margin: 0;
}

/* Card Styles */
.custom-card {
    background: var(--oxford-white);
    border: 1px solid rgba(155, 140, 92, 0.15);
    border-radius: 24px;
    transition: all 0.3s;
    margin-bottom: 25px;
    overflow: hidden;
}

.custom-card-header {
    padding: 1.2rem 1.8rem;
    border-bottom: 1px solid rgba(155, 140, 92, 0.15);
    background: rgba(155, 140, 92, 0.02);
}

.custom-card-header h5 {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 600;
    color: var(--oxford-blue);
    margin: 0;
    font-size: 1.2rem;
}

.custom-card-body {
    padding: 1.8rem;
}

/* Button Styles */
.btn-primary-custom {
    background: var(--oxford-blue);
    color: white;
    border: none;
    border-radius: 40px;
    padding: 12px 28px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
}

.btn-primary-custom:hover {
    background: var(--oxford-accent);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,33,71,0.2);
    color: white;
}

.btn-secondary-custom {
    background: transparent;
    color: var(--oxford-gray);
    border: 1.5px solid var(--oxford-border);
    border-radius: 40px;
    padding: 10px 24px;
    font-weight: 500;
    font-size: 0.85rem;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}

.btn-secondary-custom:hover {
    border-color: var(--oxford-gold);
    color: var(--oxford-blue);
    background: rgba(155, 140, 92, 0.05);
}

.btn-success-custom {
    background: #2C7A4D;
    color: white;
    border: none;
    border-radius: 40px;
    padding: 12px 28px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
}

.btn-success-custom:hover {
    background: #1E5A3A;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,33,71,0.2);
    color: white;
}

/* Info Grid - 3 items sejajar */
.info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.2rem;
    margin-bottom: 0;
}

.info-item {
    background: rgba(155, 140, 92, 0.05);
    border-radius: 20px;
    padding: 1.2rem 1.5rem;
    transition: all 0.3s;
    border: 1px solid rgba(155, 140, 92, 0.1);
}

.info-item:hover {
    background: rgba(155, 140, 92, 0.08);
    transform: translateY(-2px);
}

.info-icon {
    width: 48px;
    height: 48px;
    background: rgba(155, 140, 92, 0.15);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
}

.info-icon i {
    font-size: 1.5rem;
    color: var(--oxford-gold);
}

.info-label {
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--oxford-gray);
    margin-bottom: 0.3rem;
}

.info-value {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--oxford-blue);
    word-break: break-word;
}

.info-value small {
    font-size: 0.8rem;
    font-weight: normal;
    color: var(--oxford-gray);
}

/* Alert Box */
.alert-oxford {
    background: rgba(155, 140, 92, 0.08);
    border: 1px solid rgba(155, 140, 92, 0.25);
    border-radius: 20px;
    padding: 1.2rem 1.5rem;
    color: var(--oxford-gray);
    font-size: 0.85rem;
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-top: 1.5rem;
}

.alert-oxford i {
    font-size: 1.3rem;
    color: var(--oxford-gold);
    margin-top: 2px;
}

/* List Styling */
.instruction-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.instruction-list li {
    margin-bottom: 1rem;
    padding: 0.8rem 1rem;
    background: rgba(155, 140, 92, 0.03);
    border-radius: 14px;
    display: flex;
    align-items: center;
    gap: 14px;
    transition: all 0.2s;
}

.instruction-list li:hover {
    background: rgba(155, 140, 92, 0.08);
    transform: translateX(5px);
}

.instruction-list li i {
    font-size: 1.2rem;
    color: var(--oxford-gold);
    width: 28px;
}

.instruction-list li span {
    flex: 1;
    font-size: 0.9rem;
    line-height: 1.5;
}

.instruction-list li strong {
    color: var(--oxford-blue);
    font-weight: 600;
}

/* Timeline Step */
.timeline-step {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 1rem;
}

.step-number {
    width: 32px;
    height: 32px;
    background: var(--oxford-blue);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.8rem;
}

.step-text {
    font-size: 0.85rem;
    color: var(--oxford-gray);
}

/* Divider */
.divider {
    display: flex;
    align-items: center;
    text-align: center;
    margin: 1.5rem 0;
}

.divider::before,
.divider::after {
    content: '';
    flex: 1;
    border-bottom: 1px solid rgba(155, 140, 92, 0.2);
}

.divider span {
    padding: 0 1rem;
    color: var(--oxford-gold);
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Button Group */
.button-group {
    display: flex;
    gap: 15px;
    margin-top: 1.5rem;
}

.button-group-3 {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.button-group-3 > * {
    flex: 1;
    min-width: 0;
}

/* Responsive */
@media (max-width: 991px) {
    .sidebar {
        width: 240px;
    }
    .main-content {
        margin-left: 240px;
        padding: 20px;
    }
}

@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        position: fixed;
        z-index: 1000;
        transition: transform 0.3s;
    }
    .sidebar.show {
        transform: translateX(0);
    }
    .main-content {
        margin-left: 0;
        padding: 15px;
    }
    .menu-toggle {
        display: block;
        position: fixed;
        top: 15px;
        left: 15px;
        z-index: 1001;
        background: var(--oxford-blue);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 10px;
    }
    /* Pada mobile, info grid jadi 1 kolom */
    .info-grid {
        grid-template-columns: 1fr;
    }
}
</style>
</head>
<body>

<!-- Mobile Menu Toggle -->
<button class="menu-toggle d-md-none" id="menuToggle" style="display: none;">
    <i class="bi bi-list fs-4"></i>
</button>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="logo">
        <i class="bi bi-mortarboard-fill"></i>
        <h5>Universitas Aksara</h5>
        <p>User Panel</p>
    </div>
    <a href="dashboard.php">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="instruksi.php" class="active">
        <i class="bi bi-file-text-fill"></i> Instruksi Tes
    </a>
    <a href="ujian.php">
        <i class="bi bi-pencil-square"></i> Kerjakan Tes
    </a>
    <a href="hasil.php">
        <i class="bi bi-clipboard-check-fill"></i> Hasil Tes
    </a>
    <a href="daftar_ulang.php">
        <i class="bi bi-arrow-repeat"></i> Daftar Ulang
    </a>
    <hr>
    <a href="../logout.php" class="text-danger">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h4><i class="bi bi-file-text-fill me-2" style="color: var(--oxford-gold);"></i> Instruksi Tes Masuk</h4>
            <p>Bacalah setiap instruksi dengan seksama sebelum memulai tes</p>
        </div>
    </div>

    <div class="custom-card">
        <div class="custom-card-header">
            <h5><i class="bi bi-info-circle-fill me-2" style="color: var(--oxford-gold);"></i> Informasi Peserta</h5>
        </div>
        <div class="custom-card-body">
            <!-- 3 ITEMS SEJAJAR MENGGUNAKAN GRID 3 KOLOM -->
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div class="info-label">Nama Lengkap</div>
                    <div class="info-value"><?= htmlspecialchars($nama_lengkap) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-card-text"></i>
                    </div>
                    <div class="info-label">Nomor Tes</div>
                    <div class="info-value">
                        <?= htmlspecialchars($nomor_test) ?>
                        <small>(Simpan)</small>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <div class="info-label">Jurusan Pilihan</div>
                    <div class="info-value"><?= htmlspecialchars($jurusan) ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="custom-card">
        <div class="custom-card-header">
            <h5><i class="bi bi-list-check me-2" style="color: var(--oxford-gold);"></i> Petunjuk Pelaksanaan Tes</h5>
        </div>
        <div class="custom-card-body">
            <ul class="instruction-list">
                <li>
                    <i class="bi bi-wifi"></i>
                    <span>Pastikan koneksi internet <strong>stabil</strong> selama ujian berlangsung</span>
                </li>
                <li>
                    <i class="bi bi-check2-square"></i>
                    <span>Setiap soal terdiri dari <strong>pilihan ganda</strong>, pilih satu jawaban yang paling benar</span>
                </li>
                <li>
                    <i class="bi bi-hourglass-split"></i>
                    <span>Waktu ujian akan mulai berjalan ketika Anda menekan tombol <strong>"Mulai Ujian"</strong></span>
                </li>
                <li>
                    <i class="bi bi-bar-chart-line"></i>
                    <span>Hasil ujian dapat dilihat pada menu <strong>Hasil Tes</strong> setelah menyelesaikan semua soal</span>
                </li>
            </ul>

            <div class="divider">
                <span>Perhatian Penting</span>
            </div>

            <div class="alert-oxford">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>⚠️ Jangan menutup atau merefresh halaman</strong> selama ujian berlangsung untuk menghindari kehilangan data jawaban
                </div>
            </div>
        </div>
    </div>

    <div class="custom-card">
        <div class="custom-card-header">
            <h5><i class="bi bi-play-circle me-2" style="color: var(--oxford-gold);"></i> Memulai Tes</h5>
        </div>
        <div class="custom-card-body">
            <div class="timeline-step">
                <div class="step-number">1</div>
                <div class="step-text">Baca dan pahami semua instruksi di atas</div>
            </div>
            <div class="timeline-step">
                <div class="step-number">2</div>
                <div class="step-text">Pastikan Anda dalam keadaan siap dan fokus</div>
            </div>
            <div class="timeline-step mb-4">
                <div class="step-number">3</div>
                <div class="step-text">Klik tombol di bawah untuk memulai ujian</div>
            </div>

            <div class="button-group">
                <a href="dashboard.php" class="btn-secondary-custom">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <?php if(!$sudah_tes): ?>
                    <a href="ujian.php" class="btn-primary-custom">
                        <i class="bi bi-play-fill"></i> Mulai Ujian
                    </a>
                <?php else: ?>
                    <a href="hasil.php" class="btn-success-custom">
                        <i class="bi bi-file-earmark-text-fill"></i> Lihat Hasil
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Mobile menu toggle
const menuToggle = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');

if(menuToggle) {
    menuToggle.style.display = 'block';
    menuToggle.addEventListener('click', function() {
        sidebar.classList.toggle('show');
    });
    
    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        if(window.innerWidth < 768) {
            if(!sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                sidebar.classList.remove('show');
            }
        }
    });
}
</script>
</body>
</html>