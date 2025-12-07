<?php
// Базовый контроллер: удобные JSON-ответы, чтение запроса, простая авторизация через сессию
class Controller {
    protected function json($data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    protected function inputJson(): ?array {
        $body = file_get_contents('php://input');
        if (empty($body)) return null;
        $data = json_decode($body, true);
        return is_array($data) ? $data : null;
    }

    // Простая session-based проверка авторизации
    protected function requireAuth(): array {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (empty($_SESSION['user'])) {
            $this->json(['error' => 'Unauthorized'], 401);
            exit;
        }
        return $_SESSION['user'];
    }

    // Разрешение CORS (можно вызывать в начале api.php)
    public function allowCors(): void {
        // Обратите внимание: для продакшена ограничьте origin
        if (isset($_SERVER['HTTP_ORIGIN'])) {
            header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
        } else {
            header("Access-Control-Allow-Origin: *");
        }
        header('Access-Control-Allow-Credentials: true');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
    }

    // Обработчик preflight
    public function handlePreflight(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            if (session_status() !== PHP_SESSION_ACTIVE) session_start();
            http_response_code(204);
            exit;
        }
    }
}
