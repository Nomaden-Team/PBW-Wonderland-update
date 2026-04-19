<?php

require_once __DIR__ . '/../models/ReservasiModel.php';
require_once __DIR__ . '/../models/UlasanModel.php';
class AdminController
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    private function requireAdmin(): void
    {
        if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
            header("Location: index.php?page=login");
            exit;
        }
    }

    public function dashboard(): void
{
    $this->requireAdmin();
    $active_page = 'dashboard';

    $total_reservasi = $this->db->query("SELECT COUNT(*) FROM reservasi")->fetch_row()[0] ?? 0;
    $wahana_aktif = $this->db->query("SELECT COUNT(*) FROM wahana WHERE status='aktif'")->fetch_row()[0] ?? 0;

    $pengunjung_hari = 0;
    $revenue = 0;

    $res_terbaru = $this->db->query(
        "SELECT * FROM reservasi ORDER BY created_at DESC LIMIT 5"
    )->fetch_all(MYSQLI_ASSOC);

    $wahana_populer = $this->db->query(
        "SELECT * FROM wahana WHERE status='aktif' ORDER BY created_at DESC LIMIT 5"
    )->fetch_all(MYSQLI_ASSOC);

    require __DIR__ . '/../views/admin/dashboard.php';
}

    public function wahana(): void
    {
        $this->requireAdmin();
        $active_page = 'wahana';

        $action = $_POST['action'] ?? '';
        if ($action === 'tambah') {
            $gambar = '';
            if (!empty($_FILES['foto']['name'])) {
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $gambar = 'wahana_' . time() . '.' . $ext;
            $folder = __DIR__ . '/../../uploads/wahana/';
            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }
            move_uploaded_file($_FILES['foto']['tmp_name'], $folder . $gambar);
        }

            $stmt = $this->db->prepare("INSERT INTO wahana (nama, deskripsi, kategori, harga, jam_operasional, status, foto) VALUES (?,?,?,?,?,?,?)");
            $stmt->bind_param("sssssss", $_POST['nama'], $_POST['deskripsi'], $_POST['kategori'], $_POST['harga'], $_POST['jam_operasional'], $_POST['status'], $gambar);
            $stmt->execute();
            $stmt->close();
            header('Location: index.php?page=admin_wahana&ok=tambah');
            exit;
        }

        if ($action === 'edit') {
            $gambar = $_POST['foto_lama'] ?? '';
            if (!empty($_FILES['foto']['name'])) {
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $gambar = 'wahana_' . time() . '.' . $ext;
            $folder = __DIR__ . '/../../uploads/wahana/';
            if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
            }
            move_uploaded_file($_FILES['foto']['tmp_name'], $folder . $gambar);
        }

            $stmt = $this->db->prepare("UPDATE wahana SET nama=?, deskripsi=?, kategori=?, harga=?, jam_operasional=?, status=?, foto=? WHERE id=?");
            $stmt->bind_param("sssssssi", $_POST['nama'], $_POST['deskripsi'], $_POST['kategori'], $_POST['harga'], $_POST['jam_operasional'], $_POST['status'], $gambar, $_POST['id']);
            $stmt->execute();
            $stmt->close();
            header('Location: index.php?page=admin_wahana&ok=edit');
            exit;
        }

        if ($action === 'hapus') {
            $stmt = $this->db->prepare("DELETE FROM wahana WHERE id=?");
            $stmt->bind_param("i", $_POST['id']);
            $stmt->execute();
            $stmt->close();
            header('Location: index.php?page=admin_wahana&ok=hapus');
            exit;
        }

        $search = $_GET['search'] ?? '';
        $where = $search ? "WHERE nama LIKE '%" . $this->db->real_escape_string($search) . "%'" : '';
        $wahanas = $this->db->query("SELECT * FROM wahana $where ORDER BY nama")->fetch_all(MYSQLI_ASSOC);
        require __DIR__ . '/../views/admin/wahana.php';
    }

    public function fasilitas(): void
    {
        $this->requireAdmin();
        $active_page = 'fasilitas';

        $action = $_POST['action'] ?? '';
        if ($action === 'tambah') {
            $stmt = $this->db->prepare("INSERT INTO fasilitas (nama, ikon, deskripsi, status) VALUES (?,?,?,?)");
            $stmt->bind_param("ssss", $_POST['nama'], $_POST['ikon'], $_POST['deskripsi'], $_POST['status']);
            $stmt->execute();
            $stmt->close();
            header('Location: index.php?page=admin_fasilitas&ok=tambah');
            exit;
        }

        if ($action === 'edit') {
            $stmt = $this->db->prepare("UPDATE fasilitas SET nama=?, ikon=?, deskripsi=?, status=? WHERE id=?");
            $stmt->bind_param("ssssi", $_POST['nama'], $_POST['ikon'], $_POST['deskripsi'], $_POST['status'], $_POST['id']);
            $stmt->execute();
            $stmt->close();
            header('Location: index.php?page=admin_fasilitas&ok=edit');
            exit;
        }

        if ($action === 'hapus') {
            $stmt = $this->db->prepare("DELETE FROM fasilitas WHERE id=?");
            $stmt->bind_param("i", $_POST['id']);
            $stmt->execute();
            $stmt->close();
            header('Location: index.php?page=admin_fasilitas&ok=hapus');
            exit;
        }

        $search = $_GET['search'] ?? '';
        $where = $search ? "WHERE nama LIKE '%" . $this->db->real_escape_string($search) . "%'" : '';
        $fasilitas_list = $this->db->query("SELECT * FROM fasilitas $where ORDER BY id")->fetch_all(MYSQLI_ASSOC);

        require __DIR__ . '/../views/admin/fasilitas.php';
    }

