<?php
class Schedule
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT s.id, s.room_id, s.shift_id, s.user_id,
                       s.ngay_truc, s.trang_thai, s.ghi_chu,
                       r.ma_phong, r.ten_phong,
                       sh.ten_ca, sh.gio_bat_dau, sh.gio_ket_thuc,
                       u.ho_ten AS nguoi_truc
                FROM schedules s
                JOIN rooms r  ON r.id  = s.room_id
                JOIN shifts sh ON sh.id = s.shift_id
                JOIN users u  ON u.id  = s.user_id
                ORDER BY s.ngay_truc ASC, sh.gio_bat_dau ASC, s.id ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM schedules WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function count(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM schedules")->fetchColumn();
    }
}