<?php

require_once __DIR__ . '/../models/UserModel.php';

class UserController
{
    private UserModel $userModel;

    public function __construct(mysqli $db)
    {
        $this->userModel = new UserModel($db);
    }

    private function requireLogin(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }
    }

    public function uploadFotoPage(): void
    {
        $this->requireLogin();
        $userId = (int) $_SESSION['user_id'];
        $nama   = $_SESSION['nama'] ?? 'Pengunjung';
        $email  = $_SESSION['email'] ?? '';
        $fotos  = $this->userModel->getUserPhotos($userId);
        require __DIR__ . '/../views/user/upload_foto.php';
    }

    public function reservasiPage(): void
    {
        $this->requireLogin();
        $userId     = (int) $_SESSION['user_id'];
        $nama       = $_SESSION['nama'] ?? 'Pengunjung';
        $email      = $_SESSION['email'] ?? '';
        $fotos      = $this->userModel->getUserPhotos($userId);
        $reservasis = []; // placeholder, connect to ReservasiModel when ready
        require __DIR__ . '/../views/user/reservasi.php';
    }

    public function dashboard(): void
    {
        $this->requireLogin();

        $userId     = (int) $_SESSION['user_id'];
        $nama       = $_SESSION['nama'] ?? 'Pengunjung';
        $email      = $_SESSION['email'] ?? '';
        $fotos      = $this->userModel->getUserPhotos($userId);
        $reservasis = []; // placeholder, connect to ReservasiModel when ready

        require __DIR__ . '/../views/user/dashboard.php';
    }

    public function uploadFoto(): void
    {
        $this->requireLogin();

        if (!isset($_FILES['foto']) || $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE) {
            header('Location: index.php?page=user_dashboard&status=error&msg=Tidak ada file dipilih.');
            exit;
        }

        $file = $_FILES['foto'];
        $error = $file['error'];
        $tmpName = $file['tmp_name'];
        $size = $file['size'];
        $origName = $file['name'];

        if ($error !== UPLOAD_ERR_OK) {
            header('Location: index.php?page=user_dashboard&status=error&msg=Upload gagal (kode error: ' . $error . ')');
            exit;
        }

        $maksSize = 5 * 1024 * 1024;
        if ($size > $maksSize) {
            header('Location: index.php?page=user_dashboard&status=error&msg=Ukuran file maksimal 5MB.');
            exit;
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $tmpName);
        finfo_close($finfo);

        if (!in_array($mime, $allowedTypes, true)) {
            header('Location: index.php?page=user_dashboard&status=error&msg=Format file harus JPG, PNG, atau WEBP.');
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $ext = pathinfo($origName, PATHINFO_EXTENSION);
        $namaFile = 'foto_' . $userId . '_' . time() . '.' . strtolower($ext);

        $folderUpload = __DIR__ . '/../../uploads/';
        if (!is_dir($folderUpload)) {
            mkdir($folderUpload, 0755, true);
        }

        $tujuan = $folderUpload . $namaFile;
        if (!move_uploaded_file($tmpName, $tujuan)) {
            header('Location: index.php?page=user_dashboard&status=error&msg=Gagal menyimpan file.');
            exit;
        }

        $caption = $_POST['caption'] ?? '';

        if ($this->userModel->addUserPhoto($userId, $namaFile, $caption)) {
            header('Location: index.php?page=user_dashboard&status=success&msg=Foto terupload! Menunggu persetujuan admin.');
            exit;
        }

        unlink($tujuan);
        header('Location: index.php?page=user_dashboard&status=error&msg=Gagal menyimpan ke database.');
        exit;
    }

    public function hapusFoto(): void
    {
        $this->requireLogin();

        $userId = (int) $_SESSION['user_id'];
        $fotoId = (int) ($_POST['foto_id'] ?? 0);

        if ($fotoId <= 0) {
            header('Location: index.php?page=user_dashboard&status=error&msg=ID foto tidak valid.');
            exit;
        }

        $foto = $this->userModel->getUserPhoto($fotoId, $userId);
        if (!$foto) {
            header('Location: index.php?page=user_dashboard&status=error&msg=Foto tidak ditemukan.');
            exit;
        }

        $pathFile = __DIR__ . '/../../uploads/' . $foto['nama_file'];
        if (file_exists($pathFile)) {
            unlink($pathFile);
        }

        $this->userModel->deleteUserPhoto($fotoId, $userId);
        header('Location: index.php?page=user_dashboard&status=success');
        exit;
    }
}
