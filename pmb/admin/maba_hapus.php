<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

// Ambil data mahasiswa untuk ditampilkan di konfirmasi
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$id' AND role='user'"));

if(!$data){
    // Jika data tidak ditemukan, redirect ke halaman maba
    header("Location: maba.php");
    exit;
}

// Proses hapus jika tombol konfirmasi ditekan
if(isset($_POST['confirm_delete'])){
    mysqli_query($conn, "DELETE FROM users WHERE id='$id' AND role='user'");
    header("Location: maba.php?deleted=success");
    exit;
}

// Jika batal
if(isset($_POST['cancel'])){
    header("Location: maba.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hapus Calon Mahasiswa | Universitas Aksara</title>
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
    --danger-red: #DC2626;
    --danger-dark: #B91C1C;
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

/* SIDEBAR - Oxford Style (sama dengan dashboard) */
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
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 30px;
}

/* CONFIRMATION CARD - elegant style */
.confirm-card {
    background: var(--oxford-white);
    border-radius: 32px;
    box-shadow: 0 25px 45px -12px rgba(0,33,71,0.15);
    border: 1px solid rgba(155, 140, 92, 0.2);
    width: 100%;
    max-width: 520px;
    overflow: hidden;
}

.confirm-header {
    background: linear-gradient(135deg, var(--oxford-blue), var(--oxford-accent));
    padding: 30px 30px;
    text-align: center;
    position: relative;
}

.confirm-header::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--oxford-gold), rgba(155,140,92,0.5));
}

.confirm-header .icon-warning {
    width: 70px;
    height: 70px;
    background: rgba(155, 140, 92, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    border: 2px solid var(--oxford-gold);
}

.confirm-header .icon-warning i {
    font-size: 32px;
    color: var(--oxford-gold);
}

.confirm-header h3 {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 700;
    font-size: 1.6rem;
    color: white;
    margin-bottom: 6px;
}

.confirm-header p {
    color: rgba(255,255,255,0.85);
    font-size: 0.85rem;
    margin: 0;
}

.confirm-body {
    padding: 35px;
}

.info-box {
    background: var(--oxford-light);
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 25px;
    border: 1px solid rgba(155, 140, 92, 0.1);
}

.info-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid rgba(155, 140, 92, 0.1);
}

.info-item:last-child {
    border-bottom: none;
}

.info-item i {
    width: 28px;
    font-size: 1.1rem;
    color: var(--oxford-gold);
}

.info-item .label {
    font-weight: 600;
    color: var(--oxford-blue);
    min-width: 100px;
    font-size: 0.8rem;
}

.info-item .value {
    color: var(--oxford-gray);
    font-size: 0.85rem;
    font-weight: 500;
}

.warning-text {
    background: rgba(220, 38, 38, 0.08);
    border-left: 3px solid var(--danger-red);
    padding: 12px 16px;
    border-radius: 12px;
    margin-top: 20px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.warning-text i {
    color: var(--danger-red);
    font-size: 1.2rem;
}

.warning-text span {
    font-size: 0.75rem;
    color: var(--danger-red);
    font-weight: 500;
}

/* Button Styles - sama dengan dashboard */
.btn-delete {
    background: var(--danger-red);
    color: white;
    border: none;
    border-radius: 60px;
    padding: 12px 24px;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.3s;
    text-transform: uppercase;
    letter-spacing: 1px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
}

.btn-delete:hover {
    background: var(--danger-dark);
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(220, 38, 38, 0.25);
    color: white;
}

.btn-cancel {
    background: transparent;
    color: var(--oxford-gray);
    border: 1.5px solid var(--oxford-border);
    border-radius: 60px;
    padding: 12px 24px;
    font-weight: 500;
    font-size: 0.85rem;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    text-decoration: none;
}

.btn-cancel:hover {
    border-color: var(--oxford-gold);
    color: var(--oxford-blue);
    background: rgba(155, 140, 92, 0.05);
    transform: translateY(-2px);
}

/* Button Group */
.button-group {
    display: flex;
    gap: 12px;
    margin-top: 10px;
}

/* Responsive - sama dengan dashboard */
@media (max-width: 991px) {
    .sidebar {
        width: 240px;
    }
    .main-content {
        margin-left: 240px;
        padding: 30px 20px;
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
        cursor: pointer;
    }
    .confirm-body {
        padding: 25px;
    }
    .confirm-header {
        padding: 25px 25px;
    }
    .confirm-header h3 {
        font-size: 1.3rem;
    }
    .button-group {
        flex-direction: column;
        gap: 10px;
    }
    .info-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
    .info-item .label {
        min-width: auto;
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
        <p>Administrator Panel</p>
    </div>
    <a href="dashboard.php">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="maba.php" class="active">
        <i class="bi bi-people-fill"></i> Data Calon Mahasiswa
    </a>
    <a href="soal.php">
        <i class="bi bi-file-text-fill"></i> Manajemen Soal
    </a>
    <a href="hasil_test.php">
        <i class="bi bi-clipboard-check-fill"></i> Hasil Test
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
    <div class="confirm-card">
        <div class="confirm-header">
            <div class="icon-warning">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <h3>Konfirmasi Hapus Data</h3>
            <p>Data yang dihapus tidak dapat dikembalikan</p>
        </div>
        
        <div class="confirm-body">
            <div class="info-box">
                <div class="info-item">
                    <i class="bi bi-person-fill"></i>
                    <span class="label">Nama Lengkap</span>
                    <span class="value"><?= htmlspecialchars($data['nama_lengkap']) ?></span>
                </div>
                <div class="info-item">
                    <i class="bi bi-envelope-fill"></i>
                    <span class="label">Email</span>
                    <span class="value"><?= htmlspecialchars($data['email']) ?></span>
                </div>
                <div class="info-item">
                    <i class="bi bi-book-fill"></i>
                    <span class="label">Jurusan</span>
                    <span class="value"><?= htmlspecialchars($data['jurusan']) ?></span>
                </div>
                <div class="info-item">
                    <i class="bi bi-diagram-3-fill"></i>
                    <span class="label">Jalur Pendaftaran</span>
                    <span class="value"><?= htmlspecialchars($data['jalur_pendaftaran']) ?></span>
                </div>
                <div class="info-item">
                    <i class="bi bi-hash"></i>
                    <span class="label">No. Test</span>
                    <span class="value"><?= htmlspecialchars($data['no_test'] ?? '-') ?></span>
                </div>
            </div>
            
            <div class="warning-text">
                <i class="bi bi-shield-exclamation"></i>
                <span>Peringatan: Tindakan ini akan menghapus semua data calon mahasiswa secara permanen dari database.</span>
            </div>
            
            <form method="post">
                <div class="button-group">
                    <button type="submit" name="confirm_delete" class="btn-delete">
                        <i class="bi bi-trash3-fill"></i> Hapus Data
                    </button>
                    <button type="submit" name="cancel" class="btn-cancel">
                        <i class="bi bi-x-lg"></i> Batal
                    </button>
                </div>
            </form>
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