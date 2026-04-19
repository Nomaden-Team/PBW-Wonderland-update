<?php

require_once __DIR__ . '/../models/UserModel.php';

class AuthController
{
    private UserModel $userModel;

    public function __construct(mysqli $db)
    {
        $this->userModel = new UserModel($db);
    }

    public function showLogin(): void
    {
        require __DIR__ . '/../views/auth/login.php';
    }

    public function showRegister(): void
    {
        require __DIR__ . '/../views/auth/register.php';
    }

    public function login(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=login");
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $admin = $this->userModel->findAdminByEmail($email);
        if ($admin && $password === ($admin['password'] ?? '')) {
            $_SESSION['user_id'] = $admin['id'];
            $_SESSION['nama'] = $admin['nama'] ?? 'Admin';
            $_SESSION['email'] = $admin['email'] ?? '';
            $_SESSION['role'] = 'admin';
            header("Location: index.php?page=admin_dashboard");
            exit;
        }

        $user = $this->userModel->findUserByEmail($email);
        if ($user && (password_verify($password, $user['password']) || $password === ($user['password'] ?? ''))) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'] ?? 'Pengunjung';
            $_SESSION['email'] = $user['email'] ?? '';
            $_SESSION['role'] = 'user';
            header("Location: index.php?page=user_dashboard");
            exit;
        }

        echo "<script>alert('Login Gagal! Email atau Password Salah'); window.location='index.php?page=login';</script>";
    }

    public function register(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=register");
            exit;
        }

        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $noTelp = trim($_POST['no_telp'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($this->userModel->findUserByEmail($email)) {
            echo "<script>alert('Email sudah digunakan!'); window.location='index.php?page=register';</script>";
            exit;
        }

        if ($this->userModel->createUser($nama, $email, $noTelp, $password)) {
            echo "<script>alert('Registrasi Berhasil! Silakan Login'); window.location='index.php?page=login';</script>";
            exit;
        }

        echo "Error: gagal menyimpan data.";
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
