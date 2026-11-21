<?php
class HomeController extends Controller
{
    public function index(): void
    {
        $dbStatus = 'Đang kết nối...';
        $stats = [
            'users'     => 0,
            'rooms'     => 0,
            'shifts'    => 0,
            'schedules' => 0,
        ];
        $schedules = [];

        try {
            $pdo = Database::getConnection();
            $dbStatus = 'Kết nối thành công (PDO MySQL)';

            $stats['users']     = (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
            $stats['rooms']     = (int) $pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn();
            $stats['shifts']    = (int) $pdo->query("SELECT COUNT(*) FROM shifts")->fetchColumn();
            $stats['schedules'] = (int) $pdo->query("SELECT COUNT(*) FROM schedules")->fetchColumn();

            $sql = "SELECT s.id, s.ngay_truc, s.trang_thai, s.ghi_chu,
                           r.ma_phong, r.ten_phong,
                           sh.ten_ca, sh.gio_bat_dau, sh.gio_ket_thuc,
                           u.ho_ten AS nguoi_truc
                    FROM schedules s
                    JOIN rooms r ON s.room_id = r.id
                    JOIN shifts sh ON s.shift_id = sh.id
                    JOIN users u ON s.user_id = u.id
                    ORDER BY s.ngay_truc ASC, s.id ASC
                    LIMIT 10";
            $schedules = $pdo->query($sql)->fetchAll();
        } catch (Throwable $e) {
            $dbStatus = 'Lỗi kết nối: ' . $e->getMessage();
        }

        $this->view('home/index', [
            'title'     => 'Hệ Thống Quản Lý Lịch Trực Phòng Máy',
            'dbStatus'  => $dbStatus,
            'stats'     => $stats,
            'schedules' => $schedules,
        ]);
    }
}