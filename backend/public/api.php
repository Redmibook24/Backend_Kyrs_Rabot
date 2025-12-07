<?php
// Простая точка входа для API. Подходит под текущий Router и структуру без неймспейсов.

// Автозагрузка (под вашу структуру: core, Controllers, Models, Services)
spl_autoload_register(function ($class) {
$paths = [
    __DIR__ . '/../app/core/' . $class . '.php',
    __DIR__ . '/../app/Controllers/' . $class . '.php',
    __DIR__ . '/../app/Models/' . $class . '.php',
    __DIR__ . '/../app/Services/' . $class . '.php',
    __DIR__ . '/../app/Database/' . $class . '.php',
];

    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Создаём экземпляр контроллера только после автозагрузки
$router = new Router();

// Установим CORS (вызов из базового контроллера)
$baseController = new Controller();
$baseController->allowCors();
$baseController->handlePreflight();

// Нормализуем URI, убирая префикс /api
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$apiPrefix = '/api';
if (strpos($requestPath, $apiPrefix) === 0) {
    $normalized = substr($requestPath, strlen($apiPrefix));
    $_SERVER['REQUEST_URI'] = $normalized === '' ? '/' : $normalized;
}

// Роуты API:
$router->get('/maps', function(){
    (new MapController())->list();
});

$router->get('/maps/(\d+)', function($id){
    (new MapController())->get((int)$id);
});

$router->post('/maps', function(){
    (new MapController())->create();
});

$router->get('/maps/(\d+)/markers', function($mapId){
    (new MapController())->markers((int)$mapId);
});

$router->post('/maps/(\d+)/markers', function($mapId){
    (new MapController())->createMarker((int)$mapId);
});

// Маркеры — переименование
$router->post('/markers/(\d+)/rename', function($markerId){
    (new MapController())->renameMarker((int)$markerId);
});

// Маркеры — удаление
$router->delete('/markers/(\d+)', function($markerId){
    (new MapController())->deleteMarker((int)$markerId);
});

// Auth
$router->post('/login', function(){ (new AuthController())->login(); });
$router->post('/logout', function(){ (new AuthController())->logout(); });
$router->post('/register', function(){ (new AuthController())->register(); });
$router->get('/me', function(){ (new AuthController())->me(); });

// Admin
$router->get('/admin/dashboard', function(){ (new AdminController())->dashboard(); });
$router->post('/admin/users/(\d+)/role', function($id){ (new AdminController())->setRole($id); });

$router->run();
