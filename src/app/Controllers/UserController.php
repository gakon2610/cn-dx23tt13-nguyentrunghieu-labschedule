<?php

class UserController extends Controller
{
    public function __construct()
    {
        $this->requireAdmin();
    }   
    
    public function index(): void
    {
        $userModel = $this->model('User');
        $users = $userModel->getAll();

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view('user/index', [
            'title'      => 'Quản lý nhân sự - LabSchedule',
            'activeMenu' => 'user',
            'users'      => $users,
            'flash'      => $flash,
        ]);
    }

    public function create(): void
    {
        $this->view('user/create', [
            'title'      => 'Thêm nhân sự - LabSchedule',
            'activeMenu' => 'user',
            'errors'     => [],
            'old'        => [
                'ma_nguoi_dung' => '',
                'ho_ten'        => '',
                'email'         => '',
                'vai_tro'       => 'staff',
                'trang_thai'    => 1,
            ],
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/user/index');
            exit;
        }

        $userModel = $this->model('User');
        $data = [
            'ma_nguoi_dung' => strtoupper(trim((string) ($_POST['ma_nguoi_dung'] ?? ''))),
            'ho_ten'        => trim((string) ($_POST['ho_ten'] ?? '')),
            'email'         => trim((string) ($_POST['email'] ?? '')),
            'mat_khau'      => (string) ($_POST['mat_khau'] ?? ''),
            'vai_tro'       => trim((string) ($_POST['vai_tro'] ?? 'staff')),
            'trang_thai'    => isset($_POST['trang_thai']) ? (int) $_POST['trang_thai'] : 1,
        ];

        $errors = $this->validate($data, $userModel, null, true);

        if (!empty($errors)) {
            unset($data['mat_khau']);
            $this->view('user/create', [
                'title'      => 'Thêm nhân sự - LabSchedule',
                'activeMenu' => 'user',
                'errors'     => $errors,
                'old'        => $data,
            ]);
            return;
        }

        $userModel->create($data);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Đã thêm nhân sự mới thành công.'];
        header('Location: ' . BASE_URL . '/user/index');
        exit;
    }

    public function edit(string $id = ''): void
    {
        $userId = (int) $id;
        $userModel = $this->model('User');
        $user = $userId > 0 ? $userModel->find($userId) : null;

        if (!$user) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Không tìm thấy nhân sự cần sửa.'];
            header('Location: ' . BASE_URL . '/user/index');
            exit;
        }

        $this->view('user/edit', [
            'title'      => 'Sửa nhân sự - LabSchedule',
            'activeMenu' => 'user',
            'errors'     => [],
            'user'       => $user,
        ]);
    }

