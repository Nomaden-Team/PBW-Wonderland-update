<?php
session_start();
include 'config/koneksi.php'; // Sesuaikan path jika file ini di luar

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];

    // 1. Cek di tabel ADMIN
    $query_admin = "SELECT * FROM admin WHERE email = '$email'";
// 1. Cek Admin
    $res_admin = mysqli_query($koneksi, "SELECT * FROM admin WHERE email = '$email'");
    if (mysqli_num_rows($res_admin) > 0) {
        $data = mysqli_fetch_assoc($res_admin);
        
        // HILANGKAN HASH: Langsung bandingkan teks
        if ($password == $data['password']) {
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['nama']    = $data['nama'];
            $_SESSION['role']    = 'admin';
            header("Location: admin/dashboard.php");
            exit;
        }
    }

    // 2. Cek di tabel USERS jika admin tidak ketemu
    $query_user = "SELECT * FROM users WHERE email = '$email'";
    $res_user = mysqli_query($koneksi, $query_user);

    if (mysqli_num_rows($res_user) > 0) {
        $data = mysqli_fetch_assoc($res_user);
        
        // Sesuaikan jika tabel users pakai password_verify atau teks biasa
        // Jika registrasi user pakai hash, gunakan password_verify juga di sini
        if (password_verify($password, $data['password']) || $password == $data['password']) {
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['role'] = 'user';
            header("Location: user/dashboard_user.php");
            exit;
        }
    }

    // Jika gagal semua
    echo "<script>alert('Login Gagal! Email atau Password Salah'); window.location='login.php';</script>";
}
?>
