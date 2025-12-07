<?php
// Базовая модель — предоставляет PDO соединение
class Model {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }
}
