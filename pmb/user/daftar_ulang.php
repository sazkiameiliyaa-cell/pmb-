<?php
session_start();
include '../config/database.php';

// ==========================
// CEK LOGIN
// ==========================
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') {
    header("Location: ../login.php");
    exit;
}

$user = $_SESSION['user'];
$user_id = $user['id'];

// ==========================
// CEK NILAI
// ==========================
$q = mysqli_query($conn, "SELECT nilai FROM hasil_test WHERE user_id='$user_id'");
$data_nilai = mysqli_fetch_assoc($q);

if (!$data_nilai) {
    header("Location: ujian.php");
    exit;
}

$nilai = $data_nilai['nilai'];
$nilai_minimum = 75;
$tidak_lulus = $nilai < $nilai_minimum;

// ==========================
// CEK SUDAH DAFTAR
// ==========================
$cek = mysqli_query($conn, "SELECT * FROM daftar_ulang WHERE user_id='$user_id'");
$data = mysqli_fetch_assoc($cek);

// ==========================
// SUBMIT FORM
// ==========================
if (isset($_POST['submit']) && !$tidak_lulus && !$data) {

    $nama   = htmlspecialchars($_POST['nama']);
    $telp   = htmlspecialchars($_POST['elp']);
    $alamat = htmlspecialchars($_POST['alamat']);
    $prodi  = htmlspecialchars($_POST['prodi']);

    // INSERT TANPA NIM DULU
    mysqli_query($conn, "INSERT INTO daftar_ulang 
        (user_id, nama, telp, alamat, prodi) 
        VALUES ('$user_id','$nama_lengkap','$telp','$alamat','$jurusan')");

    // AMBIL ID TERAKHIR (AUTO INCREMENT)
    $last_id = mysqli_insert_id($conn);

    // GENERATE NIM (PASTI UNIK)
    $nim = "NIM" . date('Y') . str_pad($last_id, 5, '0', STR_PAD_LEFT);

    // UPDATE NIM
    mysqli_query($conn, "UPDATE daftar_ulang SET nim='$nim' WHERE id='$last_id'");

    header("Location: daftar_ulang.php");
    exit;
}

// refresh data
$cek = mysqli_query($conn, "SELECT * FROM daftar_ulang WHERE user_id='$user_id'");
$data = mysqli_fetch_assoc($cek);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Ulang | Universitas Aksara</title>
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

/* Card Styles */
.card-modern {
    max-width: 600px;
    width: 100%;
    margin: 0 auto;
    background: var(--oxford-white);
    border: 1px solid rgba(155, 140, 92, 0.15);
    border-radius: 32px;
    padding: 40px 35px;
    transition: all 0.3s;
}

.card-modern:hover {
    box-shadow: 0 20px 40px rgba(0,33,71,0.08);
}

/* Header Section */
.card-modern h3 {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 700;
    font-size: 1.8rem;
    color: var(--oxford-blue);
    margin-bottom: 25px;
}

/* Success Icon */
.success-icon {
    width: 90px;
    height: 90px;
    background: rgba(155, 140, 92, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
}

.success-icon i {
    font-size: 48px;
    color: var(--oxford-success);
}

/* NIM Box */
.nim-box {
    background: linear-gradient(135deg, var(--oxford-blue), var(--oxford-accent));
    border-radius: 24px;
    padding: 30px;
    color: white;
    margin-top: 25px;
}

.nim-box p:first-child {
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    opacity: 0.8;
    margin-bottom: 10px;
}

.nim-text {
    font-family: 'Cormorant Garamond', serif;
    font-size: 2rem;
    font-weight: 700;
    letter-spacing: 1px;
}

/* Alert Styles */
.alert-custom {
    background: rgba(155, 140, 92, 0.1);
    border-left: 4px solid var(--oxford-gold);
    color: var(--oxford-gray);
    padding: 15px 20px;
    border-radius: 12px;
    margin-bottom: 25px;
}

.alert-danger-custom {
    background: rgba(198, 40, 40, 0.1);
    border-left: 4px solid var(--oxford-danger);
    color: var(--oxford-danger);
    padding: 15px 20px;
    border-radius: 12px;
    margin-bottom: 25px;
}

/* Form Styles */
.form-label {
    font-weight: 500;
    font-size: 0.85rem;
    color: var(--oxford-gray);
    margin-bottom: 8px;
}

.form-control, .form-select {
    border: 1.5px solid var(--oxford-border);
    border-radius: 12px;
    padding: 12px 16px;
    font-size: 0.9rem;
    transition: all 0.3s;
}

.form-control:focus, .form-select:focus {
    border-color: var(--oxford-gold);
    box-shadow: 0 0 0 3px rgba(155, 140, 92, 0.1);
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
    gap: 8px;
    text-decoration: none;
    cursor: pointer;
}

.btn-primary-custom:hover {
    background: var(--oxford-accent);
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(0,33,71,0.2);
    color: white;
}

.btn-secondary-custom {
    background: transparent;
    color: var(--oxford-gray);
    border: 1.5px solid var(--oxford-border);
    border-radius: 40px;
    padding: 12px 28px;
    font-weight: 600;
    font-size: 0.9rem;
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

.btn-outline-custom {
    background: transparent;
    color: var(--oxford-gray);
    border: 1.5px solid var(--oxford-border);
    border-radius: 40px;
    padding: 12px 28px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}

.btn-outline-custom:hover {
    border-color: var(--oxford-gold);
    color: var(--oxford-blue);
    background: rgba(155, 140, 92, 0.05);
}

/* Info Text */
.info-text {
    font-size: 0.9rem;
    color: var(--oxford-gray);
    margin: 15px 0;
}

.info-text strong {
    color: var(--oxford-blue);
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
    .card-modern {
        padding: 30px 25px;
    }
    .nim-text {
        font-size: 1.5rem;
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
    <a href="hasil.php">
        <i class="bi bi-clipboard-check-fill"></i> Hasil Tes
    </a>
    <a href="daftar_ulang.php" class="active">
        <i class="bi bi-arrow-repeat"></i> Daftar Ulang
    </a>
    <hr>
    <a href="../logout.php" class="text-danger">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

<?php if ($tidak_lulus) { ?>

<!-- ❌ TIDAK LULUS -->
<div class="card-modern text-center">

    <div class="success-icon" style="background: rgba(198, 40, 40, 0.1);">
        <i class="bi bi-x-lg" style="color: var(--oxford-danger);"></i>
    </div>

    <h3 class="fw-bold mb-3">Daftar Ulang</h3>

    <div class="alert-danger-custom">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> 
        Maaf, Anda tidak lulus ujian
    </div>

    <div class="info-text">
        Nilai Anda: <strong><?= $nilai ?></strong><br>
        Nilai minimal kelulusan: <strong><?= $nilai_minimum ?></strong>
    </div>

    <a href="ujian.php" class="btn-primary-custom mt-3">
        <i class="bi bi-arrow-repeat"></i> Coba Lagi
    </a>

</div>

<?php } elseif ($data) { ?>

<!-- 🎓 SUDAH DAFTAR -->
<div class="card-modern text-center">

    <div class="success-icon">
        <i class="bi bi-check-lg"></i>
    </div>

    <h3 class="fw-bold mb-2">Daftar Ulang Berhasil!</h3>
    <p class="text-muted">Selamat, Anda telah resmi terdaftar sebagai mahasiswa baru</p>

    <div class="nim-box">
        <p><i class="bi bi-qr-code"></i> NOMOR INDUK MAHASISWA</p>
        <div class="nim-text"><?= $data['nim'] ?></div>
    </div>

    <div class="mt-4">
        <a href="dashboard.php" class="btn-primary-custom">
            <i class="bi bi-speedometer2"></i> Ke Dashboard
        </a>
    </div>

</div>

<?php } else { ?>

<!-- 📝 FORM DAFTAR ULANG -->
<div class="card-modern">

    <h3 class="fw-bold mb-2">Form Daftar Ulang</h3>
    <p class="text-muted mb-4">Isi data dengan benar untuk menyelesaikan pendaftaran</p>

    <div class="alert-custom">
        <i class="bi bi-info-circle-fill me-2"></i>
        Pastikan data yang Anda isikan sudah benar dan lengkap
    </div>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control"
            value="<?= htmlspecialchars($user['nama_lengkap'] ?? $user['nama']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nomor Telepon / WhatsApp</label>
            <input type="text" name="telp" class="form-control" placeholder="08xxxxxxxxxx" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat Lengkap</label>
            <textarea name="alamat" class="form-control" rows="3" placeholder="Jl. ..., RT/RW, Kelurahan, Kecamatan, Kota" required></textarea>
        </div>

        <div class="mb-4">
            <label class="form-label">Program Studi</label>
            <select name="prodi" class="form-select" required>
                <option value="">Pilih Program Studi</option>
                <option>Akuntansi</option>
                <option>Sistem Informasi</option>
                <option>Teknik Informatika</option>
                <option>Manajemen</option>
            </select>
        </div>

        <button type="submit" name="submit" class="btn-primary-custom w-100">
            <i class="bi bi-send"></i> Submit Daftar Ulang
        </button>

    </form>

</div>

<?php } ?>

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