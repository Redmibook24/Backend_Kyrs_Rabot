<?php

require_once __DIR__ . '/../app/core/Router.php';
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/core/Model.php';

// Автозагрузка классов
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

// Стартуем маршрутизатор
$router = new Router();
$router->run();
