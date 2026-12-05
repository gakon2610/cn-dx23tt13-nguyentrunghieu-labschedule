<?php
class Controller
{
    protected function model(string $model): object
    {
        $modelPath = ROOT_PATH . '/app/Models/' . $model . '.php';
        if (!file_exists($modelPath)) {
            die("Model không tồn tại: {$model}");
        }
        require_once $modelPath;
        return new $model();
    }

    protected function view(string $view, array $data = []): void
    {
        $viewPath = ROOT_PATH . '/app/Views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            die("View không tồn tại: {$view}");
        }
        extract($data);
        require_once $viewPath;
    }
    protected function currentUser(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    protected function isLoggedIn(): bool
    {
        return !empty($_SESSION['user']);
    }

    protected function isAdmin(): bool
    {
        return ($this->currentUser()['vai_tro'] ?? '') === 'admin';
    }

    protected function requireLogin(): void
    {
        if (!$this->isLoggedIn()) {
            $_SESSION['flash'] = [
                'type'    => 'warning',
                'message' => 'Vui lòng đăng nhập để tiếp tục.',
            ];
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireLogin();
        if (!$this->isAdmin()) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'message' => 'Bạn không có quyền thực hiện chức năng này.',
            ];
            header ('location: ' . BASE_URL . '/');
            exit;
        }
    }
}