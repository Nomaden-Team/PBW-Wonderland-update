<?php

require_once __DIR__ . '/../models/WahanaModel.php';
require_once __DIR__ . '/../models/GaleriModel.php';
require_once __DIR__ . '/../models/UlasanModel.php';

class WahanaController
{
    private WahanaModel $wahanaModel;
    private GaleriModel $galeriModel;
    private UlasanModel $ulasanModel;
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
        $this->wahanaModel = new WahanaModel($db);
        $this->galeriModel = new GaleriModel($db);
        $this->ulasanModel = new UlasanModel($db);
    }

    public function home(): void
    {
        $wahana_list  = $this->wahanaModel->getAll();
        $galeri_list  = $this->galeriModel->getAll();

        // Tiket dari database
        $tiket_list = [];
        $res = $this->db->query("SELECT * FROM tiket WHERE status='aktif' ORDER BY kategori, segmen");
        if ($res) $tiket_list = $res->fetch_all(MYSQLI_ASSOC);

        // Fasilitas dari database
        $fasilitas_list = [];
        $res2 = $this->db->query("SELECT * FROM fasilitas WHERE status='tersedia' ORDER BY nama");
        if ($res2) $fasilitas_list = $res2->fetch_all(MYSQLI_ASSOC);

        // Ulasan approved untuk home
        $ulasan_home = $this->ulasanModel->getApproved(6);
        $avg_rating  = $this->ulasanModel->getAvgRating();
        $total_ulasan = $this->ulasanModel->countApproved();

        require __DIR__ . '/../views/public/home.php';
    }

    public function detail(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $wahana = $this->wahanaModel->getById($id);

        if (!$wahana) {
            header("Location: index.php");
            exit;
        }

        $wahana_lainnya = $this->wahanaModel->getOthers($id, 3);

        // Handle submit ulasan dari detail page
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_ulasan'])) {
            $nama   = trim($_POST['nama_pengunjung'] ?? '');
            $teks   = trim($_POST['ulasan'] ?? '');
            $rating = (int)($_POST['rating'] ?? 5);
            $wahana_name = $wahana['nama'];
            if ($nama && $teks && $rating >= 1 && $rating <= 5) {
                $this->ulasanModel->createWithWahana($nama, $teks, $rating, $wahana_name);
                header("Location: index.php?page=detail_wahana&id={$id}&ulasan=ok");
                exit;
            }
        }

        // Ulasan untuk wahana ini
        $ulasan_wahana   = $this->ulasanModel->getByWahana($wahana['nama'], 10);
        $avg_rating_wahana = $this->ulasanModel->getAvgRatingByWahana($wahana['nama']);
        $total_ulasan_wahana = count($ulasan_wahana);

        require __DIR__ . '/../views/public/detail_wahana.php';
    }
}
