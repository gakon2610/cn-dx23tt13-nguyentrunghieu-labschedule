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
    $sql = "SELECT
                sc.*,
                r.ma_phong,
                r.ten_phong,
                s.ten_ca,
                s.gio_bat_dau,
                s.gio_ket_thuc,
                u.ho_ten
            FROM schedules sc
            INNER JOIN rooms r ON sc.room_id = r.id
            INNER JOIN shifts s ON sc.shift_id = s.id
            INNER JOIN users u ON sc.user_id = u.id
            ORDER BY sc.ngay_truc DESC, s.gio_bat_dau ASC, r.ma_phong ASC, sc.id ASC";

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

    public function isDuplicate(int $roomId, int $shiftId, string $ngayTruc, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare(
                "SELECT COUNT(*) FROM schedules
                 WHERE room_id = ? AND shift_id = ? AND ngay_truc = ? AND id != ?"
            );
            $stmt->execute([$roomId, $shiftId, $ngayTruc, $excludeId]);
        } else {
            $stmt = $this->db->prepare(
                "SELECT COUNT(*) FROM schedules
                 WHERE room_id = ? AND shift_id = ? AND ngay_truc = ?"
            );
            $stmt->execute([$roomId, $shiftId, $ngayTruc]);
        }
        return (int) $stmt->fetchColumn() > 0;
    }
    public function isUserDuplicate(int $userId, int $shiftId, string $ngayTruc, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare(
                "SELECT COUNT(*) FROM schedules
                 WHERE user_id = ? AND shift_id = ? AND ngay_truc = ? AND id != ?"
            );
            $stmt->execute([$userId, $shiftId, $ngayTruc, $excludeId]);
        } else {
            $stmt = $this->db->prepare(
                "SELECT COUNT(*) FROM schedules
                 WHERE user_id = ? AND shift_id = ? AND ngay_truc = ?"
            );
            $stmt->execute([$userId, $shiftId, $ngayTruc]);
        }

        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO schedules (room_id, shift_id, user_id, ngay_truc, trang_thai, ghi_chu)
             VALUES (:room_id, :shift_id, :user_id, :ngay_truc, :trang_thai, :ghi_chu)"
        );
        $stmt->execute([
            ':room_id'    => $data['room_id'],
            ':shift_id'   => $data['shift_id'],
            ':user_id'    => $data['user_id'],
            ':ngay_truc'  => $data['ngay_truc'],
            ':trang_thai' => $data['trang_thai'],
            ':ghi_chu'    => $data['ghi_chu'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE schedules
             SET room_id = :room_id,
                 shift_id = :shift_id,
                 user_id = :user_id,
                 ngay_truc = :ngay_truc,
                 trang_thai = :trang_thai,
                 ghi_chu = :ghi_chu
             WHERE id = :id"
        );
        return $stmt->execute([
            ':id'         => $id,
            ':room_id'    => $data['room_id'],
            ':shift_id'   => $data['shift_id'],
            ':user_id'    => $data['user_id'],
            ':ngay_truc'  => $data['ngay_truc'],
            ':trang_thai' => $data['trang_thai'],
            ':ghi_chu'    => $data['ghi_chu'],
        ]);
    }

    public function updateStatus(int $id, string $trangThai): bool
    {
        $stmt = $this->db->prepare("UPDATE schedules SET trang_thai = ? WHERE id = ?");
        return $stmt->execute([$trangThai, $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM schedules WHERE id = ?");
        return $stmt->execute([$id]);
    }
}