<?php
/** Controller dasar: render view, redirect, JSON, dan pengecekan CSRF. */
abstract class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'main'): void
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require APP_PATH . "/views/$view.php";
        $content = ob_get_clean();
        require APP_PATH . "/views/layouts/$layout.php";
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }

    protected function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    protected function abort(int $code, string $message): void
    {
        http_response_code($code);
        $this->view('errors/error', ['title' => "Error $code", 'code' => $code, 'message' => $message]);
        exit;
    }

    protected function requireCsrf(): void
    {
        if (!csrf_valid()) {
            $this->abort(419, 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.');
        }
    }

    /** Kembali ke form dengan pesan error dan input lama. */
    protected function back(string $path, array $errors, array $old): void
    {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $old;
        $this->redirect($path);
    }
}
