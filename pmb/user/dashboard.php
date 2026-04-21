<?php
session_start();
include '../config/database.php';

// CEK LOGIN & ROLE
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') {
    header("Location: ../login.php");
    exit;
}

$user = $_SESSION['user'];
$user_id = $user['id'];

// Ambil data lengkap user termasuk no_test dari database
$query_user = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user_data = mysqli_fetch_assoc($query_user);

// Jika no_test belum ada, generate berdasarkan ID
if (empty($user_data['no_test'])) {
    $no_test = "TST" . str_pad($user_id, 4, '0', STR_PAD_LEFT);
} else {
    $no_test = $user_data['no_test'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>User Dashboard | Universitas Aksara</title>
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

/* Welcome Section */
.welcome-section {
    background: linear-gradient(135deg, var(--oxford-blue), var(--oxford-accent));
    border-radius: 28px;
    padding: 30px 35px;
    margin-bottom: 35px;
    position: relative;
    overflow: hidden;
}

.welcome-section::after {
    content: '';
    position: absolute;
    bottom: 0;
    right: 0;
    width: 200px;
    height: 200px;
    background: rgba(155, 140, 92, 0.1);
    border-radius: 50%;
    transform: translate(50%, 50%);
}

.welcome-section h3 {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 700;
    font-size: 1.8rem;
    color: white;
    margin-bottom: 8px;
}

.welcome-section p {
    color: rgba(255,255,255,0.8);
    margin: 0;
    font-size: 0.9rem;
}

/* Card Styles */
.custom-card {
    background: var(--oxford-white);
    border: 1px solid rgba(155, 140, 92, 0.15);
    border-radius: 24px;
    padding: 24px;
    transition: all 0.3s;
    margin-bottom: 30px;
}

.custom-card:hover {
    box-shadow: 0 10px 30px rgba(0,33,71,0.05);
}

.card-title {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 700;
    font-size: 1.3rem;
    color: var(--oxford-blue);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.card-title i {
    color: var(--oxford-gold);
    font-size: 1.4rem;
}

/* Alur Steps */
.alur-steps {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
}

.alur-item {
    flex: 1;
    min-width: 140px;
    text-align: center;
    padding: 20px 12px;
    background: rgba(155, 140, 92, 0.03);
    border-radius: 20px;
    transition: all 0.3s;
    border: 1px solid rgba(155, 140, 92, 0.1);
}

.alur-item:hover {
    transform: translateY(-5px);
    border-color: var(--oxford-gold);
    background: rgba(155, 140, 92, 0.05);
}

.alur-icon {
    width: 65px;
    height: 65px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px auto;
    font-size: 28px;
}

.icon-blue { background: rgba(0,33,71,0.1); color: var(--oxford-blue); }
.icon-gold { background: rgba(155, 140, 92, 0.15); color: var(--oxford-gold); }
.icon-green { background: rgba(43, 170, 76, 0.1); color: #2baa4c; }
.icon-purple { background: rgba(123, 75, 255, 0.1); color: #7B4BFF; }

.alur-title {
    font-weight: 600;
    font-size: 0.9rem;
    color: var(--oxford-blue);
    margin-bottom: 4px;
}

.alur-desc {
    font-size: 0.7rem;
    color: var(--oxford-gray);
}

/* Nomor Test Card */
.nomor-card {
    background: var(--oxford-white);
    border: 1px solid rgba(155, 140, 92, 0.15);
    border-radius: 24px;
    padding: 28px;
    text-align: center;
    margin-bottom: 30px;
    transition: all 0.3s;
}

.nomor-card:hover {
    box-shadow: 0 10px 30px rgba(0,33,71,0.05);
    border-color: var(--oxford-gold);
}

.nomor-label {
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--oxford-gray);
    margin-bottom: 8px;
}

.nomor-pmb {
    font-family: 'Cormorant Garamond', serif;
    font-size: 2.8rem;
    font-weight: 700;
    color: var(--oxford-blue);
    letter-spacing: 2px;
}

.nomor-note {
    font-size: 0.75rem;
    color: var(--oxford-gray);
    margin-top: 12px;
}

/* Button Primary */
.btn-primary-custom {
    background: var(--oxford-blue);
    border: none;
    padding: 14px 40px;
    border-radius: 40px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s;
    color: white;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.btn-primary-custom:hover {
    background: var(--oxford-accent);
    transform: translateY(-2px);
    color: white;
    box-shadow: 0 8px 20px rgba(0,33,71,0.2);
}

/* Button Container */
.button-container {
    text-align: center;
    margin-top: 20px;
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
    .welcome-section h3 {
        font-size: 1.4rem;
    }
    .alur-item {
        min-width: 120px;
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
    .alur-steps {
        flex-direction: column;
    }
    .alur-item {
        display: flex;
        align-items: center;
        text-align: left;
        gap: 15px;
        padding: 15px;
    }
    .alur-icon {
        margin: 0;
        width: 50px;
        height: 50px;
        font-size: 22px;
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
    <a href="dashboard.php" class="active">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="instruksi.php">
        <i class="bi bi-journal-text"></i> Instruksi Tes
    </a>
    <a href="ujian.php">
        <i class="bi bi-pencil-square"></i> Kerjakan Tes
    </a>
    <a href="hasil.php">
        <i class="bi bi-clipboard-check"></i> Hasil Tes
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

    <!-- Welcome Section -->
    <div class="welcome-section">
        <h3>Selamat Datang, <?= htmlspecialchars($user_data['nama_lengkap'] ?? $user['nama']); ?></h3>
        <p>Lengkapi setiap tahap untuk menjadi mahasiswa Universitas Aksara</p>
    </div>

    <!-- ALUR PENDAFTARAN -->
    <div class="custom-card">
        <div class="card-title">
            <i class="bi bi-diagram-3"></i> Alur Pendaftaran
        </div>
        <div class="alur-steps">
            <div class="alur-item">
                <div class="alur-icon icon-blue">
                    <i class="bi bi-person-check-fill"></i>
                </div>
                <div>
                    <div class="alur-title">Registrasi Akun</div>
                    <div class="alur-desc">Akun terdaftar</div>
                </div>
            </div>
            <div class="alur-item">
                <div class="alur-icon icon-gold">
                    <i class="bi bi-file-text-fill"></i>
                </div>
                <div>
                    <div class="alur-title">Mengerjakan Soal</div>
                    <div class="alur-desc">Tes seleksi masuk</div>
                </div>
            </div>
            <div class="alur-item">
                <div class="alur-icon icon-purple">
                    <i class="bi bi-arrow-repeat"></i>
                </div>
                <div>
                    <div class="alur-title">Daftar Ulang</div>
                    <div class="alur-desc">Konfirmasi kelulusan</div>
                </div>
            </div>
            <div class="alur-item">
                <div class="alur-icon icon-green">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <div>
                    <div class="alur-title">Mendapatkan NIM</div>
                    <div class="alur-desc">Menjadi mahasiswa</div>
                </div>
            </div>
        </div>
    </div>

    <!-- NOMOR TEST -->
    <div class="nomor-card">
        <div class="nomor-label">Nomor Test Peserta</div>
        <div class="nomor-pmb"><?= $no_test; ?></div>
        <div class="nomor-note">
            <i class="bi bi-info-circle"></i> Gunakan nomor test ini untuk keperluan administrasi dan saat mengikuti ujian
        </div>
    </div>

    <!-- BUTTON MULAI -->
    <div class="button-container">
        <a href="instruksi.php" class="btn-primary-custom">
            <i class="bi bi-play-circle-fill"></i> Mulai
        </a>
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