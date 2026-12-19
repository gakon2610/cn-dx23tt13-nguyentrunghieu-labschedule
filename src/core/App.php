<?php
class App
{
    protected string $controllerName = 'HomeController';
    protected string $methodName = 'index';
    protected array $params = [];

    public function __construct()
    {
        $url = $this->parseUrl();

        // 1. Kiểm tra Controller
        if (!empty($url[0])) {
            $candidate = ucfirst(strtolower($url[0])) . 'Controller';
            $controllerFile = ROOT_PATH . '/app/Controllers/' . $candidate . '.php';
            if (file_exists($controllerFile)) {
                $this->controllerName = $candidate;
                unset($url[0]);
            }
        }

        require_once ROOT_PATH . '/app/Controllers/' . $this->controllerName . '.php';
        $controller = new $this->controllerName();

        // 2. Kiểm tra Method (action)
        if (!empty($url[1])) {
            if (method_exists($controller, $url[1])) {
                $this->methodName = $url[1];
                unset($url[1]);
            }
        }

        // 3. Tham số còn lại
        $this->params = $url ? array_values($url) : [];

        call_user_func_array([$controller, $this->methodName], $this->params);
    }

    private function parseUrl(): array
    {
        if (empty($_GET['url'])) {
            return [];
        }
        $cleanUrl = trim($_GET['url'], '/');
        $cleanUrl = filter_var($cleanUrl, FILTER_SANITIZE_URL);
        return explode('/', $cleanUrl);
    }
}