<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Peminjaman Alat Outdoor</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div style="text-align: center; margin-bottom: 1.5rem;">
                <i class="fas fa-mountain" style="font-size: 3rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
            </div>
            <h2>Selamat Datang</h2>
            <p class="subtitle">Sistem Peminjaman Alat Outdoor</p>
            
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= $_SESSION['error'] ?>
                    <?php unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
            
            <form action="index.php?page=login&action=process" method="POST" onsubmit="return validateForm('loginForm')" id="loginForm">
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" required placeholder="Masukkan email Anda">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" required placeholder="Masukkan password Anda">
                </div>
                
                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            
            <div class="demo-accounts">
                <p style="margin-bottom: 10px;"><strong><i class="fas fa-info-circle"></i> Akun Demo:</strong></p>
                <p><i class="fas fa-user-shield"></i> <strong>Admin:</strong> admin@gmail.com / admin123</p>
                <p><i class="fas fa-user-tie"></i> <strong>Petugas:</strong> petugas@gmail.com / petugas123</p>
                <p><i class="fas fa-user"></i> <strong>Peminjam:</strong> peminjam@gmail.com / peminjam123</p>
            </div>
        </div>
    </div>
    <script src="assets/js/main.js"></script>
</body>
</html>
