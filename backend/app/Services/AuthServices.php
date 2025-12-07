<?php
class AuthService {
    private $userModel;
    public function __construct() {
        $this->userModel = new UserModel();
    }

    // Простая сессия-based авторизация
    public function login($username, $password) {
        $user = $this->userModel->verifyCredentials($username, $password);
        if (!$user) return false;
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        // не хранить хэш в сессии
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'role' => $user['role']
        ];
        return $_SESSION['user'];
    }

    public function logout() {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        unset($_SESSION['user']);
        session_destroy();
    }

    public function user() {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        return $_SESSION['user'] ?? null;
    }

    public function requireAuth() {
        $u = $this->user();
        if (!$u) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        return $u;
    }

    public function isAdmin() {
        $u = $this->user();
        return $u && isset($u['role']) && $u['role'] === 'admin';
    }
}
