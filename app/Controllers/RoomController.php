<?php
class RoomController extends Controller
{
    private Room $roomModel;

    public function __construct()
    {
        $this->roomModel = $this->model('Room');
    }

    public function index(): void
    {
        $this->requireLogin();
        $rooms = $this->roomModel->getAll();

        $this->view('room/index', [
            'title'      => 'Quản lý phòng máy - LabSchedule',
            'activeMenu' => 'room',
            'rooms'      => $rooms,
            'message'    => $_GET['msg'] ?? '',
            'error'      => $_GET['err'] ?? '',
        ]);
    }

    public function create(): void
    {
        $this->requireAdmin();
        $errors = [];
        $form = [
            'ma_phong'   => '',
            'ten_phong'  => '',
            'so_may'     => 30,
            'vi_tri'     => '',
            'trang_thai' => 'hoat_dong',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $form = $this->sanitizeInput($_POST);
            $errors = $this->validateInput($form);

            if (empty($errors)) {
                $this->roomModel->create($form);
                header('Location: ' . BASE_URL . '/room/index?msg=' . urlencode('Đã thêm phòng máy mới thành công.'));
                exit;
            }
        }

        $this->view('room/form', [
            'title'      => 'Thêm phòng máy - LabSchedule',
            'activeMenu' => 'room',
            'mode'       => 'create',
            'form'       => $form,
            'errors'     => $errors,
            'actionUrl'  => BASE_URL . '/room/create',
        ]);
    }

    public function edit(int $id = 0): void
    {
        $this->requireAdmin();
        $room = $this->roomModel->find($id);
        if (!$room) {
            header('Location: ' . BASE_URL . '/room/index?err=' . urlencode('Không tìm thấy phòng máy cần sửa.'));
            exit;
        }

        $errors = [];
        $form = [
            'ma_phong'   => $room['ma_phong'],
            'ten_phong'  => $room['ten_phong'],
            'so_may'     => (int) $room['so_may'],
            'vi_tri'     => $room['vi_tri'] ?? '',
            'trang_thai' => $room['trang_thai'] ?? 'hoat_dong',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $form = $this->sanitizeInput($_POST);
            $errors = $this->validateInput($form, $id);

            if (empty($errors)) {
                $this->roomModel->update($id, $form);
                header('Location: ' . BASE_URL . '/room/index?msg=' . urlencode('Đã cập nhật thông tin phòng máy.'));
                exit;
            }
        }

        $this->view('room/form', [
            'title'      => 'Sửa phòng máy - LabSchedule',
            'activeMenu' => 'room',
            'mode'       => 'edit',
            'form'       => $form,
            'errors'     => $errors,
            'actionUrl'  => BASE_URL . '/room/edit/' . $id,
        ]);
    }

    public function delete(int $id = 0): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/room/index');
            exit;
        }

        $room = $this->roomModel->find($id);
        if (!$room) {
            header('Location: ' . BASE_URL . '/room/index?err=' . urlencode('Phòng máy không tồn tại.'));
            exit;
        }

        if ($this->roomModel->hasSchedules($id)) {
            header('Location: ' . BASE_URL . '/room/index?err=' . urlencode('Không thể xóa phòng đang có lịch trực.'));
            exit;
        }

        $this->roomModel->delete($id);
        header('Location: ' . BASE_URL . '/room/index?msg=' . urlencode('Đã xóa phòng máy khỏi danh sách.'));
        exit;
    }

    private function sanitizeInput(array $post): array
    {
        $status = trim($post['trang_thai'] ?? 'hoat_dong');
        $allowedStatus = ['hoat_dong', 'bao_tri', 'ngung_hoat_dong'];
        if (!in_array($status, $allowedStatus, true)) {
            $status = 'hoat_dong';
        }

        return [
            'ma_phong'   => strtoupper(trim($post['ma_phong'] ?? '')),
            'ten_phong'  => trim($post['ten_phong'] ?? ''),
            'so_may'     => (int) ($post['so_may'] ?? 0),
            'vi_tri'     => trim($post['vi_tri'] ?? ''),
            'trang_thai' => $status,
        ];
    }

    private function validateInput(array $data, ?int $excludeId = null): array
    {
        $errors = [];

        if ($data['ma_phong'] === '') {
            $errors[] = 'Vui lòng nhập mã phòng máy.';
        } elseif (mb_strlen($data['ma_phong']) > 20) {
            $errors[] = 'Mã phòng tối đa 20 ký tự.';
        } elseif ($this->roomModel->existsByCode($data['ma_phong'], $excludeId)) {
            $errors[] = 'Mã phòng máy "' . $data['ma_phong'] . '" đã tồn tại.';
        }

        if ($data['ten_phong'] === '') {
            $errors[] = 'Vui lòng nhập tên phòng máy.';
        } elseif (mb_strlen($data['ten_phong']) > 100) {
            $errors[] = 'Tên phòng tối đa 100 ký tự.';
        }

        if ($data['so_may'] <= 0) {
            $errors[] = 'Số lượng máy tính phải lớn hơn 0.';
        } elseif ($data['so_may'] > 1000) {
            $errors[] = 'Số lượng máy không hợp lý (tối đa 1000).';
        }

        if ($data['vi_tri'] === '') {
            $errors[] = 'Vui lòng nhập vị trí phòng máy.';
        } elseif (mb_strlen($data['vi_tri']) > 100) {
            $errors[] = 'Vị trí tối đa 100 ký tự.';
        }

        return $errors;
    }
    
}