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
}