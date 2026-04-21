<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

// Ambil data user
$data = mysqli_query($conn, "
    SELECT u.nama_lengkap, u.email, u.created_at
    FROM users u
    WHERE u.role='user'
    ORDER BY u.id DESC
");

// Hitung total
$total = mysqli_num_rows($data);
$baru_arr = [];

// Hitung pendaftar hari ini
$hari_ini = date('Y-m-d');
$query_hari_ini = mysqli_query($conn, "
    SELECT COUNT(*) as total FROM users 
    WHERE role='user' AND DATE(created_at) = '$hari_ini'
");
$hari_ini_count = mysqli_fetch_assoc($query_hari_ini)['total'];

// Hitung pendaftar bulan ini
$bulan_ini = date('Y-m');
$query_bulan_ini = mysqli_query($conn, "
    SELECT COUNT(*) as total FROM users 
    WHERE role='user' AND DATE_FORMAT(created_at, '%Y-%m') = '$bulan_ini'
");
$bulan_ini_count = mysqli_fetch_assoc($query_bulan_ini)['total'];

// Hitung persentase kenaikan (contoh: dibanding bulan lalu)
$bulan_lalu = date('Y-m', strtotime('-1 month'));
$query_bulan_lalu = mysqli_query($conn, "
    SELECT COUNT(*) as total FROM users 
    WHERE role='user' AND DATE_FORMAT(created_at, '%Y-%m') = '$bulan_lalu'
");
$bulan_lalu_count = mysqli_fetch_assoc($query_bulan_lalu)['total'];
$trend = $bulan_lalu_count > 0 ? round((($bulan_ini_count - $bulan_lalu_count) / $bulan_lalu_count) * 100) : 0;

while($row = mysqli_fetch_assoc($data)){
    $baru_arr[] = $row;
}

// Ambil 5 terbaru
$baru = array_slice($baru_arr, 0, 5);

// Fungsi untuk membuat kalender
function renderCalendar($month, $year) {
    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
    $firstDayOfMonth = date('N', strtotime("$year-$month-01"));
    $currentDay = date('j');
    $currentMonth = date('n');
    $currentYear = date('Y');
    
    $calendar = '<div class="mini-calendar">';
    $calendar .= '<div class="calendar-header">' . $months[$month-1] . ' ' . $year . '</div>';
    $calendar .= '<div class="calendar-weekdays">';
    $calendar .= '<div class="calendar-weekday">Sen</div>';
    $calendar .= '<div class="calendar-weekday">Sel</div>';
    $calendar .= '<div class="calendar-weekday">Rab</div>';
    $calendar .= '<div class="calendar-weekday">Kam</div>';
    $calendar .= '<div class="calendar-weekday">Jum</div>';
    $calendar .= '<div class="calendar-weekday">Sab</div>';
    $calendar .= '<div class="calendar-weekday">Min</div>';
    $calendar .= '</div>';
    $calendar .= '<div class="calendar-days">';
    
    // Empty cells for days before the first day of month
    for($i = 1; $i < $firstDayOfMonth; $i++) {
        $calendar .= '<div class="calendar-day empty"></div>';
    }
    
    // Days of the month
    for($day = 1; $day <= $daysInMonth; $day++) {
        $isToday = ($day == $currentDay && $month == $currentMonth && $year == $currentYear);
        $todayClass = $isToday ? ' today' : '';
        $calendar .= '<div class="calendar-day' . $todayClass . '">' . $day . '</div>';
    }
    
    $calendar .= '</div>';
    $calendar .= '</div>';
    
    return $calendar;
}

$currentMonth = date('n');
$currentYear = date('Y');
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin | Universitas Aksara</title>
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
    --success-green: #10B981;
    --danger-red: #EF4444;
    --warning-orange: #F59E0B;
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

/* SIDEBAR */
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

/* Welcome Card */
.welcome-card {
    background: linear-gradient(135deg, var(--oxford-blue) 0%, var(--oxford-accent) 100%);
    border-radius: 24px;
    padding: 25px 30px;
    margin-bottom: 30px;
    color: white;
    position: relative;
    overflow: hidden;
}

.welcome-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(155,140,92,0.1) 0%, transparent 70%);
    pointer-events: none;
}

.welcome-card h2 {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 700;
    font-size: 1.8rem;
    margin-bottom: 5px;
}

.welcome-card p {
    margin: 0;
    opacity: 0.9;
    font-size: 0.9rem;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card-modern {
    background: var(--oxford-white);
    border-radius: 24px;
    padding: 20px;
    border: 1px solid rgba(155, 140, 92, 0.15);
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
}

.stat-card-modern:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,33,71,0.08);
}

.stat-card-modern .stat-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
}

