<?php
class Shift
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(): array
    {
        return $this->db
            ->query("SELECT * FROM shifts ORDER BY gio_bat_dau ASC, id ASC")
            ->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM shifts WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function count(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM shifts")->fetchColumn();
    }

    public function existsByName(string $tenCa, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM shifts WHERE ten_ca = ? AND id != ?");
            $stmt->execute([$tenCa, $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM shifts WHERE ten_ca = ?");
            $stmt->execute([$tenCa]);
        }
        return (int) $stmt->fetchColumn() > 0;
    }
    public function hasTimeOverlap(string $startTime, string $endTime, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare(
                "SELECT COUNT(*) FROM shifts
                 WHERE gio_bat_dau < :end_time
                   AND gio_ket_thuc > :start_time
                   AND id != :id"
            );
            $stmt->execute([
                ':start_time' => $startTime,
                ':end_time'   => $endTime,
                ':id'         => $excludeId,
            ]);
        } else {
            $stmt = $this->db->prepare(
                "SELECT COUNT(*) FROM shifts
                 WHERE gio_bat_dau < :end_time
                   AND gio_ket_thuc > :start_time"
            );
            $stmt->execute([
                ':start_time' => $startTime,
                ':end_time'   => $endTime,
            ]);
        }

        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO shifts (ten_ca, gio_bat_dau, gio_ket_thuc)
             VALUES (:ten_ca, :gio_bat_dau, :gio_ket_thuc)"
        );
        $stmt->execute([
            ':ten_ca'        => $data['ten_ca'],
            ':gio_bat_dau' => $data['gio_bat_dau'],
            ':gio_ket_thuc' => $data['gio_ket_thuc'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE shifts
             SET ten_ca = :ten_ca,
                 gio_bat_dau = :gio_bat_dau,
                 gio_ket_thuc = :gio_ket_thuc
             WHERE id = :id"
        );
        return $stmt->execute([
            ':id'            => $id,
            ':ten_ca'        => $data['ten_ca'],
            ':gio_bat_dau' => $data['gio_bat_dau'],
            ':gio_ket_thuc' => $data['gio_ket_thuc'],
        ]);
    }

    public function hasSchedules(int $id): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM schedules WHERE shift_id = ?");
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM shifts WHERE id = ?");
        return $stmt->execute([$id]);
    }
}