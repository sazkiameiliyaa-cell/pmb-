<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? 0;
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$id' AND role='user'"));
if(!$data){
    die("Data tidak ditemukan!");
}

if(isset($_POST['update'])){
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);
    $jalur  = mysqli_real_escape_string($conn, $_POST['jalur_pendaftaran']);

    // PERBAIKAN: Hapus koma sebelum WHERE
    mysqli_query($conn, "UPDATE users SET 
        nama_lengkap='$nama',
        email='$email',
        jurusan='$jurusan',
        jalur_pendaftaran='$jalur'
        WHERE id='$id'
    ");

    header("Location: maba.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Calon Mahasiswa | Universitas Aksara</title>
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
    background: linear-gradient(120deg, var(--oxford-light) 0%, #FFFFFF 100%);
    min-height: 100vh;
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
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 30px;
}

/* FORM CARD */
.form-card {
    background: var(--oxford-white);
    border-radius: 32px;
    box-shadow: 0 25px 45px -12px rgba(0,33,71,0.2);
    border: 1px solid rgba(155, 140, 92, 0.2);
    width: 100%;
    max-width: 550px;
    overflow: hidden;
}

.form-header {
    background: linear-gradient(135deg, var(--oxford-blue), var(--oxford-accent));
    padding: 28px 30px;
    text-align: center;
    position: relative;
}

.form-header::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--oxford-gold), rgba(155,140,92,0.5));
}

.form-header h3 {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 700;
    font-size: 1.6rem;
    color: white;
    margin-bottom: 6px;
}

.form-header p {
    color: rgba(255,255,255,0.8);
    font-size: 0.85rem;
    margin: 0;
}

.form-body {
    padding: 35px;
}

/* Form Elements */
.form-label {
    font-weight: 500;
    font-size: 0.75rem;
    color: var(--oxford-blue);
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: 0.8px;
}

.form-control, .form-select {
    border: 1px solid var(--oxford-border);
    border-radius: 12px;
    padding: 12px 16px;
    font-family: 'Inter', sans-serif;
    font-size: 0.9rem;
    transition: all 0.3s;
    background: var(--oxford-white);
}

.form-control:focus, .form-select:focus {
    border-color: var(--oxford-gold);
    box-shadow: 0 0 0 3px rgba(155, 140, 92, 0.1);
    outline: none;
}

/* Button Styles */
.btn-save {
    background: var(--oxford-blue);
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

.btn-save:hover {
    background: var(--oxford-accent);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,33,71,0.25);
    color: white;
}

.btn-back {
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

.btn-back:hover {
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

/* Responsive */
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
    }
    .form-body {
        padding: 25px;
    }
    .form-header {
        padding: 22px 25px;
    }
    .form-header h3 {
        font-size: 1.3rem;
    }
    .button-group {
        flex-direction: column;
        gap: 10px;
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
    <div class="form-card">
        <div class="form-header">
            <h3><i class="bi bi-pencil-square me-2"></i> Edit Calon Mahasiswa</h3>
            <p>Perbarui data calon mahasiswa dengan benar</p>
        </div>
        
        <div class="form-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" 
                           value="<?= htmlspecialchars($data['nama_lengkap']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" 
                           value="<?= htmlspecialchars($data['email']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jurusan</label>
                    <select name="jurusan" class="form-select" required>
                        <option value="Teknik Informatika" <?= $data['jurusan'] == 'Teknik Informatika' ? 'selected' : '' ?>>Teknik Informatika</option>
                        <option value="Sistem Informasi" <?= $data['jurusan'] == 'Sistem Informasi' ? 'selected' : '' ?>>Sistem Informasi</option>
                        <option value="Manajemen" <?= $data['jurusan'] == 'Manajemen' ? 'selected' : '' ?>>Manajemen</option>
                        <option value="Akuntansi" <?= $data['jurusan'] == 'Akuntansi' ? 'selected' : '' ?>>Akuntansi</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jalur Pendaftaran</label>
                    <select name="jalur_pendaftaran" class="form-select" required>
                        <option value="Prestasi" <?= $data['jalur_pendaftaran'] == 'Prestasi' ? 'selected' : '' ?>>Jalur Prestasi</option>
                        <option value="Tes" <?= $data['jalur_pendaftaran'] == 'Tes' ? 'selected' : '' ?>>Jalur Tes</option>
                        <option value="Beasiswa" <?= $data['jalur_pendaftaran'] == 'Beasiswa' ? 'selected' : '' ?>>Jalur Beasiswa</option>
                    </select>
                </div>

                <div class="button-group">
                    <button type="submit" name="update" class="btn-save">
                        <i class="bi bi-check-lg"></i> Simpan Perubahan
                    </button>
                    <a href="maba.php" class="btn-back">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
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