    public function update(string $id = ''): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/user/index');
            exit;
        }

        $userId = (int) ($id ?: ($_POST['id'] ?? 0));
        $userModel = $this->model('User');
        $user = $userId > 0 ? $userModel->find($userId) : null;

        if (!$user) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Không tìm thấy nhân sự cần cập nhật.'];
            header('Location: ' . BASE_URL . '/user/index');
            exit;
        }

        $data = [
            'ma_nguoi_dung' => strtoupper(trim((string) ($_POST['ma_nguoi_dung'] ?? ''))),
            'ho_ten'        => trim((string) ($_POST['ho_ten'] ?? '')),
            'email'         => trim((string) ($_POST['email'] ?? '')),
            'mat_khau'      => (string) ($_POST['mat_khau'] ?? ''),
            'vai_tro'       => trim((string) ($_POST['vai_tro'] ?? 'staff')),
            'trang_thai'    => isset($_POST['trang_thai']) ? (int) $_POST['trang_thai'] : 1,
        ];

        $errors = $this->validate($data, $userModel, $userId, false);

        $selfId = (int) ($_SESSION['user']['id'] ?? 0);
        if ($userId === $selfId
            && ($data['vai_tro'] !== (string) $user['vai_tro']
                || $data['trang_thai'] !== (int) $user['trang_thai'])) {
            $errors[] = 'Bạn không thể tự đổi vai trò hoặc khóa tài khoản đang đăng nhập.';
        }

        if (!empty($errors)) {
            $viewUser = array_merge($user, $data);
            unset($viewUser['mat_khau']);
            $this->view('user/edit', [
                'title'      => 'Sửa nhân sự - LabSchedule',
                'activeMenu' => 'user',
                'errors'     => $errors,
                'user'       => $viewUser,
            ]);
            return;
        }

        $userModel->update($userId, $data);

        if ($userId === $selfId) {
            $_SESSION['user']['ma_nguoi_dung'] = $data['ma_nguoi_dung'];
            $_SESSION['user']['ho_ten']        = $data['ho_ten'];
            $_SESSION['user']['email']         = $data['email'];
        }

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Đã cập nhật thông tin nhân sự.'];
        header('Location: ' . BASE_URL . '/user/index');
        exit;
    }

    public function delete(string $id = ''): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/user/index');
            exit;
        }

        $userId = (int) ($id ?: ($_POST['id'] ?? 0));
        $userModel = $this->model('User');

        if ($userId <= 0 || !$userModel->find($userId)) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Nhân sự không tồn tại.'];
            header('Location: ' . BASE_URL . '/user/index');
            exit;
        }

        // Không cho xóa tài khoản đang đăng nhập
        if ($userId === (int) ($_SESSION['user']['id'] ?? 0)) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Không thể xóa tài khoản đang đăng nhập.'];
            header('Location: ' . BASE_URL . '/user/index');
            exit;
        }

        if ($userModel->hasSchedules($userId)) {
            $_SESSION['flash'] = [
                'type'    => 'warning',
                'message' => 'Không thể xóa nhân sự đang có lịch trực được phân công.',
            ];
            header('Location: ' . BASE_URL . '/user/index');
            exit;
        }

        $userModel->delete($userId);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Đã xóa nhân sự thành công.'];
        header('Location: ' . BASE_URL . '/user/index');
        exit;
    }

    private function validate(array $data, User $userModel, ?int $excludeId = null, bool $requirePassword = true): array
    {
        $errors = [];

        if ($data['ma_nguoi_dung'] === '') {
            $errors[] = 'Mã người dùng không được để trống.';
        } elseif (mb_strlen($data['ma_nguoi_dung']) > 20) {
            $errors[] = 'Mã người dùng tối đa 20 ký tự.';
        } elseif ($userModel->existsByCode($data['ma_nguoi_dung'], $excludeId)) {
            $errors[] = 'Mã người dùng này đã tồn tại.';
        }

        if ($data['ho_ten'] === '') {
            $errors[] = 'Họ tên không được để trống.';
        } elseif (mb_strlen($data['ho_ten']) > 100) {
            $errors[] = 'Họ tên tối đa 100 ký tự.';
        }

        if ($data['email'] === '') {
            $errors[] = 'Email không được để trống.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Định dạng email không hợp lệ.';
        } elseif (mb_strlen($data['email']) > 100) {
            $errors[] = 'Email tối đa 100 ký tự.';
        } elseif ($userModel->existsByEmail($data['email'], $excludeId)) {
            $errors[] = 'Email này đã được sử dụng.';
        }

        if ($requirePassword) {
            if ($data['mat_khau'] === '') {
                $errors[] = 'Mật khẩu không được để trống.';
            } elseif (mb_strlen($data['mat_khau']) < 6) {
                $errors[] = 'Mật khẩu tối thiểu 6 ký tự.';
            }
        } elseif ($data['mat_khau'] !== '' && mb_strlen($data['mat_khau']) < 6) {
            $errors[] = 'Mật khẩu mới tối thiểu 6 ký tự.';
        }

        if (!in_array($data['vai_tro'], ['admin', 'staff'], true)) {
            $errors[] = 'Vai trò không hợp lệ.';
        }

        if (!in_array($data['trang_thai'], [0, 1], true)) {
            $errors[] = 'Trạng thái không hợp lệ.';
        }

        return $errors;
    }
}