<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

// TAMBAH SOAL
if(isset($_POST['tambah'])){
    $pertanyaan = mysqli_real_escape_string($conn, $_POST['pertanyaan']);
    $a = $_POST['a'];
    $b = $_POST['b'];
    $c = $_POST['c'];
    $d = $_POST['d'];
    $jawaban = $_POST['jawaban'];

    mysqli_query($conn, "INSERT INTO soal (pertanyaan, pilihan_a, pilihan_b, pilihan_c, pilihan_d, jawaban) 
    VALUES ('$pertanyaan','$a','$b','$c','$d','$jawaban')");
    header("Location: soal.php");
    exit;
}

// EDIT SOAL
if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $pertanyaan = mysqli_real_escape_string($conn, $_POST['pertanyaan']);
    $a = $_POST['a'];
    $b = $_POST['b'];
    $c = $_POST['c'];
    $d = $_POST['d'];
    $jawaban = $_POST['jawaban'];

    mysqli_query($conn, "UPDATE soal SET 
        pertanyaan='$pertanyaan',
        pilihan_a='$a',
        pilihan_b='$b',
        pilihan_c='$c',
        pilihan_d='$d',
        jawaban='$jawaban'
    WHERE id='$id'");
    header("Location: soal.php");
    exit;
}

// HAPUS SOAL
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM soal WHERE id='$id'");
    header("Location: soal.php");
    exit;
}

