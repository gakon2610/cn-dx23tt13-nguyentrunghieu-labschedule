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

    public function getFilteredSchedules(array $filters = []): array
    {
    $sql = "SELECT s.*,
                   r.ma_phong, r.ten_phong,
                   sh.ten_ca, sh.gio_bat_dau, sh.gio_ket_thuc,
                   u.ma_nguoi_dung, u.ho_ten, u.vai_tro
            FROM schedules s
            INNER JOIN rooms r ON s.room_id = r.id
            INNER JOIN shifts sh ON s.shift_id = sh.id
            INNER JOIN users u ON s.user_id = u.id
            WHERE 1=1";
    $params = [];

    if (!empty($filters['room_id'])) {
        $sql .= " AND s.room_id = :room_id";
        $params[':room_id'] = (int) $filters['room_id'];
    }

    if (!empty($filters['user_id'])) {
        $sql .= " AND s.user_id = :user_id";
        $params[':user_id'] = (int) $filters['user_id'];
    }

    // Chế độ xem theo ngày (ưu tiên nếu có chọn ngày cụ thể)
    if (!empty($filters['date'])) {
        $sql .= " AND s.ngay_truc = :ngay_truc";
        $params[':ngay_truc'] = $filters['date'];
    } elseif (!empty($filters['week_start']) && !empty($filters['week_end'])) {
        // Chế độ xem theo tuần (Thứ 2 -> Chủ nhật)
        $sql .= " AND s.ngay_truc BETWEEN :week_start AND :week_end";
        $params[':week_start'] = $filters['week_start'];
        $params[':week_end']   = $filters['week_end'];
    }

    $sql .= " ORDER BY s.ngay_truc ASC, sh.gio_bat_dau ASC, r.ma_phong ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStatsByUser(?string $fromDate = null, ?string $toDate = null): array
    {
    $sql = "SELECT u.id,
                   u.ma_nguoi_dung,
                   u.ho_ten,
                   u.vai_tro,
                   COUNT(s.id) AS tong_ca,
                   SUM(CASE WHEN s.trang_thai = 'hoan_thanh' THEN 1 ELSE 0 END) AS so_ca_hoan_thanh,
                   SUM(CASE WHEN s.trang_thai = 'chua_truc' THEN 1 ELSE 0 END) AS so_ca_chua_truc,
                   SUM(CASE WHEN s.trang_thai = 'vang' THEN 1 ELSE 0 END) AS so_ca_vang
            FROM users u
            LEFT JOIN schedules s ON s.user_id = u.id";
    $params = [];

    if (!empty($fromDate) && !empty($toDate)) {
        $sql .= " AND s.ngay_truc BETWEEN :from_date AND :to_date";
        $params[':from_date'] = $fromDate;
        $params[':to_date']   = $toDate;
        }

    $sql .= " WHERE u.trang_thai = 1
              GROUP BY u.id, u.ma_nguoi_dung, u.ho_ten, u.vai_tro
              ORDER BY tong_ca DESC, u.ho_ten ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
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