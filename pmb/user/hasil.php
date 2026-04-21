<?php
session_start();
include '../config/database.php';

// CEK LOGIN USER
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') {
    header("Location: ../login.php");
    exit;
}

$user = $_SESSION['user'];
$user_id = $user['id'];

// AMBIL NILAI
$q = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nilai FROM hasil_test WHERE user_id='$user_id'"));
$nilai = $q['nilai'] ?? 0;

$batas_lulus = 75;
$status = ($nilai >= $batas_lulus) ? "LULUS" : "TIDAK LULUS";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Tes | Universitas Aksara</title>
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
    --oxford-success: #2E7D32;
    --oxford-danger: #C62828;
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
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Card Hasil */
.card-hasil {
    max-width: 550px;
    width: 100%;
    margin: 0 auto;
    background: var(--oxford-white);
    border: 1px solid rgba(155, 140, 92, 0.15);
    border-radius: 32px;
    padding: 40px 35px;
    transition: all 0.3s;
    text-align: center;
}

.card-hasil:hover {
    box-shadow: 0 20px 40px rgba(0,33,71,0.08);
}

/* Icon Styles */
.icon-wrapper {
    width: 90px;
    height: 90px;
    background: rgba(155, 140, 92, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
}

.icon-lulus {
    font-size: 48px;
    color: var(--oxford-success);
}

.icon-tidak-lulus {
    font-size: 48px;
    color: var(--oxford-danger);
}

/* Title Styles */
.card-hasil h2 {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 700;
    font-size: 2rem;
    margin-bottom: 10px;
}

.card-hasil h2.text-success {
    color: var(--oxford-success);
}

.card-hasil h2.text-danger {
    color: var(--oxford-danger);
}

/* Nilai Section */
.nilai-section {
    background: var(--oxford-light);
    border-radius: 24px;
    padding: 25px;
    margin: 25px 0;
}

.nilai-section h5 {
    font-size: 0.85rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--oxford-gray);
    margin-bottom: 15px;
}

.nilai-angka {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 700;
    font-size: 4rem;
    color: var(--oxford-blue);
    line-height: 1;
    margin-bottom: 10px;
}

.nilai-section .text-muted {
    font-size: 0.8rem;
}

/* Button Styles */
.btn-primary-custom, .btn-success-custom, .btn-outline-custom {
    display: block;
    width: 100%;
    border: none;
    padding: 14px 20px;
    font-size: 0.9rem;
    font-weight: 600;
    border-radius: 40px;
    color: white;
    text-decoration: none;
    transition: all 0.3s;
    text-align: center;
}

.btn-primary-custom {
    background: var(--oxford-blue);
}

.btn-primary-custom:hover {
    background: var(--oxford-accent);
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(0,33,71,0.2);
    color: white;
}

.btn-success-custom {
    background: var(--oxford-success);
}

.btn-success-custom:hover {
    background: #1B5E20;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(46,125,50,0.2);
    color: white;
}

.btn-outline-custom {
    background: transparent;
    border: 1.5px solid var(--oxford-border);
    color: var(--oxford-gray);
}

.btn-outline-custom:hover {
    border-color: var(--oxford-gold);
    color: var(--oxford-blue);
    background: rgba(155, 140, 92, 0.05);
    transform: translateY(-2px);
}

.mt-3 {
    margin-top: 12px;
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
        padding: 20px;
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
    .card-hasil {
        padding: 30px 25px;
    }
    .nilai-angka {
        font-size: 3rem;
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
    <a href="instruksi.php">
        <i class="bi bi-file-text-fill"></i> Instruksi Tes
    </a>
    <a href="ujian.php">
        <i class="bi bi-pencil-square"></i> Kerjakan Tes
    </a>
    <a href="hasil.php" class="active">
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

    <div class="card-hasil">

        <?php if ($status == "LULUS"): ?>
            <div class="icon-wrapper">
                <i class="bi bi-check-lg icon-lulus"></i>
            </div>
            <h2 class="text-success">Selamat! Anda Lulus</h2>
            <p class="text-muted">Anda telah lulus test masuk mahasiswa baru Universitas Aksara</p>
        <?php else: ?>
            <div class="icon-wrapper">
                <i class="bi bi-x-lg icon-tidak-lulus"></i>
            </div>
            <h2 class="text-danger">Maaf, Anda Tidak Lulus</h2>
            <p class="text-muted">Silakan mencoba kembali pada gelombang pendaftaran berikutnya</p>
        <?php endif; ?>

        <div class="nilai-section">
            <h5>NILAI TEST ANDA</h5>
            <div class="nilai-angka"><?= $nilai ?></div>
            <p class="text-muted mt-2">Nilai minimal kelulusan: <strong class="fw-bold"><?= $batas_lulus ?></strong></p>
        </div>

        <div class="mt-4">
            <a href="dashboard.php" class="btn-primary-custom">
                <i class="bi bi-speedometer2 me-2"></i> Kembali ke Dashboard
            </a>

            <?php if ($status == "LULUS"): ?>
            <a href="daftar_ulang.php" class="btn-success-custom mt-3">
                <i class="bi bi-arrow-repeat me-2"></i> Lanjut Daftar Ulang
            </a>
            <?php else: ?>
            <a href="instruksi.php" class="btn-outline-custom mt-3">
                <i class="bi bi-arrow-left me-2"></i> Kembali ke Instruksi
            </a>
            <?php endif; ?>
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