// AMBIL DATA SOAL
$data = mysqli_query($conn, "SELECT * FROM soal ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Manajemen Soal | Universitas Aksara</title>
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

/* Form Styles */
.form-label {
    font-weight: 500;
    font-size: 0.85rem;
    color: var(--oxford-gray);
    margin-bottom: 6px;
}

.form-control, .form-select {
    border: 1.5px solid var(--oxford-border);
    border-radius: 12px;
    padding: 10px 14px;
    font-size: 0.85rem;
    transition: all 0.2s;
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

.btn-warning-custom {
    background: var(--oxford-gold);
    color: white;
    border: none;
    border-radius: 40px;
    padding: 6px 14px;
    font-weight: 500;
    font-size: 0.7rem;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-warning-custom:hover {
    background: #8A7B4A;
    transform: translateY(-2px);
    color: white;
}

.btn-danger-custom {
    background: #EF4444;
    color: white;
    border: none;
    border-radius: 40px;
    padding: 6px 14px;
    font-weight: 500;
    font-size: 0.7rem;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-danger-custom:hover {
    background: #DC2626;
    transform: translateY(-2px);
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
.badge-answer {
    background: var(--oxford-gold);
    color: white;
    padding: 6px 12px;
    border-radius: 40px;
    font-weight: 600;
    font-size: 0.8rem;
    display: inline-block;
    min-width: 45px;
}

/* Modal Styles */
.modal-custom .modal-content {
    border-radius: 20px;
    border: none;
    overflow: hidden;
}

.modal-custom .modal-header {
    background: var(--oxford-blue);
    color: white;
    border: none;
    padding: 18px 24px;
}

.modal-custom .modal-header h5 {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 700;
    font-size: 1.2rem;
}

.modal-custom .modal-body {
    padding: 24px;
}

.modal-custom .modal-footer {
    border-top: 1px solid var(--oxford-border);
    padding: 16px 24px;
}

/* Pilihan Container */
.pilihan-container {
    background: rgba(155, 140, 92, 0.05);
    border-radius: 12px;
    padding: 8px 12px;
}

.pilihan-container small {
    font-size: 0.75rem;
    line-height: 1.6;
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
    <a href="soal.php" class="active">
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

    <div class="page-header">
        <h4><i class="bi bi-file-text-fill me-2" style="color: var(--oxford-gold);"></i> Manajemen Soal Tes</h4>
        <p>Kelola bank soal untuk ujian seleksi calon mahasiswa baru</p>
    </div>

    <!-- FORM TAMBAH SOAL -->
    <div class="custom-card">
        <div class="card-header-custom">
            <h5><i class="bi bi-plus-circle me-2"></i> Tambah Soal Baru</h5>
        </div>
        <div class="p-4">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Pertanyaan</label>
                    <textarea name="pertanyaan" class="form-control" rows="3" required placeholder="Masukkan teks pertanyaan..."></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pilihan A</label>
                        <input type="text" name="a" class="form-control" placeholder="Opsi jawaban A" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pilihan B</label>
                        <input type="text" name="b" class="form-control" placeholder="Opsi jawaban B" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pilihan C</label>
                        <input type="text" name="c" class="form-control" placeholder="Opsi jawaban C" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pilihan D</label>
                        <input type="text" name="d" class="form-control" placeholder="Opsi jawaban D" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Jawaban Benar</label>
                    <select name="jawaban" class="form-select" style="max-width: 200px;" required>
                        <option value="">-- Pilih Jawaban --</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="D">D</option>
                    </select>
                </div>

                <button type="submit" name="tambah" class="btn-primary-custom">
                    <i class="bi bi-save"></i> Simpan Soal
                </button>
            </form>
        </div>
    </div>

    <!-- TABEL SOAL -->
    <div class="custom-card">
        <div class="card-header-custom d-flex justify-content-between align-items-center flex-wrap">
            <h5><i class="bi bi-table me-2"></i> Daftar Soal</h5>
            <small class="text-muted"><?= mysqli_num_rows($data) ?> soal tersimpan</small>
        </div>
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="35%">Pertanyaan</th>
                        <th width="30%">Pilihan</th>
                        <th width="10%">Jawaban</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($s = mysqli_fetch_assoc($data)) : ?>
                    <tr>
                        <td class="text-center fw-medium"><?= $no++ ?></td>
                        <td>
                            <div class="fw-semibold" style="color: var(--oxford-blue);"><?= htmlspecialchars($s['pertanyaan']); ?></div>
                        </td>
                        <td>
                            <div class="pilihan-container">
                                <small><strong>A.</strong> <?= htmlspecialchars($s['pilihan_a']); ?></small><br>
                                <small><strong>B.</strong> <?= htmlspecialchars($s['pilihan_b']); ?></small><br>
                                <small><strong>C.</strong> <?= htmlspecialchars($s['pilihan_c']); ?></small><br>
                                <small><strong>D.</strong> <?= htmlspecialchars($s['pilihan_d']); ?></small>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge-answer"><?= $s['jawaban']; ?></span>
                        </td>
                        <td class="text-center">
                            <button class="btn-warning-custom"
                                    data-bs-toggle="modal"
                                    data-bs-target="#edit<?= $s['id'] ?>">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <a href="?hapus=<?= $s['id'] ?>" 
                               onclick="return confirm('Apakah Anda yakin ingin menghapus soal ini?')" 
                               class="btn-danger-custom">
                               <i class="bi bi-trash3"></i> Hapus
                            </a>
                        </td>
                    </tr>

                    <!-- MODAL EDIT -->
                    <div class="modal fade modal-custom" id="edit<?= $s['id'] ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i> Edit Soal</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="post">
                                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Pertanyaan</label>
                                            <textarea name="pertanyaan" class="form-control" rows="3" required><?= htmlspecialchars($s['pertanyaan']); ?></textarea>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Pilihan A</label>
                                                <input type="text" name="a" class="form-control" value="<?= htmlspecialchars($s['pilihan_a']); ?>" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Pilihan B</label>
                                                <input type="text" name="b" class="form-control" value="<?= htmlspecialchars($s['pilihan_b']); ?>" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Pilihan C</label>
                                                <input type="text" name="c" class="form-control" value="<?= htmlspecialchars($s['pilihan_c']); ?>" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Pilihan D</label>
                                                <input type="text" name="d" class="form-control" value="<?= htmlspecialchars($s['pilihan_d']); ?>" required>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Jawaban Benar</label>
                                            <select name="jawaban" class="form-select" style="max-width: 200px;" required>
                                                <option value="A" <?= $s['jawaban']=="A"?'selected':''; ?>>A</option>
                                                <option value="B" <?= $s['jawaban']=="B"?'selected':''; ?>>B</option>
                                                <option value="C" <?= $s['jawaban']=="C"?'selected':''; ?>>C</option>
                                                <option value="D" <?= $s['jawaban']=="D"?'selected':''; ?>>D</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn-secondary-custom" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" name="edit" class="btn-primary-custom">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- END MODAL -->

                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($data) == 0): ?>
                        <tr>
                            <td colspan="5" class="text-center">
                                <div class="empty-state">
                                    <i class="bi bi-journal-bookmark-fill"></i>
                                    <p>Belum ada soal ditambahkan</p>
                                    <small class="text-muted">Silakan tambahkan soal baru menggunakan form di atas.</small>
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