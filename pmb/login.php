<?php
session_start();
include 'config/database.php';
$error = "";

// Proses login
if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role']; // user/admin

    // Cari user berdasarkan email dan role
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND role='$role'");
    $data = mysqli_fetch_assoc($cek);

    if ($data) {

        // ✔ Verifikasi password hash yang tersimpan di database
        if (password_verify($password, $data['password'])) {

            // Session sesuai role
            if ($role == "admin") {
                $_SESSION['admin'] = [
                    'id' => $data['id'],
                    'nama' => $data['nama_lengkap'],
                    'email' => $data['email'],
                    'role' => $data['role']
                ];
                header("Location: admin/dashboard.php");
                exit;
            } else {
                $_SESSION['user'] = [
                    'id' => $data['id'],
                    'nama' => $data['nama_lengkap'],
                    'email' => $data['email'],
                    'role' => $data['role']
                ];
                header("Location: user/dashboard.php");
                exit;
            }

        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Akun tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | Universitas Aksara</title>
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

.login-card {
    width: 460px;
    max-width: 100%;
    background: var(--oxford-white);
    border-radius: 32px;
    box-shadow: 0 25px 45px -12px rgba(0,33,71,0.2);
    border: 1px solid rgba(155, 140, 92, 0.2);
    overflow: hidden;
}

.login-header {
    background: linear-gradient(135deg, var(--oxford-blue), var(--oxford-accent));
    padding: 35px 30px;
    text-align: center;
    position: relative;
}

.login-header::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--oxford-gold), rgba(155,140,92,0.5));
}

.login-header .logo-icon {
    width: 70px;
    height: 70px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    border: 2px solid var(--oxford-gold);
}

.login-header .logo-icon i {
    font-size: 32px;
    color: var(--oxford-gold);
}

.login-header h4 {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 700;
    font-size: 1.6rem;
    color: white;
    margin-bottom: 8px;
}

.login-header p {
    color: rgba(255,255,255,0.8);
    font-size: 0.85rem;
    margin: 0;
}

.login-body {
    padding: 35px;
}

/* Form styling */
.form-label {
    font-weight: 500;
    font-size: 0.75rem;
    color: var(--oxford-blue);
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: 0.8px;
}

.form-control {
    border: 1px solid var(--oxford-border);
    border-radius: 12px;
    padding: 12px 16px;
    font-family: 'Inter', sans-serif;
    font-size: 0.9rem;
    transition: all 0.3s;
    background: var(--oxford-white);
}

.form-control:focus {
    border-color: var(--oxford-gold);
    box-shadow: 0 0 0 3px rgba(155, 140, 92, 0.1);
    outline: none;
}

/* Role Toggle */
.role-label {
    font-weight: 500;
    font-size: 0.75rem;
    color: var(--oxford-blue);
    margin-bottom: 10px;
    text-transform: uppercase;
    letter-spacing: 0.8px;
}

.role-toggle {
    display: flex;
    gap: 12px;
    margin-bottom: 24px;
}

.role-btn {
    flex: 1;
    padding: 12px;
    border-radius: 40px;
    border: 1.5px solid var(--oxford-border);
    text-align: center;
    font-weight: 500;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.3s;
    background: var(--oxford-white);
    color: var(--oxford-gray);
}

.role-btn i {
    margin-right: 8px;
    font-size: 0.9rem;
}

.role-btn.active {
    background: var(--oxford-blue);
    color: white;
    border-color: var(--oxford-blue);
    box-shadow: 0 4px 12px rgba(0,33,71,0.2);
}

.role-btn:not(.active):hover {
    border-color: var(--oxford-gold);
    background: rgba(155, 140, 92, 0.05);
}

/* Button Login */
.btn-login {
    width: 100%;
    padding: 14px;
    background: var(--oxford-blue);
    color: white;
    font-size: 0.9rem;
    font-weight: 600;
    border: none;
    border-radius: 60px;
    transition: all 0.3s;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-top: 10px;
}

.btn-login:hover {
    background: var(--oxford-accent);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,33,71,0.25);
}

.btn-login i {
    margin-right: 8px;
}

/* Alert styling */
.alert {
    border-radius: 16px;
    border: none;
    padding: 12px 18px;
    font-size: 0.85rem;
    margin-bottom: 24px;
}

.alert-danger {
    background: #FEF2F0;
    color: #C2410C;
    border-left: 4px solid #C2410C;
}

/* Link Register */
.register-link {
    text-align: center;
    margin-top: 28px;
    padding-top: 20px;
    border-top: 1px solid var(--oxford-border);
}

.register-link a {
    color: var(--oxford-blue);
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
}

.register-link a:hover {
    color: var(--oxford-gold);
}

/* Responsive */
@media (max-width: 576px) {
    .login-header {
        padding: 25px 20px;
    }
    
    .login-header h4 {
        font-size: 1.3rem;
    }
    
    .login-body {
        padding: 25px 20px;
    }
    
    .role-btn {
        padding: 10px;
        font-size: 0.75rem;
    }
}
</style>
</head>

<body>
<div class="login-card">
    <div class="login-header">
        <div class="logo-icon">
            <i class="bi bi-mortarboard-fill"></i>
        </div>
        <h4>Universitas Aksara</h4>
        <p>Silakan login untuk melanjutkan</p>
    </div>
    
    <div class="login-body">
        
        <?php if($error): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $error ?>
            </div>
        <?php endif; ?>
        
        <form method="post">
            <input type="hidden" name="role" id="roleInput" value="user">
            
            <div class="role-label">Login Sebagai</div>
            <div class="role-toggle">
                <div class="role-btn active" onclick="setRole('user', this)">
                    <i class="bi bi-person-fill"></i> Calon Mahasiswa
                </div>
                <div class="role-btn" onclick="setRole('admin', this)">
                    <i class="bi bi-shield-lock-fill"></i> Admin
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
            </div>
            
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            
            <button type="submit" name="login" class="btn-login">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>
            
            <div class="register-link">
                Belum punya akun? <a href="register.php">Daftar Sekarang</a>
            </div>
        </form>
    </div>
</div>

<script>
function setRole(role, el){
    document.getElementById('roleInput').value = role;
    document.querySelectorAll('.role-btn').forEach(btn => btn.classList.remove('active'));
    el.classList.add('active');
}
</script>

</body>
</html>