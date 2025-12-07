<?php
class AdminController extends Controller {
    private $authService;
    private $mapModel;

    public function __construct() {
        $this->authService = new AuthService();
        $this->mapModel = new MapModel();
    }

    // Простая админ-панель: возвращает статистику
    public function dashboard() {
        $this->authService->requireAuth();
        if (!$this->authService->isAdmin()) {
            $this->json(['error' => 'Forbidden'], 403);
            return;
        }
        $db = Database::getInstance();
        $counts = [];
        $counts['maps'] = (int)$db->query("SELECT COUNT(*) as c FROM maps")->fetch()['c'];
        $counts['markers'] = (int)$db->query("SELECT COUNT(*) as c FROM markers")->fetch()['c'];
        $counts['users'] = (int)$db->query("SELECT COUNT(*) as c FROM users")->fetch()['c'];

        $this->json(['stats' => $counts]);
    }

    // Управление пользователями (например, назначить роль)
    public function setRole($userId) {
        $this->authService->requireAuth();
        if (!$this->authService->isAdmin()) {
            $this->json(['error' => 'Forbidden'], 403);
            return;
        }
        $input = $this->inputJson();
        $role = $input['role'] ?? null;
        if (!$role) {
            $this->json(['error' => 'role required'], 422);
            return;
        }
        $stmt = Database::getInstance()->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->execute([$role, $userId]);
        $this->json(['ok' => true]);
    }
}
