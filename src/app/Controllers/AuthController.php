<?php

class AuthController extends Controller
{
    public function index(): void
    {
        $this->login();
    }

    public function login(): void
    {
        if ($this->isLoggedIn()) {
            header('Location: ' . BASE_URL . '/home/index');
            exit;
        }

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view('auth/login', [
            'title'      => 'Đăng nhập - LabSchedule',
            'activeMenu' => 'login',
            'flash'      => $flash,
            'error'      => null,
            'oldEmail'   => '',
        ]);
    }

    public function authenticate(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }

        $email    = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['mat_khau'] ?? '');

        if ($email === '' || $password === '') {
            $this->view('auth/login', [
                'title'      => 'Đăng nhập - LabSchedule',
                'activeMenu' => 'login',
                'flash'      => null,
                'error'      => 'Vui lòng nhập đầy đủ email và mật khẩu.',
                'oldEmail'   => $email,
            ]);
            return;
        }

        $userModel = $this->model('User');
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, (string) ($user['mat_khau'] ?? ''))) {
            $this->view('auth/login', [
                'title'      => 'Đăng nhập - LabSchedule',
                'activeMenu' => 'login',
                'flash'      => null,
                'error'      => 'Email hoặc mật khẩu không chính xác.',
                'oldEmail'   => $email,
            ]);
            return;
        }

        if ((int) ($user['trang_thai'] ?? 0) !== 1) {
            $this->view('auth/login', [
                'title'      => 'Đăng nhập - LabSchedule',
                'activeMenu' => 'login',
                'flash'      => null,
                'error'      => 'Tài khoản đang bị tạm khóa.',
                'oldEmail'   => $email,
            ]);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'            => (int) $user['id'],
            'ma_nguoi_dung' => (string) $user['ma_nguoi_dung'],
            'ho_ten'        => (string) $user['ho_ten'],
            'email'         => (string) $user['email'],
            'vai_tro'       => (string) $user['vai_tro'],
        ];

        $_SESSION['flash'] = [
            'type'    => 'success',
            'message' => 'Chào mừng ' . $user['ho_ten'] . ' đã đăng nhập.',
        ];

        header('Location: ' . BASE_URL . '/home/index');
        exit;
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }

        session_destroy();
        session_start();
        $_SESSION['flash'] = [
            'type'    => 'info',
            'message' => 'Bạn đã đăng xuất khỏi hệ thống.',
        ];

        header('Location: ' . BASE_URL . '/auth/login');
        exit;
    }
}