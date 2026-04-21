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

/* ============================
   CEK JIKA SUDAH PERNAH UJIAN
=============================== */
$cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM hasil_test WHERE user_id='$user_id'"));
if ($cek) {
    header("Location: hasil.php");
    exit;
}

/* ============================
   AMBIL SOAL PERTAMA KALI
=============================== */
if (!isset($_SESSION['soal_list'])) {
    $q = mysqli_query($conn, "SELECT * FROM soal ORDER BY RAND()");
    $_SESSION['soal_list'] = mysqli_fetch_all($q, MYSQLI_ASSOC);
    $_SESSION['index'] = 0;
    $_SESSION['jawaban_user'] = [];
    $_SESSION['timer'] = time();
}

$soal_list = $_SESSION['soal_list'];
$index = $_SESSION['index'];
$total_soal = count($soal_list);

/* ============================
   TIMER
=============================== */
$waktu_per_soal = 60;
$sisa_waktu = $waktu_per_soal - (time() - $_SESSION['timer']);

if ($sisa_waktu <= 0) {
    $_SESSION['index']++;
    $_SESSION['timer'] = time();
    header("Location: ujian.php");
    exit;
}

/* ============================
   TOMBOL NEXT
=============================== */
if (isset($_POST['next'])) {
    if (isset($_POST['pilih'])) {
        $_SESSION['jawaban_user'][$_POST['soal_id']] = $_POST['pilih'];
    }
    $_SESSION['index']++;
    $_SESSION['timer'] = time();
    header("Location: ujian.php");
    exit;
}

/* ============================
   TOMBOL PREV
=============================== */
if (isset($_POST['prev'])) {
    $_SESSION['index']--;
    $_SESSION['timer'] = time();
    header("Location: ujian.php");
    exit;
}

/* ============================
   TOMBOL FINISH
=============================== */
if (isset($_POST['finish'])) {

    if (isset($_POST['pilih'])) {
        $_SESSION['jawaban_user'][$_POST['soal_id']] = $_POST['pilih'];
    }

    $benar = 0;

    foreach ($_SESSION['jawaban_user'] as $soal_id => $jawaban) {
        $q = mysqli_fetch_assoc(mysqli_query($conn, "SELECT jawaban FROM soal WHERE id='$soal_id'"));
        if ($jawaban == $q['jawaban']) $benar++;
    }

    $nilai = ($total_soal > 0) ? ($benar / $total_soal) * 100 : 0;

    mysqli_query($conn, "DELETE FROM hasil_test WHERE user_id='$user_id'");
    mysqli_query($conn, "INSERT INTO hasil_test(user_id,nilai) VALUES('$user_id','$nilai')");

    // bersihkan sesi
    unset($_SESSION['soal_list']);
    unset($_SESSION['index']);
    unset($_SESSION['jawaban_user']);

    header("Location: hasil.php");
    exit;
}

/* ============================
   DATA SOAL SEKARANG
=============================== */
$soal = $soal_list[$index];
$progress = (($index + 1) / $total_soal) * 100;
$jawaban_sebelumnya = $_SESSION['jawaban_user'][$soal['id']] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Ujian Masuk | Universitas Aksara</title>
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
    overflow: hidden;
    transition: all 0.3s;
    margin-bottom: 25px;
    padding: 30px;
}

.custom-card:hover {
    box-shadow: 0 10px 30px rgba(0,33,71,0.05);
}

/* Timer Box */
.timer-box {
    background: rgba(239, 68, 68, 0.05);
    border-left: 5px solid #EF4444;
    padding: 15px 20px;
    border-radius: 16px;
    font-weight: 600;
    color: #d72626;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.timer-box i {
    font-size: 1.5rem;
}

.timer-box span {
    font-size: 1.2rem;
    font-family: monospace;
    background: white;
    padding: 4px 12px;
    border-radius: 40px;
}

/* Progress Bar */
.progress-custom {
    height: 8px;
    background-color: rgba(155, 140, 92, 0.2);
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 12px;
}

.progress-custom .progress-bar {
    background: var(--oxford-blue);
    border-radius: 10px;
    transition: width 0.3s ease;
}

/* Soal Counter */
.soal-counter {
    font-size: 0.85rem;
    color: var(--oxford-gray);
    margin-bottom: 20px;
    display: inline-block;
    background: rgba(155, 140, 92, 0.1);
    padding: 5px 15px;
    border-radius: 40px;
}

/* Pertanyaan */
.pertanyaan {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 700;
    font-size: 1.4rem;
    color: var(--oxford-blue);
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid rgba(155, 140, 92, 0.2);
}

