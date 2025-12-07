<?php

class Router {
    private array $routes = [];

    /**
     * Регистрация GET маршрута
     */
    public function get(string $pattern, callable $callback): void {
        $this->routes[] = ['GET', $this->preparePattern($pattern), $callback];
    }

    /**
     * Регистрация POST маршрута
     */
    public function post(string $pattern, callable $callback): void {
        $this->routes[] = ['POST', $this->preparePattern($pattern), $callback];
    }

    /**
     * Регистрация DELETE маршрута
     */
    public function delete(string $pattern, callable $callback): void {
        $this->routes[] = ['DELETE', $this->preparePattern($pattern), $callback];
    }

    /**
     * Нормализовать маршрут — добавить необязательный слэш
     */
    private function preparePattern(string $pattern): string {
        // Убираем лишние слэши
        $pattern = rtrim($pattern, '/');
        if ($pattern === '') {
            $pattern = '/';
        }

        // Добавляем необязательный финальный слэш
        return $pattern . '/?';
    }

    /**
     * Сопоставление маршрутов
     */
    private function match(string $method, string $uri): ?array {
        foreach ($this->routes as $route) {
            [$routeMethod, $pattern, $callback] = $route;

            if ($method !== $routeMethod) {
                continue;
            }

            // Создаём regex из маршрута
            $regex = '#^' . $pattern . '$#';

            if (preg_match($regex, $uri, $matches)) {
                array_shift($matches); // убираем полный матч
                return [$callback, $matches];
            }
        }

        return null;
    }

    /**
     * Запуск роутера
     */
    public function run(): void {
        // Получаем URI
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Убираем финальный слэш
        $uri = rtrim($uri, '/');
        if ($uri === '') {
            $uri = '/';
        }

        $method = $_SERVER['REQUEST_METHOD'];

        // Ищем маршрут
        $match = $this->match($method, $uri);

        if ($match) {
            [$callback, $params] = $match;

            // Вызов функции маршрута
            call_user_func_array($callback, $params);
            return;
        }

        // Если маршрут не найден
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Not Found']);
    }
}
