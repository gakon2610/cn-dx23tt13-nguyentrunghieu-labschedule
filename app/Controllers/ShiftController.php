<?php
class ShiftController extends Controller
{
    private Shift $shiftModel;

    public function __construct()
    {
        $this->shiftModel = $this->model('Shift');
    }

    public function index(): void
    {
        $this->requireLogin();
        $shifts = $this->shiftModel->getAll();

        $this->view('shift/index', [
            'title'      => 'Quản lý ca trực - LabSchedule',
            'activeMenu' => 'shift',
            'shifts'     => $shifts,
            'message'    => $_GET['msg'] ?? '',
            'error'      => $_GET['err'] ?? '',
        ]);
    }

    public function create(): void
    {
        $this->requireAdmin();
        $errors = [];
        $form = [
            'ten_ca'        => '',
            'gio_bat_dau' => '07:00',
            'gio_ket_thuc' => '11:00',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $form = $this->sanitizeInput($_POST);
            $errors = $this->validateInput($form);

            if (empty($errors)) {
                $this->shiftModel->create($form);
                header('Location: ' . BASE_URL . '/shift/index?msg=' . urlencode('Đã thêm ca trực mới thành công.'));
                exit;
            }
        }

        $this->view('shift/form', [
            'title'      => 'Thêm ca trực - LabSchedule',
            'activeMenu' => 'shift',
            'mode'       => 'create',
            'form'       => $form,
            'errors'     => $errors,
            'actionUrl'  => BASE_URL . '/shift/create',
        ]);
    }

    public function edit(int $id = 0): void
    {
        $this->requireAdmin();
        $shift = $this->shiftModel->find($id);
        if (!$shift) {
            header('Location: ' . BASE_URL . '/shift/index?err=' . urlencode('Không tìm thấy ca trực cần sửa.'));
            exit;
        }

        $errors = [];
        $form = [
            'ten_ca'        => $shift['ten_ca'],
            'gio_bat_dau' => substr((string) $shift['gio_bat_dau'], 0, 5),
            'gio_ket_thuc' => substr((string) $shift['gio_ket_thuc'], 0, 5),
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $form = $this->sanitizeInput($_POST);
            $errors = $this->validateInput($form, $id);

            if (empty($errors)) {
                $this->shiftModel->update($id, $form);
                header('Location: ' . BASE_URL . '/shift/index?msg=' . urlencode('Đã cập nhật ca trực thành công.'));
                exit;
            }
        }

        $this->view('shift/form', [
            'title'      => 'Sửa ca trực - LabSchedule',
            'activeMenu' => 'shift',
            'mode'       => 'edit',
            'form'       => $form,
            'errors'     => $errors,
            'actionUrl'  => BASE_URL . '/shift/edit/' . $id,
        ]);
    }

    public function delete(int $id = 0): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/shift/index');
            exit;
        }

        $shift = $this->shiftModel->find($id);
        if (!$shift) {
            header('Location: ' . BASE_URL . '/shift/index?err=' . urlencode('Ca trực không tồn tại.'));
            exit;
        }

        if ($this->shiftModel->hasSchedules($id)) {
            header('Location: ' . BASE_URL . '/shift/index?err=' . urlencode('Không thể xóa ca trực đang có lịch phân công.'));
            exit;
        }

        $this->shiftModel->delete($id);
        header('Location: ' . BASE_URL . '/shift/index?msg=' . urlencode('Đã xóa ca trực khỏi danh sách.'));
        exit;
    }

    private function sanitizeInput(array $post): array
    {
        $start = trim($post['gio_bat_dau'] ?? '');
        $end   = trim($post['gio_ket_thuc'] ?? '');

        if (strlen($start) === 5) {
            $start .= ':00';
        }
        if (strlen($end) === 5) {
            $end .= ':00';
        }

        return [
            'ten_ca'        => trim($post['ten_ca'] ?? ''),
            'gio_bat_dau' => $start,
            'gio_ket_thuc' => $end,
        ];
    }

       private function validateInput(array $data, ?int $excludeId = null): array
    {
        $errors = [];

        if ($data['ten_ca'] === '') {
            $errors[] = 'Vui lòng nhập tên ca trực.';
        } elseif (mb_strlen($data['ten_ca']) > 50) {
            $errors[] = 'Tên ca trực tối đa 50 ký tự.';
        } elseif ($this->shiftModel->existsByName($data['ten_ca'], $excludeId)) {
            $errors[] = 'Tên ca trực "' . $data['ten_ca'] . '" đã tồn tại.';
        }

        $timeOk = preg_match('/^([01]\d|2[0-3]):[0-5]\d:[0-5]\d$/', $data['gio_bat_dau'])
               && preg_match('/^([01]\d|2[0-3]):[0-5]\d:[0-5]\d$/', $data['gio_ket_thuc']);

        if (!$timeOk) {
            $errors[] = 'Vui lòng nhập đầy đủ giờ bắt đầu và giờ kết thúc hợp lệ.';
        } elseif (strtotime($data['gio_ket_thuc']) <= strtotime($data['gio_bat_dau'])) {
            $errors[] = 'Giờ kết thúc phải lớn hơn giờ bắt đầu.';
        } elseif ($this->shiftModel->hasTimeOverlap($data['gio_bat_dau'], $data['gio_ket_thuc'], $excludeId)) {
            $errors[] = 'Khung giờ ca trực bị trùng/giao nhau với một ca trực đã có.';
        }

        return $errors;
    }
}