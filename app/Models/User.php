<?php

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query(
            "SELECT id, ma_nguoi_dung, ho_ten, email, vai_tro, trang_thai, ngay_tao
             FROM users
             ORDER BY vai_tro ASC, ma_nguoi_dung ASC, id ASC"
        );
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT id, ma_nguoi_dung, ho_ten, email, vai_tro, trang_thai, ngay_tao
             FROM users
             WHERE id = ?"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function count(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }

    public function existsByCode(string $maNguoiDung, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE ma_nguoi_dung = ? AND id != ?");
            $stmt->execute([$maNguoiDung, $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE ma_nguoi_dung = ?");
            $stmt->execute([$maNguoiDung]);
        }
        return (int) $stmt->fetchColumn() > 0;
    }

    public function existsByEmail(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
            $stmt->execute([$email]);
        }
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO users (ma_nguoi_dung, ho_ten, email, mat_khau, vai_tro, trang_thai)
             VALUES (:ma_nguoi_dung, :ho_ten, :email, :mat_khau, :vai_tro, :trang_thai)"
        );
        $stmt->execute([
            ':ma_nguoi_dung' => $data['ma_nguoi_dung'],
            ':ho_ten'        => $data['ho_ten'],
            ':email'         => $data['email'],
            ':mat_khau'      => password_hash($data['mat_khau'], PASSWORD_DEFAULT),
            ':vai_tro'       => $data['vai_tro'],
            ':trang_thai'    => $data['trang_thai'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        if (!empty($data['mat_khau'])) {
            $stmt = $this->db->prepare(
                "UPDATE users
                 SET ma_nguoi_dung = :ma_nguoi_dung,
                     ho_ten = :ho_ten,
                     email = :email,
                     mat_khau = :mat_khau,
                     vai_tro = :vai_tro,
                     trang_thai = :trang_thai
                 WHERE id = :id"
            );
            return $stmt->execute([
                ':id'            => $id,
                ':ma_nguoi_dung' => $data['ma_nguoi_dung'],
                ':ho_ten'        => $data['ho_ten'],
                ':email'         => $data['email'],
                ':mat_khau'      => password_hash($data['mat_khau'], PASSWORD_DEFAULT),
                ':vai_tro'       => $data['vai_tro'],
                ':trang_thai'    => $data['trang_thai'],
            ]);
        }

        $stmt = $this->db->prepare(
            "UPDATE users
             SET ma_nguoi_dung = :ma_nguoi_dung,
                 ho_ten = :ho_ten,
                 email = :email,
                 vai_tro = :vai_tro,
                 trang_thai = :trang_thai
             WHERE id = :id"
        );
        return $stmt->execute([
            ':id'            => $id,
            ':ma_nguoi_dung' => $data['ma_nguoi_dung'],
            ':ho_ten'        => $data['ho_ten'],
            ':email'         => $data['email'],
            ':vai_tro'       => $data['vai_tro'],
            ':trang_thai'    => $data['trang_thai'],
        ]);
    }

    public function hasSchedules(int $id): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM schedules WHERE user_id = ?");
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }
}