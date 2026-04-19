<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Wonderland Samarinda</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">

    <div class="auth-top-brand">Wonderland Samarinda</div>
    <div class="auth-top-subtitle">Login Pengunjung</div>

    <div class="auth-card">

        <div class="auth-avatar-wrap">
            <div class="auth-avatar-circle">
                <i class="fas fa-user"></i>
            </div>
        </div>

        <h2 class="auth-card-title">Selamat Datang</h2>
        <p class="auth-card-desc">Masuk ke akun Anda</p>

       <form action="index.php?page=login_process" method="POST">

            <div class="auth-form-group">
                <label>Email</label>
                <div class="auth-input-wrap">
                    <i class="fas fa-envelope auth-input-icon"></i>
                    <input type="email" name="email" placeholder="email@example.com" required>
                </div>
            </div>

            <div class="auth-form-group">
                <label>Password</label>
                <div class="auth-input-wrap">
                    <i class="fas fa-lock auth-input-icon"></i>
                    <input type="password" name="password" id="loginPassword" placeholder="••••••••" class="has-toggle" required>
                    <button type="button" class="auth-toggle-pw" onclick="togglePw('loginPassword', this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="row auth-btn-submit">Login</button>
        </form>

        <p class="auth-card-footer">
            Belum punya akun? <a href="index.php?page=register">Daftar sekarang</a>
        </p>
    </div>

    <div class="auth-back-link">
        <a href="index.php">← Kembali ke Website Utama</a>
    </div>

    <script>
        function togglePw(id, btn) {
            const input = document.getElementById(id);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
