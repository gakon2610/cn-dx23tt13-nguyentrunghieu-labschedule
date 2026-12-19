<?php
class HomeController extends Controller
{
    public function index(): void
    {
        $this->requireLogin();
        $dbStatus = 'Kết nối thành công (PDO MySQL)';
        $stats = [
            'users'     => 0,
            'rooms'     => 0,
            'shifts'    => 0,
            'schedules' => 0,
        ];
        $schedules = [];

        try {
            $userModel     = $this->model('User');
            $roomModel     = $this->model('Room');
            $shiftModel    = $this->model('Shift');
            $scheduleModel = $this->model('Schedule');

            $stats['users']     = $userModel->count();
            $stats['rooms']     = $roomModel->count();
            $stats['shifts']    = $shiftModel->count();
            $stats['schedules'] = $scheduleModel->count();

            $schedules = array_slice($scheduleModel->getAll(), 0, 9);
        } catch (Throwable $e) {
            error_log('[HomeController] ' . $e->getMessage());
            $dbStatus = 'Không thể tải dữ liệu thống kê. Vui lòng thử lại sau.';
        }

        $this->view('home/index', [
            'title'      => 'Trang chủ - Quản Lý Lịch Trực Phòng Máy',
            'activeMenu' => 'home',
            'dbStatus'   => $dbStatus,
            'stats'      => $stats,
            'schedules'  => $schedules,
        ]);
    }
}