<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query($conn,"SELECT * FROM users WHERE role='user' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Calon Mahasiswa | Universitas Aksara</title>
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

/* Button Styles */
.btn-primary-custom {
    background: var(--oxford-blue);
    color: white;
    border: none;
    border-radius: 40px;
    padding: 10px 24px;
    font-weight: 500;
    font-size: 0.85rem;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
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
    padding: 10px 24px;
    font-weight: 500;
    font-size: 0.85rem;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-secondary-custom:hover {
    border-color: var(--oxford-gold);
    color: var(--oxford-blue);
    background: rgba(155, 140, 92, 0.05);
}

/* Card Styles */
.custom-card {
    background: var(--oxford-white);
    border: 1px solid rgba(155, 140, 92, 0.15);
    border-radius: 24px;
    overflow: hidden;
    transition: all 0.3s;
    margin-bottom: 25px;
}

.custom-card:hover {
    box-shadow: 0 10px 30px rgba(0,33,71,0.05);
}

/* Table Styles */
.table-custom {
    margin-bottom: 0;
}

.table-custom thead th {
    background: var(--oxford-blue);
    color: white;
    font-weight: 600;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 16px 20px;
    border: none;
}

.table-custom tbody td {
    padding: 14px 20px;
    vertical-align: middle;
    border-bottom: 1px solid rgba(155, 140, 92, 0.1);
    color: var(--oxford-gray);
    font-size: 0.85rem;
}

.table-custom tbody tr:hover {
    background: rgba(155, 140, 92, 0.03);
}

.table-custom tbody tr:last-child td {
    border-bottom: none;
}

/* Action Buttons */
.btn-action {
    padding: 6px 14px;
    border-radius: 40px;
    font-size: 0.7rem;
    font-weight: 500;
    transition: all 0.2s;
    margin: 0 3px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-edit {
    background: rgba(155, 140, 92, 0.15);
    color: var(--oxford-gold);
    border: none;
}

.btn-edit:hover {
    background: var(--oxford-gold);
    color: white;
    transform: translateY(-2px);
}

.btn-delete {
    background: rgba(239, 68, 68, 0.15);
    color: #EF4444;
    border: none;
}

.btn-delete:hover {
    background: #EF4444;
    color: white;
    transform: translateY(-2px);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state i {
    font-size: 4rem;
    color: rgba(155, 140, 92, 0.3);
    margin-bottom: 20px;
}

.empty-state p {
    color: var(--oxford-gray);
    font-size: 0.9rem;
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
    .table-custom thead th,
    .table-custom tbody td {
        padding: 10px 12px;
    }
    .btn-action {
        padding: 4px 10px;
        font-size: 0.65rem;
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

    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h4><i class="bi bi-people-fill me-2" style="color: var(--oxford-gold);"></i> Data Calon Mahasiswa</h4>
            <p>Kelola data pendaftar, edit, atau hapus data mahasiswa baru</p>
        </div>
        <a href="maba_tambah.php" class="btn-primary-custom">
            <i class="bi bi-plus-lg"></i> Tambah Data
        </a>
    </div>

    <div class="custom-card">
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>

                        <th width="5%">No</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Jurusan</th>
                        <th>Jalur Pendaftaran</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($data) > 0): ?>
                        <?php $no=1; while($m = mysqli_fetch_assoc($data)): ?>
                        <tr>
                            <td class="text-center fw-medium"><?= $no++ ?></td>
                            <td>
                                <div class="fw-semibold" style="color: var(--oxford-blue);"><?= htmlspecialchars($m['nama_lengkap']) ?></div>
                                <small class="text-muted">No. Test: <?= htmlspecialchars($m['no_test'] ?? '-') ?></small>
                            </td>
                            <td><?= htmlspecialchars($m['email']) ?></td>
                            <td><?= htmlspecialchars($m['jurusan']) ?></td>
                            <td><?= htmlspecialchars($m['jalur_pendaftaran']) ?></td>
                            <td>
                                <a href="maba_edit.php?id=<?= $m['id'] ?>" class="btn-action btn-edit">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <a href="maba_hapus.php?id=<?= $m['id'] ?>" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus data <?= htmlspecialchars($m['nama_lengkap']) ?>?')" 
                                   class="btn-action btn-delete">
                                    <i class="bi bi-trash3"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">
                                <div class="empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <p>Belum ada data calon mahasiswa</p>
                                    <a href="maba_tambah.php" class="btn-primary-custom mt-2">
                                        <i class="bi bi-plus-lg"></i> Tambah Data Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        <a href="dashboard.php" class="btn-secondary-custom">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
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