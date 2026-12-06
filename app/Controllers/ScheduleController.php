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
        $schedules = $this->scheduleModel->getAll();

        $this->view('schedule/index', [
            'title'      => 'Quản lý lịch trực - LabSchedule',
            'activeMenu' => 'schedule',
            'schedules'  => $schedules,
            'message'    => $_GET['msg'] ?? '',
            'error'      => $_GET['err'] ?? '',
        ]);
    }

    public function create(): void
    {
        $this->requireAdmin();
        $rooms  = $this->roomModel->getAll();
        $shifts = $this->shiftModel->getAll();
        $users  = $this->userModel->getAll();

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

        $rooms  = $this->roomModel->getAll();
        $shifts = $this->shiftModel->getAll();
        $users  = $this->userModel->getAll();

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
            $errors = $this->validateInput($form, $id);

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
        $ownerId = (int) $schedule['user_id'] ?? 0;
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

    private function sanitizeInput(array $post): array
    {
        $status = trim($post['trang_thai'] ?? 'chua_truc');
        $allowedStatus = ['chua_truc', 'hoan_thanh'];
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

    private function validateInput(array $data, ?int $excludeId = null): array
    {
        $errors = [];

        if ($data['room_id'] <= 0 || !$this->roomModel->find($data['room_id'])) {
            $errors[] = 'Vui lòng chọn phòng máy hợp lệ.';
        }

        if ($data['shift_id'] <= 0 || !$this->shiftModel->find($data['shift_id'])) {
            $errors[] = 'Vui lòng chọn ca trực hợp lệ.';
        }

        if ($data['user_id'] <= 0 || !$this->userModel->find($data['user_id'])) {
            $errors[] = 'Vui lòng chọn nhân sự trực hợp lệ.';
        }

        if ($data['ngay_truc'] === '') {
            $errors[] = 'Vui lòng chọn ngày trực.';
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