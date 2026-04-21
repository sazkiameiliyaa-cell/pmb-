<?php
session_start();
include 'config/database.php';

$error = "";
$success = "";

// PROSES REGISTER
if (isset($_POST['daftar'])) {

    $nama     = $_POST['nama'];
    $nohp     = $_POST['no_hp'];
    $email    = $_POST['email'];

    // HASH PASSWORD
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $alamat   = $_POST['alamat'];
    $tempat   = $_POST['tempat_lahir'];
    $tgl      = $_POST['tanggal_lahir'];
    $jurusan  = $_POST['jurusan'];
    $jalur    = $_POST['jalur'];

    $role     = "user";
    $status   = "proses";
    $no_test  = "PMB" . date('Y') . rand(1000, 9999);

    /* ========== CEK EMAIL ========== */
    $cek = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Email sudah terdaftar!";
    } else {

        /* ========== UPLOAD FILE ========== */
        $folder = "uploads/";
        if (!file_exists($folder)) {
            mkdir($folder, 0777, true);
        }

        function uploadFile($name, $folder)
        {
            if (isset($_FILES[$name]) && $_FILES[$name]['error'] === 0) {
                $file = time() . '_' . $name . '_' . $_FILES[$name]['name'];
                move_uploaded_file($_FILES[$name]['tmp_name'], $folder . $file);
                return $file;
            }
            return '';
        }

        $foto   = uploadFile('foto', $folder);
        $ijazah = uploadFile('ijazah', $folder);
        $kk     = uploadFile('kk', $folder);

        /* ========== INSERT DATA ========== */
        $stmt = $conn->prepare("
            INSERT INTO users
            (nama_lengkap, no_telepon, email, password, role, alamat, tempat_lahir, tanggal_lahir, jurusan, jalur_pendaftaran, foto, ijazah, kk, status_test, no_test)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "sssssssssssssss",
            $nama, $nohp, $email, $password, $role, $alamat,
            $tempat, $tgl, $jurusan, $jalur, $foto, $ijazah, $kk,
            $status, $no_test
        );

        if ($stmt->execute()) {
            $success = "Registrasi berhasil! Silakan login.";
        } else {
            $error = "Gagal menyimpan data! " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<title>Register | PMB Universitas Aksara</title>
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
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
}

.register-card {
    width: 900px;
    max-width: 100%;
    background: var(--oxford-white);
    border-radius: 32px;
    box-shadow: 0 25px 45px -12px rgba(0,33,71,0.2);
    border: 1px solid rgba(155, 140, 92, 0.2);
    overflow: hidden;
}

.register-header {
    background: linear-gradient(135deg, var(--oxford-blue), var(--oxford-accent));
    padding: 30px 35px;
    text-align: center;
    position: relative;
}

.register-header::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--oxford-gold), rgba(155,140,92,0.5));
}

.register-header h4 {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 700;
    font-size: 1.8rem;
    color: white;
    margin-bottom: 8px;
}

.register-header p {
    color: rgba(255,255,255,0.8);
    font-size: 0.9rem;
    margin: 0;
}

.register-body {
    padding: 35px;
}

/* Form styling */
.form-label {
    font-weight: 500;
    font-size: 0.8rem;
    color: var(--oxford-blue);
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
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

/* Upload area */
.upload-box {
    border: 2px dashed rgba(155, 140, 92, 0.3);
    border-radius: 16px;
    padding: 12px;
    background: var(--oxford-light);
    transition: all 0.3s;
}

.upload-box:hover {
    border-color: var(--oxford-gold);
    background: rgba(155, 140, 92, 0.03);
}

.upload-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.75rem;
    color: var(--oxford-gray);
    margin-bottom: 8px;
}

.upload-label i {
    color: var(--oxford-gold);
    font-size: 1rem;
}

.upload-box input {
    font-size: 0.8rem;
    padding: 6px 0;
}

