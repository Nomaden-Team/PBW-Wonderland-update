<?php

class ReservasiModel
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

public function getAll(string $search = '', string $filterStatus = ''): array
{
    $where = "WHERE 1=1";
    $params = [];
    $types = '';

    if ($search) {
        $where .= " AND (nama_kegiatan LIKE ? OR jenis_kegiatan LIKE ?)";
        $s = "%$search%";
        $params[] = $s;
        $params[] = $s;
        $types .= 'ss';
    }

    if ($filterStatus) {
        $where .= " AND status = ?";
        $params[] = $filterStatus;
        $types .= 's';
    }

    $sql = "SELECT * FROM reservasi $where ORDER BY created_at DESC";

    if (empty($params)) {
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    $stmt = $this->db->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}

    // Simpan reservasi baru
    public function create(int $userId, int $wahanaId, string $tanggal, int $jumlah): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO reservasi (user_id, wahana_id, tanggal, jumlah_tiket, status, created_at)
             VALUES (?, ?, ?, ?, 'pending', NOW())"
        );
        $stmt->bind_param("iisd", $userId, $wahanaId, $tanggal, $jumlah);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Update status (admin approve/reject)
    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE reservasi SET status = ? WHERE id = ?"
        );
        $stmt->bind_param("si", $status, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Hapus reservasi
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM reservasi WHERE id = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}