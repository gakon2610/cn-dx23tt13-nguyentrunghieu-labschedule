<?php
class ScheduleController extends Controller
{
    private Schedule $scheduleModel;
    private Room $roomModel;
    private Shift $shiftModel;
    private User $userModel;

    public function __construct()
    {
        $this->scheduleModel = $this->model('Schedule');
        $this->roomModel     = $this->model('Room');
        $this->shiftModel    = $this->model('Shift');
        $this->userModel     = $this->model('User');
    }

    public function index(): void
    {
        $this->requireLogin();

        $viewMode = $_GET['view'] ?? 'all'; // 'all' | 'day' | 'week'
        $refDate  = !empty($_GET['date']) ? $_GET['date'] : date('Y-m-d');
        $roomId   = !empty($_GET['room_id']) ? (int) $_GET['room_id'] : null;
        $userId   = !empty($_GET['user_id']) ? (int) $_GET['user_id'] : null;

        $filters = [
            'room_id' => $roomId,
            'user_id' => $userId,
        ];

        $weekStart = null;
        $weekEnd   = null;

        if ($viewMode === 'day') {
            $filters['date'] = $refDate;
        } elseif ($viewMode === 'week') {
            $ts        = strtotime($refDate) ?: time();
            $mondayTs  = strtotime('monday this week', $ts);
            $sundayTs  = strtotime('+6 days', $mondayTs);
            $weekStart = date('Y-m-d', $mondayTs);
            $weekEnd   = date('Y-m-d', $sundayTs);
            $filters['week_start'] = $weekStart;
            $filters['week_end']   = $weekEnd;
        }

        $schedules = $this->scheduleModel->getFilteredSchedules($filters);
        $rooms     = $this->roomModel->getAll();
        $users     = $this->availableUsers();
        
        $statsFrom = ($viewMode === 'week') ? $weekStart : (($viewMode === 'day') ? $refDate : null);
        $statsTo   = ($viewMode === 'week') ? $weekEnd   : (($viewMode === 'day') ? $refDate : null);
        $memberStats = $this->scheduleModel->getStatsByUser($statsFrom, $statsTo);

        $this->view('schedule/index', [
            'title'      => 'Lịch trực phòng máy - LabSchedule',
            'activeMenu' => 'schedule',
            'schedules'  => $schedules,
            'rooms'      => $rooms,
            'users'      => $users,
            'viewMode'   => $viewMode,
            'refDate'    => $refDate,
            'roomId'     => $roomId,
            'userId'     => $userId,
            'weekStart'  => $weekStart,
            'weekEnd'    => $weekEnd,
            'message'        => $_GET['msg'] ?? '',
            'error'        => $_GET['err'] ?? '',
            'isAdmin'    => $this->isAdmin(),
            'currentUser'=> $this->currentUser(),
        ]);
    }

    public function create(): void
    {
        $this->requireAdmin();
        $rooms  = $this->availableRooms();
        $shifts = $this->shiftModel->getAll();
        $users  = $this->availableUsers();

        $errors = [];
        $form = [
            'room_id'    => $rooms[0]['id'] ?? 0,
            'shift_id'   => $shifts[0]['id'] ?? 0,
            'user_id'    => $users[0]['id'] ?? 0,
            'ngay_truc'  => date('Y-m-d'),
            'trang_thai' => 'chua_truc',
            'ghi_chu'    => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $form = $this->sanitizeInput($_POST);
            $errors = $this->validateInput($form);

            if (empty($errors)) {
                $this->scheduleModel->create($form);
                header('Location: ' . BASE_URL . '/schedule/index?msg=' . urlencode('Đã phân công lịch trực mới thành công.'));
                exit;
            }
        }

        $this->view('schedule/form', [
            'title'      => 'Phân công lịch trực - LabSchedule',
            'activeMenu' => 'schedule',
            'mode'       => 'create',
            'form'       => $form,
            'rooms'      => $rooms,
            'shifts'     => $shifts,
            'users'      => $users,
            'errors'     => $errors,
            'actionUrl'  => BASE_URL . '/schedule/create',
        ]);
    }

    public function edit(int $id = 0): void
    {
        $this->requireAdmin();
        $schedule = $this->scheduleModel->find($id);
        if (!$schedule) {
            header('Location: ' . BASE_URL . '/schedule/index?err=' . urlencode('Không tìm thấy lịch trực cần sửa.'));
            exit;
        }

        // Giữ lại người/phòng hiện tại của lịch dù họ đã bị khóa/bảo trì
        $rooms  = $this->availableRooms((int) $schedule['room_id']);
        $shifts = $this->shiftModel->getAll();
        $users  = $this->availableUsers((int) $schedule['user_id']);

        $errors = [];
        $form = [
            'room_id'    => (int) $schedule['room_id'],
            'shift_id'   => (int) $schedule['shift_id'],
            'user_id'    => (int) $schedule['user_id'],
            'ngay_truc'  => (string) $schedule['ngay_truc'],
            'trang_thai' => (string) ($schedule['trang_thai'] ?? 'chua_truc'),
            'ghi_chu'    => (string) ($schedule['ghi_chu'] ?? ''),
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $form = $this->sanitizeInput($_POST);
            $errors = $this->validateInput($form, $id, $schedule);

            if (empty($errors)) {
                $this->scheduleModel->update($id, $form);
                header('Location: ' . BASE_URL . '/schedule/index?msg=' . urlencode('Đã cập nhật lịch trực thành công.'));
                exit;
            }
        }

        $this->view('schedule/form', [
            'title'      => 'Sửa lịch trực - LabSchedule',
            'activeMenu' => 'schedule',
            'mode'       => 'edit',
            'form'       => $form,
            'rooms'      => $rooms,
            'shifts'     => $shifts,
            'users'      => $users,
            'errors'     => $errors,
            'actionUrl'  => BASE_URL . '/schedule/edit/' . $id,
        ]);
    }

