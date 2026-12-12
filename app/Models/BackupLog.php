<?php

class BackupLog
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT b.*, u.ho_ten AS ten_nguoi_thuc_hien, u.ma_nguoi_dung
                FROM backup_logs b
                LEFT JOIN users u ON b.nguoi_thuc_hien = u.id
                ORDER BY b.ngay_tao DESC, b.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM backup_logs WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(string $tenFile, string $loaiBanSao, string $kichThuoc, ?int $nguoiThucHien): int
    {
        $allowedTypes = ['db_sql', 'code_zip', 'full'];
        if (!in_array($loaiBanSao, $allowedTypes, true)) {
            $loaiBanSao = 'db_sql';
        }

        $stmt = $this->db->prepare(
            "INSERT INTO backup_logs (ten_file, loai_ban_sao, kich_thuoc, nguoi_thuc_hien)
             VALUES (:ten_file, :loai_ban_sao, :kich_thuoc, :nguoi_thuc_hien)"
        );
        $stmt->execute([
            ':ten_file'        => $tenFile,
            ':loai_ban_sao'  => $loaiBanSao,
            ':kich_thuoc'      => $kichThuoc,
            ':nguoi_thuc_hien' => $nguoiThucHien,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function deleteById(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM backup_logs WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}