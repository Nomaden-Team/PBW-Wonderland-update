<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Wonderland Samarinda</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">

    <div class="auth-top-brand">Wonderland Samarinda</div>
    <div class="auth-top-subtitle">Daftar Akun Pengunjung</div>

    <div class="auth-card">

        <div class="auth-avatar-wrap">
            <div class="auth-avatar-circle">
                <i class="fas fa-user"></i>
            </div>
        </div>

        <h2 class="auth-card-title">Buat Akun Baru</h2>
        <p class="auth-card-desc">Daftar untuk upload foto & booking tiket</p>

        <form action="index.php?page=register_process" method="POST">

            <div class="auth-form-group">
                <label>Nama Lengkap</label>
                <div class="auth-input-wrap">
                    <i class="fas fa-user auth-input-icon"></i>
                    <input type="text" name="nama" placeholder="Ahmad Hidayat" required>
                </div>
            </div>

            <div class="auth-form-group">
                <label>Email</label>
                <div class="auth-input-wrap">
                    <i class="fas fa-envelope auth-input-icon"></i>
                    <input type="email" name="email" placeholder="ahmad@email.com" required>
                </div>
            </div>

            <div class="auth-form-group">
                <label>No. Telepon</label>
                <div class="auth-input-wrap">
                    <i class="fas fa-phone auth-input-icon"></i>
                    <input type="text" name="no_telp" placeholder="081234567890" required>
                </div>
            </div>

            <div class="auth-form-group">
                <label>Password</label>
                <div class="auth-input-wrap">
                    <i class="fas fa-lock auth-input-icon"></i>
                    <input type="password" name="password" id="regPassword" placeholder="Min. 6 karakter" class="has-toggle" required>
                    <button type="button" class="auth-toggle-pw" onclick="togglePw('regPassword', this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="auth-form-group">
                <label>Konfirmasi Password</label>
                <div class="auth-input-wrap">
                    <i class="fas fa-lock auth-input-icon"></i>
                    <input type="password" name="confirm_password" id="regConfirm" placeholder="Ketik ulang password" class="has-toggle" required>
                    <button type="button" class="auth-toggle-pw" onclick="togglePw('regConfirm', this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="auth-btn-submit">Daftar Sekarang</button>
        </form>

        <p class="auth-card-footer">
            Sudah punya akun? <a href="index.php?page=login">Login di sini</a>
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
</html>