/* Button */
.btn-register {
    background: var(--oxford-blue);
    border: none;
    border-radius: 60px;
    padding: 14px 28px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s;
    text-transform: uppercase;
    letter-spacing: 1px;
    width: 100%;
    color: white;
}

.btn-register:hover {
    background: var(--oxford-accent);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,33,71,0.25);
}

/* Alert styling */
.alert {
    border-radius: 16px;
    border: none;
    padding: 14px 20px;
    font-size: 0.85rem;
    margin-bottom: 20px;
}

.alert-danger {
    background: #FEF2F0;
    color: #C2410C;
    border-left: 4px solid #C2410C;
}

.alert-success {
    background: #EFF9F0;
    color: #2F6B3E;
    border-left: 4px solid #2F6B3E;
}

/* Link */
.login-link {
    text-align: center;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid var(--oxford-border);
}

.login-link a {
    color: var(--oxford-blue);
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
}

.login-link a:hover {
    color: var(--oxford-gold);
}

/* Row spacing */
.row.g-3 {
    --bs-gutter-y: 1rem;
}

/* Responsive */
@media (max-width: 768px) {
    .register-header {
        padding: 25px 20px;
    }
    
    .register-header h4 {
        font-size: 1.4rem;
    }
    
    .register-body {
        padding: 25px 20px;
    }
    
    .form-control, .form-select {
        padding: 10px 14px;
    }
}
</style>
</head>

<body>

<div class="register-card">
    <div class="register-header">
        <h4><i class="bi bi-mortarboard-fill me-2"></i> Universitas Aksara</h4>
        <p>Pendaftaran Mahasiswa Baru 2026/2027</p>
    </div>
    
    <div class="register-body">
        
        <?php if ($error): ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $error ?>
        </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $success ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" placeholder="Masukkan nama lengkap" required>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="tel" class="form-control" name="no_hp" placeholder="08xxxxxxxxxx" required>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" placeholder="email@example.com" required>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Minimal 6 karakter" required>
                </div>
                
                <div class="col-12">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea class="form-control" name="alamat" rows="2" placeholder="Jl. ..."></textarea>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" class="form-control" name="tempat_lahir" placeholder="Kota lahir">
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" name="tanggal_lahir">
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Jurusan</label>
                    <select name="jurusan" class="form-select">
                        <option value="Teknik Informatika">Teknik Informatika</option>
                        <option value="Sistem Informasi">Sistem Informasi</option>
                        <option value="Manajemen">Manajemen</option>
                        <option value="Akuntansi">Akuntansi</option>
                    </select>
                </div>
                
                <div class="col-12">
                    <label class="form-label">Jalur Pendaftaran</label>
                    <select name="jalur" class="form-select">
                        <option value="Prestasi">Jalur Prestasi</option>
                        <option value="Tes">Jalur Tes</option>
                        <option value="Beasiswa">Jalur Beasiswa</option>
                    </select>
                </div>
                
                <!-- Upload Files -->
                <div class="col-md-4">
                    <div class="upload-box">
                        <div class="upload-label">
                            <i class="bi bi-camera"></i> Foto 3x4
                        </div>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="upload-box">
                        <div class="upload-label">
                            <i class="bi bi-file-text"></i> Ijazah / SKL
                        </div>
                        <input type="file" name="ijazah" class="form-control" accept=".pdf,.jpg,.png">
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="upload-box">
                        <div class="upload-label">
                            <i class="bi bi-house-door"></i> Kartu Keluarga
                        </div>
                        <input type="file" name="kk" class="form-control" accept=".pdf,.jpg,.png">
                    </div>
                </div>
            </div>
            
            <button type="submit" name="daftar" class="btn btn-register mt-4">
                <i class="bi bi-send-fill me-2"></i> Daftar Sekarang
            </button>
            
            <div class="login-link">
                Sudah punya akun? <a href="login.php">Login di sini</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>