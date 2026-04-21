<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

$batas_lulus = 75;

// Ambil data hasil test + user valid
$data = mysqli_query($conn, "
    SELECT ht.*, u.nama_lengkap, u.email 
    FROM hasil_test ht
    JOIN users u ON ht.user_id = u.id
    ORDER BY ht.nilai DESC
");

// Total peserta valid
$total_test = mysqli_num_rows($data);

// Nilai tertinggi & terendah dari peserta valid
$q_max = mysqli_query($conn, "
    SELECT MAX(ht.nilai) AS total 
    FROM hasil_test ht
    JOIN users u ON ht.user_id = u.id
");
$nilai_tertinggi = mysqli_fetch_assoc($q_max)['total'] ?? 0;

$q_min = mysqli_query($conn, "
    SELECT MIN(ht.nilai) AS total 
    FROM hasil_test ht
    JOIN users u ON ht.user_id = u.id
");
$nilai_terendah = mysqli_fetch_assoc($q_min)['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Test | Universitas Aksara</title>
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

/* Stat Card Styles */
.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: var(--oxford-white);
    border-radius: 24px;
    padding: 20px;
    border: 1px solid rgba(155, 140, 92, 0.15);
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 15px;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,33,71,0.08);
}

.stat-icon {
    width: 55px;
    height: 55px;
    background: rgba(155, 140, 92, 0.1);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: var(--oxford-gold);
}

.stat-info h3 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--oxford-blue);
    margin: 0;
    line-height: 1.2;
}

.stat-info p {
    margin: 0;
    font-size: 0.75rem;
    color: var(--oxford-gray);
    text-transform: uppercase;
    letter-spacing: 0.5px;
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

.card-header-custom {
    padding: 18px 24px;
    border-bottom: 1px solid var(--oxford-border);
    background: transparent;
}

.card-header-custom h5 {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 700;
    font-size: 1.2rem;
    color: var(--oxford-blue);
    margin: 0;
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

/* Badge Styles */
.badge-score {
    background: var(--oxford-blue);
    color: white;
    padding: 6px 12px;
    border-radius: 40px;
    font-weight: 600;
    font-size: 0.85rem;
    display: inline-block;
    min-width: 60px;
}

.badge-lulus {
    background: #10B981;
    color: white;
    padding: 6px 12px;
    border-radius: 40px;
    font-weight: 600;
    font-size: 0.75rem;
    display: inline-block;
}

.badge-tidak-lulus {
    background: #EF4444;
    color: white;
    padding: 6px 12px;
    border-radius: 40px;
    font-weight: 600;
    font-size: 0.75rem;
    display: inline-block;
}

/* Button Styles */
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
    .stats-container {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    .table-custom thead th,
    .table-custom tbody td {
        padding: 10px 12px;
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
    <a href="maba.php">
        <i class="bi bi-people-fill"></i> Data Calon Mahasiswa
    </a>
    <a href="soal.php">
        <i class="bi bi-file-text-fill"></i> Manajemen Soal
    </a>
    <a href="hasil_test.php" class="active">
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

    <div class="page-header">
        <h4><i class="bi bi-clipboard-check-fill me-2" style="color: var(--oxford-gold);"></i> Hasil Test</h4>
        <p>Rekapitulasi nilai tes calon mahasiswa baru</p>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-info">
                <h3><?= $total_test ?></h3>
                <p>Total Peserta</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-graph-up"></i>
            </div>
            <div class="stat-info">
                <h3><?= $nilai_tertinggi ?></h3>
                <p>Nilai Tertinggi</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-graph-down"></i>
            </div>
            <div class="stat-info">
                <h3><?= $nilai_terendah ?></h3>
                <p>Nilai Terendah</p>
            </div>
        </div>
    </div>

    <!-- Results Table -->
    <div class="custom-card">
        <div class="card-header-custom d-flex justify-content-between align-items-center flex-wrap">
            <h5><i class="bi bi-table me-2"></i> Daftar Hasil Test</h5>
            <small class="text-muted"><?= $total_test ?> data ditemukan</small>
        </div>
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th width="15%">Nilai</th>
                        <th width="15%">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($total_test > 0): ?>
                        <?php $no=1; mysqli_data_seek($data,0); while($h = mysqli_fetch_assoc($data)): ?>
                            <?php
                                $status_text = ($h['nilai'] >= $batas_lulus) ? "Lulus" : "Tidak Lulus";
                                $status_class = ($h['nilai'] >= $batas_lulus) ? "badge-lulus" : "badge-tidak-lulus";
                            ?>
                            <tr>
                                <td class="text-center fw-medium"><?= $no++ ?></td>
                                <td>
                                    <div class="fw-semibold" style="color: var(--oxford-blue);"><?= htmlspecialchars($h['nama_lengkap']); ?></div>
                                </td>
                                <td><?= htmlspecialchars($h['email']); ?></td>
                                <td class="text-center">
                                    <span class="badge-score"><?= htmlspecialchars($h['nilai']); ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="<?= $status_class ?>"><?= $status_text ?></span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">
                                <div class="empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <p>Belum ada hasil tes tersedia</p>
                                    <small class="text-muted">Data hasil test akan muncul setelah calon mahasiswa mengikuti tes.</small>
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