public function reservasi(): void
{
    $this->requireAdmin();
    $active_page = 'reservasi';

    $model = new ReservasiModel($this->db);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action === 'tambah') {
            $stmt = $this->db->prepare(
                "INSERT INTO reservasi (nama_kegiatan, jenis_kegiatan, tanggal, jam_mulai, jam_selesai, jumlah_peserta, keterangan, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param(
                "sssssiss",
                $_POST['nama_kegiatan'],
                $_POST['jenis_kegiatan'],
                $_POST['tanggal'],
                $_POST['jam_mulai'],
                $_POST['jam_selesai'],
                $_POST['jumlah_peserta'],
                $_POST['keterangan'],
                $_POST['status']
            );
            $stmt->execute();
            $stmt->close();
        }

        if ($action === 'edit') {
            $stmt = $this->db->prepare(
                "UPDATE reservasi SET nama_kegiatan=?, jenis_kegiatan=?, tanggal=?, jam_mulai=?, jam_selesai=?, jumlah_peserta=?, keterangan=?, status=? WHERE id=?"
            );
            $stmt->bind_param(
                "sssssissi",
                $_POST['nama_kegiatan'],
                $_POST['jenis_kegiatan'],
                $_POST['tanggal'],
                $_POST['jam_mulai'],
                $_POST['jam_selesai'],
                $_POST['jumlah_peserta'],
                $_POST['keterangan'],
                $_POST['status'],
                $_POST['id']
            );
            $stmt->execute();
            $stmt->close();
        }

        if ($action === 'hapus') {
            $model->delete((int) $_POST['id']);
        }

        if ($action === 'update_status') {
            $model->updateStatus((int) $_POST['id'], $_POST['status']);
        }

        header('Location: index.php?page=admin_reservasi');
        exit;
    }

    $search = $_GET['search'] ?? '';
    $filter_status = $_GET['status'] ?? '';
    $reservasis = $model->getAll($search, $filter_status);
    $wahana_list = $this->db->query("SELECT id, nama FROM wahana WHERE status='aktif' ORDER BY nama")->fetch_all(MYSQLI_ASSOC);
    $user_list = $this->db->query("SELECT id, nama, email FROM users ORDER BY nama")->fetch_all(MYSQLI_ASSOC);

    require __DIR__ . '/../views/admin/reservasi.php';
}

    public function ulasan(): void
{
    $this->requireAdmin();
    $active_page = 'ulasan';

    $model = new UlasanModel($this->db);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';
        if ($action === 'hapus') {
            $model->delete((int) $_POST['id']);
        }
        if ($action === 'update_status') {
            $model->updateStatus((int) $_POST['id'], $_POST['status']);
        }
        header('Location: index.php?page=admin_ulasan');
        exit;
    }

    $ulasans = $model->getAll();
    $total = count($ulasans);
    $pub = count(array_filter($ulasans, fn($u) => $u['status'] === 'approved'));
    $pend = count(array_filter($ulasans, fn($u) => $u['status'] === 'pending'));
    $avg = count($ulasans) > 0 ? round(array_sum(array_column($ulasans, 'rating')) / count($ulasans), 1) : 0;
    $search = $_GET['search'] ?? '';
    $filter = $_GET['filter'] ?? '';

    require __DIR__ . '/../views/admin/ulasan.php';
}
    public function fotoUser(): void
    {
        $this->requireAdmin();
        $active_page = 'foto_user';

        $action = $_POST['action'] ?? '';
        if ($action === 'approve') {
            $stmt = $this->db->prepare("UPDATE foto_pengunjung SET status='approved' WHERE id=?");
            $stmt->bind_param("i", $_POST['id']);
            $stmt->execute();
            $stmt->close();
            header('Location: index.php?page=admin_foto_user');
            exit;
        }
        if ($action === 'reject') {
            $stmt = $this->db->prepare("UPDATE foto_pengunjung SET status='rejected' WHERE id=?");
            $stmt->bind_param("i", $_POST['id']);
            $stmt->execute();
            $stmt->close();
            header('Location: index.php?page=admin_foto_user');
            exit;
        }
        if ($action === 'hapus') {
            $stmt = $this->db->prepare("SELECT nama_file FROM foto_pengunjung WHERE id=?");
            $stmt->bind_param("i", $_POST['id']);
            $stmt->execute();
            $f = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if ($f) {
                $path = __DIR__ . '/../../uploads/' . $f['nama_file'];
                if (file_exists($path)) {
                    unlink($path);
                }
            }
            $stmt = $this->db->prepare("DELETE FROM foto_pengunjung WHERE id=?");
            $stmt->bind_param("i", $_POST['id']);
            $stmt->execute();
            $stmt->close();
            header('Location: index.php?page=admin_foto_user');
            exit;
        }

        $search = $_GET['search'] ?? '';
        $filter = $_GET['status'] ?? '';
        $where = "WHERE 1=1";
        if ($search) {
            $esc = $this->db->real_escape_string($search);
            $where .= " AND (u.nama LIKE '%$esc%' OR u.email LIKE '%$esc%')";
        }
        if ($filter) {
            $esc = $this->db->real_escape_string($filter);
            $where .= " AND fp.status='$esc'";
        }

        $fotos = $this->db->query("SELECT fp.*, u.nama, u.email FROM foto_pengunjung fp LEFT JOIN users u ON fp.user_id=u.id $where ORDER BY fp.created_at DESC")->fetch_all(MYSQLI_ASSOC);

        $total = $this->db->query("SELECT COUNT(*) FROM foto_pengunjung")->fetch_row()[0] ?? 0;
        $pending = $this->db->query("SELECT COUNT(*) FROM foto_pengunjung WHERE status='pending'")->fetch_row()[0] ?? 0;
        $approved = $this->db->query("SELECT COUNT(*) FROM foto_pengunjung WHERE status='approved'")->fetch_row()[0] ?? 0;
        $rejected = $this->db->query("SELECT COUNT(*) FROM foto_pengunjung WHERE status='rejected'")->fetch_row()[0] ?? 0;

        require __DIR__ . '/../views/admin/foto_user.php';
    }
}
