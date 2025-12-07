<?php

// Singleton PDO wrapper. Читает параметры из backend/app/Config/config.php
class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        // Попытка загрузить конфиг (если есть)
        $cfgPath = __DIR__ . '/../Config/config.php';
        if (file_exists($cfgPath)) {
            require_once $cfgPath;
        }

        $host = defined('DB_HOST') ? DB_HOST : (getenv('DB_HOST') ?: 'db');
        $name = defined('DB_NAME') ? DB_NAME : (getenv('DB_NAME') ?: 'ims');
        $user = defined('DB_USER') ? DB_USER : (getenv('DB_USER') ?: 'imsuser');
        $pass = defined('DB_PASS') ? DB_PASS : (getenv('DB_PASS') ?: 'imspassword');

        $dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        // По умолчанию ограничиваем время ожидания первых подключений,
        // чтобы проект быстрее сообщал об ошибках. Можно переопределить
        // значениями в docker-compose (DB_CONNECT_RETRIES / DB_CONNECT_DELAY).
        $attempts = (int)(getenv('DB_CONNECT_RETRIES') ?: 5);
        $delaySeconds = (int)(getenv('DB_CONNECT_DELAY') ?: 1);

        $lastException = null;
        for ($i = 1; $i <= $attempts; $i++) {
            try {
                $this->pdo = new PDO($dsn, $user, $pass, $options);
                return;
            } catch (PDOException $e) {
                $lastException = $e;
                error_log(sprintf('[Database] Connection attempt %d/%d failed: %s', $i, $attempts, $e->getMessage()));
                sleep($delaySeconds);
            }
        }

        // Если все попытки исчерпаны — выдаём JSON ошибку и прекращаем выполнение
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(500);
        echo json_encode([
            'error' => 'Database connection failed',
            'message' => $lastException ? $lastException->getMessage() : 'Unknown error',
        ]);
        exit;
    }

    public static function getInstance(): PDO {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->pdo;
    }

    // Не даём клонировать/сериализовать
    private function __clone() {}

    public function __wakeup() {
        throw new \RuntimeException('Cannot unserialize singleton Database');
    }
}
