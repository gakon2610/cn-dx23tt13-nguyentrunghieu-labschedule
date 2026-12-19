<?php
class Room
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(): array
    {
        return $this->db
            ->query("SELECT * FROM rooms ORDER BY ma_phong ASC, id ASC")
            ->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM rooms WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function count(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM rooms")->fetchColumn();
    }

    public function existsByCode(string $maPhong, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM rooms WHERE ma_phong = ? AND id != ?");
            $stmt->execute([$maPhong, $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM rooms WHERE ma_phong = ?");
            $stmt->execute([$maPhong]);
        }
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO rooms (ma_phong, ten_phong, so_may, vi_tri, trang_thai)
             VALUES (:ma_phong, :ten_phong, :so_may, :vi_tri, :trang_thai)"
        );
        $stmt->execute([
            ':ma_phong'   => $data['ma_phong'],
            ':ten_phong'  => $data['ten_phong'],
            ':so_may'     => $data['so_may'],
            ':vi_tri'     => $data['vi_tri'],
            ':trang_thai' => $data['trang_thai'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE rooms
             SET ma_phong = :ma_phong,
                 ten_phong = :ten_phong,
                 so_may = :so_may,
                 vi_tri = :vi_tri,
                 trang_thai = :trang_thai
             WHERE id = :id"
        );
        return $stmt->execute([
            ':id'         => $id,
            ':ma_phong'   => $data['ma_phong'],
            ':ten_phong'  => $data['ten_phong'],
            ':so_may'     => $data['so_may'],
            ':vi_tri'     => $data['vi_tri'],
            ':trang_thai' => $data['trang_thai'],
        ]);
    }

    public function hasSchedules(int $id): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM schedules WHERE room_id = ?");
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM rooms WHERE id = ?");
        return $stmt->execute([$id]);
    }
}