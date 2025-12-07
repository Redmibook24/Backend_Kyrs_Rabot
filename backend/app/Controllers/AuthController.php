<?php
class AuthController extends Controller {
    private $authService;
    private $userModel;

    public function __construct() {
        $this->authService = new AuthService();
        $this->userModel = new UserModel();
    }

    // POST /api/login { username, password }
    public function login() {
        $input = $this->inputJson();
        if (!$input || !isset($input['username']) || !isset($input['password'])) {
            $this->json(['error' => 'username and password required'], 422);
            return;
        }
        $user = $this->authService->login($input['username'], $input['password']);
        if (!$user) {
            $this->json(['error' => 'Invalid credentials'], 401);
            return;
        }
        $this->json(['user' => $user]);
    }

    // POST /api/logout
    public function logout() {
        $this->authService->logout();
        $this->json(['ok' => true]);
    }

    // POST /api/register { username, password }
    public function register() {
        $input = $this->inputJson();
        if (!$input || !isset($input['username']) || !isset($input['password'])) {
            $this->json(['error' => 'username and password required'], 422);
            return;
        }
        // простая проверка на существующего пользователя
        if ($this->userModel->findByUsername($input['username'])) {
            $this->json(['error' => 'username already taken'], 409);
            return;
        }
        $user = $this->userModel->create($input['username'], $input['password']);
        $this->json(['user' => $user], 201);
    }

    // GET /api/me
    public function me() {
        $u = $this->authService->user();
        if (!$u) {
            $this->json(['user' => null]);
            return;
        }
        $this->json(['user' => $u]);
    }
}