    public function toggleStatus(int $id = 0): void
    {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/schedule/index');
            exit;
        }

        $schedule = $this->scheduleModel->find($id);
        if (!$schedule) {
            header('Location: ' . BASE_URL . '/schedule/index?err=' . urlencode('Lịch trực không tồn tại.'));
            exit;
        }

        $ownerId = (int) ($schedule['user_id'] ?? 0);
        if (!$this->isAdmin() && $ownerId !== (int) ($this->currentUser()['id'] ?? 0)) {
            header('Location: ' . BASE_URL . '/schedule/index?err=' . urlencode('Bạn không có quyền thay đổi trạng thái lịch trực này.'));
            exit;
        }

        $newStatus = ($schedule['trang_thai'] === 'hoan_thanh') ? 'chua_truc' : 'hoan_thanh';
        $this->scheduleModel->updateStatus($id, $newStatus);

        header('Location: ' . BASE_URL . '/schedule/index?msg=' . urlencode('Đã cập nhật trạng thái ca trực.'));
        exit;
    }

    public function delete(int $id = 0): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/schedule/index');
            exit;
        }

        $schedule = $this->scheduleModel->find($id);
        if (!$schedule) {
            header('Location: ' . BASE_URL . '/schedule/index?err=' . urlencode('Lịch trực không tồn tại.'));
            exit;
        }

        $this->scheduleModel->delete($id);
        header('Location: ' . BASE_URL . '/schedule/index?msg=' . urlencode('Đã xóa lịch trực khỏi danh sách.'));
        exit;
    }

    private function availableUsers(?int $keepId = null): array
    {
        return array_values(array_filter(
            $this->userModel->getAll(),
            fn($u) => (int) $u['trang_thai'] === 1 || (int) $u['id'] === $keepId
        ));
    }

    private function availableRooms(?int $keepId = null): array
    {
        return array_values(array_filter(
            $this->roomModel->getAll(),
            fn($r) => $r['trang_thai'] === 'hoat_dong' || (int) $r['id'] === $keepId
        ));
    }

    private function sanitizeInput(array $post): array
    {
        $status = trim($post['trang_thai'] ?? 'chua_truc');
        $allowedStatus = ['chua_truc', 'hoan_thanh', 'vang'];
        if (!in_array($status, $allowedStatus, true)) {
            $status = 'chua_truc';
        }

        return [
            'room_id'    => (int) ($post['room_id'] ?? 0),
            'shift_id'   => (int) ($post['shift_id'] ?? 0),
            'user_id'    => (int) ($post['user_id'] ?? 0),
            'ngay_truc'  => trim($post['ngay_truc'] ?? ''),
            'trang_thai' => $status,
            'ghi_chu'    => trim($post['ghi_chu'] ?? ''),
        ];
    }

    private function validateInput(array $data, ?int $excludeId = null, ?array $existing = null): array
    {
        $errors = [];

        $room = $data['room_id'] > 0 ? $this->roomModel->find($data['room_id']) : null;
        if (!$room) {
            $errors[] = 'Vui lòng chọn phòng máy hợp lệ.';
        } elseif ($room['trang_thai'] !== 'hoat_dong'
            && (int) ($existing['room_id'] ?? 0) !== $data['room_id']) {
            $errors[] = 'Phòng máy đang bảo trì hoặc ngừng hoạt động, không thể phân công.';
        }

        if ($data['shift_id'] <= 0 || !$this->shiftModel->find($data['shift_id'])) {
            $errors[] = 'Vui lòng chọn ca trực hợp lệ.';
        }

        $user = $data['user_id'] > 0 ? $this->userModel->find($data['user_id']) : null;
        if (!$user) {
            $errors[] = 'Vui lòng chọn nhân sự trực hợp lệ.';
        } elseif ((int) $user['trang_thai'] !== 1
            && (int) ($existing['user_id'] ?? 0) !== $data['user_id']) {
            $errors[] = 'Nhân sự này đang bị khóa, không thể phân công.';
        }

        $d = DateTime::createFromFormat('Y-m-d', $data['ngay_truc']);
        if ($data['ngay_truc'] === '') {
            $errors[] = 'Vui lòng chọn ngày trực.';
        } elseif (!$d || $d->format('Y-m-d') !== $data['ngay_truc']) {
            $errors[] = 'Ngày trực không hợp lệ.';
        }

        if (mb_strlen($data['ghi_chu']) > 255) {
            $errors[] = 'Ghi chú tối đa 255 ký tự.';
        }

        if (empty($errors) && $this->scheduleModel->isDuplicate(
            $data['room_id'],
            $data['shift_id'],
            $data['ngay_truc'],
            $excludeId
        )) {
            $errors[] = 'Phòng máy này đã được phân công lịch trực cho ca và ngày đã chọn.';
        }

        if (empty($errors) && $this->scheduleModel->isUserDuplicate(
            $data['user_id'],
            $data['shift_id'],
            $data['ngay_truc'],
            $excludeId
        )) {
            $errors[] = 'Nhân sự này đã được phân công một ca trực khác cùng ngày và ca đã chọn.';
        }

        return $errors;
    }
}