/* Opsi Jawaban */
.option {
    display: flex;
    align-items: center;
    gap: 15px;
    width: 100%;
    border: 1px solid var(--oxford-border);
    border-radius: 16px;
    padding: 14px 20px;
    margin-bottom: 12px;
    cursor: pointer;
    transition: all 0.2s;
    background: var(--oxford-white);
}

.option:hover {
    background: rgba(155, 140, 92, 0.05);
    border-color: var(--oxford-gold);
    transform: translateX(5px);
}

.option input {
    width: 18px;
    height: 18px;
    accent-color: var(--oxford-blue);
    cursor: pointer;
}

.option .label-text {
    font-size: 0.95rem;
    color: var(--oxford-gray);
    flex: 1;
}

.option input:checked + .label-text {
    font-weight: 600;
    color: var(--oxford-blue);
}

/* Button Styles */
.btn-primary-custom {
    background: var(--oxford-blue);
    color: white;
    border: none;
    border-radius: 40px;
    padding: 10px 28px;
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
    padding: 10px 28px;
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
    transform: translateY(-2px);
}

.btn-success-custom {
    background: #10B981;
    color: white;
    border: none;
    border-radius: 40px;
    padding: 10px 28px;
    font-weight: 500;
    font-size: 0.85rem;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-success-custom:hover {
    background: #059669;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(16,185,129,0.2);
    color: white;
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
    .pertanyaan {
        font-size: 1.2rem;
    }
    .option {
        padding: 12px 16px;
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
        <p>Panel Calon Mahasiswa</p>
    </div>
    <a href="dashboard.php">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="instruksi.php">
        <i class="bi bi-info-circle"></i> Instruksi Tes
    </a>
    <a href="ujian.php" class="active">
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

    <div class="page-header">
        <h4><i class="bi bi-pencil-square me-2" style="color: var(--oxford-gold);"></i> Ujian Masuk Mahasiswa Baru</h4>
        <p>Kerjakan soal dengan teliti dan perhatikan waktu yang tersedia</p>
    </div>

    <!-- Timer Box -->
    <div class="timer-box">
        <i class="bi bi-hourglass-split"></i>
        <span>⏳ Waktu tersisa: <span id="timer"><?= $sisa_waktu ?></span> detik</span>
    </div>

    <!-- Progress Bar -->
    <div class="progress-custom">
        <div class="progress-bar" style="width: <?= $progress ?>%"></div>
    </div>
    
    <div class="soal-counter">
        <i class="bi bi-question-circle me-1"></i> Soal <?= $index + 1 ?> dari <?= $total_soal ?>
    </div>

    <div class="custom-card">
        <form method="post">
            <div class="pertanyaan">
                <?= htmlspecialchars($soal['pertanyaan']); ?>
            </div>

            <?php foreach(['a','b','c','d'] as $opt):
                $huruf = strtoupper($opt);
            ?>
            <label class="option">
                <input type="radio" name="pilih" value="<?= $huruf ?>" <?= ($jawaban_sebelumnya == $huruf) ? 'checked' : '' ?>>
                <span class="label-text"><?= $huruf ?>. <?= htmlspecialchars($soal['pilihan_'.$opt]); ?></span>
            </label>
            <?php endforeach; ?>

            <input type="hidden" name="soal_id" value="<?= $soal['id']; ?>">

            <div class="d-flex justify-content-between mt-4">
                <?php if ($index > 0): ?>
                    <button name="prev" class="btn-secondary-custom">
                        <i class="bi bi-arrow-left"></i> Sebelumnya
                    </button>
                <?php else: ?>
                    <div></div>
                <?php endif; ?>

                <?php if ($index < $total_soal - 1): ?>
                    <button name="next" class="btn-primary-custom">
                        Selanjutnya <i class="bi bi-arrow-right"></i>
                    </button>
                <?php else: ?>
                    <button name="finish" class="btn-success-custom" onclick="return confirm('Apakah Anda yakin ingin menyelesaikan ujian?')">
                        <i class="bi bi-check-lg"></i> Selesai & Kirim
                    </button>
                <?php endif; ?>
            </div>
        </form>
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

// Timer countdown
let waktu = <?= $sisa_waktu ?>;
let timerDisplay = document.getElementById("timer");

let countdown = setInterval(() => {
    waktu--;
    timerDisplay.innerHTML = waktu;

    if (waktu <= 0) {
        clearInterval(countdown);
        // Auto submit next or finish based on current page
        const nextBtn = document.querySelector("button[name='next']");
        const finishBtn = document.querySelector("button[name='finish']");
        if (nextBtn) {
            nextBtn.click();
        } else if (finishBtn) {
            finishBtn.click();
        }
    }
}, 1000);
</script>

</body>
</html>