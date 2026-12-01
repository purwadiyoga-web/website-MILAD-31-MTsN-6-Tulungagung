<?php
declare(strict_types=1);

/**
 * Base Controller sederhana mirip CodeIgniter Controller.
 */
abstract class Controller
{
    protected string $currentPath;

    public function __construct(string $currentPath = '/')
    {
        $this->currentPath = $currentPath;
    }

    /**
     * Render file view dari folder app/Views/{viewName}.php.
     */
    protected function view(string $viewName, array $data = []): void
    {
        $viewPath = VIEWS_DIR . '/' . ltrim($viewName, '/') . '.php';
        if (!is_file($viewPath)) {
            throw new RuntimeException("View tidak ditemukan: {$viewName}");
        }

        $currentPath = $data['currentPath'] ?? $this->currentPath;
        extract($data, EXTR_SKIP);
        require $viewPath;
    }

    protected function json(array $payload, int $statusCode = 200): never
    {
        json_response($payload, $statusCode);
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . app_url($path));
        exit;
    }

    protected function setFlash(string $type, string $message): void
    {
        start_kompakbima_session();
        $_SESSION['flash_message'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    protected function getFlash(): ?array
    {
        start_kompakbima_session();
        $flash = $_SESSION['flash_message'] ?? null;
        unset($_SESSION['flash_message']);
        return is_array($flash) ? $flash : null;
    }

    protected function isPost(): bool
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    protected function verifyPostSecurity(string $redirectOnFail): void
    {
        if (!$this->isPost()) {
            $this->redirect($redirectOnFail);
        }
        $token = (string)($_POST['csrf_token'] ?? $_POST['_csrf'] ?? '');
        if (!verify_csrf_token($token)) {
            $this->setFlash('error', 'Sesi formulir tidak valid atau kedaluwarsa. Silakan ulangi aksi.');
            $this->redirect($redirectOnFail);
        }
    }
}