.stat-card-modern .stat-icon {
    width: 48px;
    height: 48px;
    background: rgba(155, 140, 92, 0.1);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: var(--oxford-gold);
}

.stat-card-modern .trend {
    font-size: 0.75rem;
    padding: 4px 8px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    gap: 4px;
}

.trend-up {
    background: rgba(16, 185, 129, 0.1);
    color: var(--success-green);
}

.trend-down {
    background: rgba(239, 68, 68, 0.1);
    color: var(--danger-red);
}

.stat-card-modern .stat-value {
    font-family: 'Cormorant Garamond', serif;
    font-size: 2rem;
    font-weight: 700;
    color: var(--oxford-blue);
    margin-bottom: 5px;
}

.stat-card-modern .stat-label {
    font-size: 0.75rem;
    color: var(--oxford-gray);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Activity Feed */
.activity-feed {
    list-style: none;
    padding: 0;
    margin: 0;
}

.activity-feed li {
    display: flex;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid var(--oxford-border);
}

.activity-feed li:last-child {
    border-bottom: none;
}

.activity-icon {
    width: 32px;
    height: 32px;
    background: rgba(155, 140, 92, 0.1);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    color: var(--oxford-gold);
}

.activity-content {
    flex: 1;
}

.activity-title {
    font-size: 0.85rem;
    font-weight: 500;
    color: var(--oxford-blue);
    margin-bottom: 2px;
}

.activity-time {
    font-size: 0.7rem;
    color: var(--oxford-gray);
}

/* Info Cards Grid */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 25px;
    margin-bottom: 30px;
}

.info-card {
    background: var(--oxford-white);
    border-radius: 24px;
    padding: 20px;
    border: 1px solid rgba(155, 140, 92, 0.15);
    transition: all 0.3s;
}

.info-card:hover {
    box-shadow: 0 10px 30px rgba(0,33,71,0.05);
}

