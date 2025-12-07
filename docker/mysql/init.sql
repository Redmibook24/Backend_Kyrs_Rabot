CREATE DATABASE IF NOT EXISTS ims CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ims;

-- Гарантируем корректную интерпретацию кириллицы при инициализации
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role VARCHAR(20) DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS maps (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  slug VARCHAR(255) UNIQUE,
  center_lat DECIMAL(9,6) DEFAULT 0,
  center_lng DECIMAL(9,6) DEFAULT 0,
  zoom INT DEFAULT 10,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS markers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  map_id INT NOT NULL,
  title VARCHAR(255),
  description TEXT,
  lat DECIMAL(9,6) NOT NULL,
  lng DECIMAL(9,6) NOT NULL,
  properties JSON NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (map_id) REFERENCES maps(id) ON DELETE CASCADE
);

/* Тестовый администратор (логин: admin, пароль: password) */
INSERT INTO users (id, username, password_hash, role)
VALUES (
  1,
  'admin',
  '$2y$10$0vuXv1lz8mFMc.EsyjzAmO/Ug6u.ZYIY7M1bRnwZ0cwOYAV/QXp1y',
  'admin'
)
ON DUPLICATE KEY UPDATE
  username = VALUES(username),
  password_hash = VALUES(password_hash),
  role = VALUES(role);

/* Демонстрационные данные карт и маркеров */
INSERT INTO maps (id, title, description, slug, center_lat, center_lng, zoom)
VALUES (
  1,
  'Москва — исторический центр',
  'Пример карты для демонстрации интерфейса',
  'moscow-center',
  55.751244,
  37.618423,
  12
)
ON DUPLICATE KEY UPDATE
  title = VALUES(title),
  description = VALUES(description),
  center_lat = VALUES(center_lat),
  center_lng = VALUES(center_lng),
  zoom = VALUES(zoom);

INSERT INTO markers (id, map_id, title, description, lat, lng, properties)
VALUES (
  1,
  1,
  'Красная площадь',
  'Отправная точка для демонстрации',
  55.753930,
  37.620795,
  JSON_OBJECT('type', 'landmark')
)
ON DUPLICATE KEY UPDATE
  title = VALUES(title),
  description = VALUES(description),
  lat = VALUES(lat),
  lng = VALUES(lng),
  properties = VALUES(properties);