.info-card h5 {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 700;
    font-size: 1rem;
    color: var(--oxford-blue);
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.info-card h5 i {
    color: var(--oxford-gold);
}

/* Mini Calendar Styles */
.mini-calendar {
    width: 100%;
    background: var(--oxford-white);
    border-radius: 16px;
    overflow: hidden;
}

.calendar-header {
    text-align: center;
    font-weight: 600;
    padding: 12px;
    background: var(--oxford-light);
    color: var(--oxford-blue);
    font-size: 1rem;
    border-bottom: 1px solid var(--oxford-border);
}

.calendar-weekdays {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    background: var(--oxford-white);
    border-bottom: 1px solid var(--oxford-border);
}

.calendar-weekday {
    text-align: center;
    padding: 8px 4px;
    font-size: 0.7rem;
    font-weight: 600;
    color: var(--oxford-gold);
}

.calendar-days {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
}

.calendar-day {
    text-align: center;
    padding: 8px 4px;
    font-size: 0.75rem;
    color: var(--oxford-gray);
    border-bottom: 1px solid rgba(155, 140, 92, 0.1);
    transition: all 0.2s;
}

.calendar-day:not(.empty):hover {
    background: rgba(155, 140, 92, 0.1);
    cursor: pointer;
}

.calendar-day.empty {
    color: transparent;
    background: transparent;
}

.calendar-day.today {
    background: var(--oxford-gold);
    color: white;
    border-radius: 50%;
    font-weight: 600;
    width: 28px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Table Styles */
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

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state i {
    font-size: 4rem;
    color: rgba(155, 140, 92, 0.3);
    margin-bottom: 20px;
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
    .stats-grid {
        grid-template-columns: 1fr;
    }
    .info-grid {
        grid-template-columns: 1fr;
    }
}
</style>
</head>
<body>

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
    <a href="dashboard.php" class="active">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="maba.php">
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

    <!-- Welcome Card -->
    <div class="welcome-card">
        <h2>Selamat datang, <?= htmlspecialchars($_SESSION['admin']['nama']); ?></h2>
        <p>Selamat datang di panel administrasi Penerimaan Mahasiswa Baru Universitas Aksara</p>
    </div>

    <!-- Stats Cards with Trend -->
    <div class="stats-grid">
        <div class="stat-card-modern">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="trend <?= $trend >= 0 ? 'trend-up' : 'trend-down' ?>">
                    <i class="bi bi-<?= $trend >= 0 ? 'arrow-up' : 'arrow-down' ?>"></i>
                    <?= abs($trend) ?>%
                </div>
            </div>
            <div class="stat-value"><?= $total ?></div>
            <div class="stat-label">Total Pendaftar</div>
        </div>
        
        <div class="stat-card-modern">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="bi bi-calendar-today"></i>
                </div>
            </div>
            <div class="stat-value"><?= $hari_ini_count ?></div>
            <div class="stat-label">Pendaftar Hari Ini</div>
        </div>
        
        <div class="stat-card-modern">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="bi bi-calendar-month"></i>
                </div>
            </div>
            <div class="stat-value"><?= $bulan_ini_count ?></div>
            <div class="stat-label">Pendaftar Bulan Ini</div>
        </div>
    </div>

    <!-- Activity Feed & Calendar -->
    <div class="info-grid">
        <!-- Recent Activity -->
        <div class="info-card">
            <h5><i class="bi bi-clock-history"></i> Aktivitas Terbaru</h5>
            <ul class="activity-feed">
                <?php if(count($baru) > 0): ?>
                    <?php foreach(array_slice($baru, 0, 5) as $u): ?>
                    <li>
                        <div class="activity-icon">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-title"><?= htmlspecialchars($u['nama_lengkap']) ?> mendaftar</div>
                            <div class="activity-time"><?= date("d M Y, H:i", strtotime($u['created_at'])) ?></div>
                        </div>
                    </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li class="text-center py-3 text-muted">Belum ada aktivitas</li>
                <?php endif; ?>
            </ul>
        </div>

        <!-- Mini Calendar -->
        <div class="info-card">
            <h5><i class="bi bi-calendar3"></i> Kalender <?= date('Y') ?></h5>
            <?= renderCalendar($currentMonth, $currentYear) ?>
        </div>
    </div>

    <!-- Pendaftar Terbaru Table -->
    <div class="custom-card">
        <div class="card-header-custom d-flex justify-content-between align-items-center flex-wrap">
            <h5><i class="bi bi-clock-history me-2"></i> Pendaftar Terbaru</h5>
           
        </div>
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                        <th width="5%">No</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Tanggal Daftar</th>
                    </thead>
                <tbody>
                    <?php if(count($baru) > 0): ?>
                        <?php $no=1; foreach($baru as $u): ?>
                                <td class="text-center fw-medium"><?= $no++ ?></td>
                                <td>
                                    <div class="fw-semibold" style="color: var(--oxford-blue);"><?= htmlspecialchars($u['nama_lengkap']); ?></div>
                                </td>
                                <td><?= htmlspecialchars($u['email']); ?></td>
                                <td><?= date("d M Y", strtotime($u['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">
                                <div class="empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <p>Belum ada data pendaftar</p>
                                    <small class="text-muted">Data pendaftar akan muncul setelah calon mahasiswa mendaftar.</small>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        <a href="hasil_test.php" class="btn-secondary-custom">
            <i class="bi bi-clipboard-check"></i> Lihat Hasil Test
        </a>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const menuToggle = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');

if(menuToggle) {
    menuToggle.style.display = 'block';
    menuToggle.addEventListener('click', function() {
        sidebar.classList.toggle('show');
    });
    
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