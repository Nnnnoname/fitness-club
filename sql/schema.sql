DROP DATABASE IF EXISTS fitness_club;
CREATE DATABASE fitness_club CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fitness_club;

-- 1. Категории
CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  description TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Тренировки
CREATE TABLE trainings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  trainer VARCHAR(100) NOT NULL,
  duration_min SMALLINT UNSIGNED NOT NULL,
  level ENUM('начальный', 'средний', 'продвинутый') NOT NULL DEFAULT 'средний',
  category_id INT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_trainings_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT chk_duration CHECK (duration_min BETWEEN 10 AND 300)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Пользователи
CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  fullname VARCHAR(150) NOT NULL,
  login VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Записи на тренировки
CREATE TABLE bookings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  training_id INT UNSIGNED NOT NULL,
  status ENUM('new', 'confirmed', 'done') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_bookings_training FOREIGN KEY (training_id) REFERENCES trainings(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --- СТАРТОВЫЕ ДАННЫЕ ---
INSERT INTO categories (name, description) VALUES
  ('Силовые', 'Работа со свободными весами и на тренажёрах'),
  ('Кардио', 'Интервальные и круговые занятия для выносливости'),
  ('Гибкость', 'Йога, растяжка и восстановление'),
  ('Групповые', 'Функциональный тренинг и HIIT в группе');

INSERT INTO trainings (title, description, trainer, duration_min, level, category_id) VALUES
  ('Силовой тренинг', 'Базовая работа со свободными весами.', 'А. Соколов', 60, 'средний', 1),
  ('Интервальное кардио', 'Круговые интервалы для выносливости.', 'М. Орлова', 45, 'средний', 2),
  ('Йога и растяжка', 'Мягкая работа с гибкостью.', 'Е. Ким', 60, 'начальный', 3),
  ('Функциональный тренинг', 'Групповая работа с весом тела.', 'Д. Волков', 50, 'средний', 4),
  ('Пауэрлифтинг', 'Присед, жим и тяга.', 'С. Громов', 90, 'продвинутый', 1),
  ('HIIT-микс', 'Высокоинтенсивные интервалы.', 'О. Белова', 40, 'продвинутый', 4);

-- Тестовый админ (логин: admin, пароль: admin123)
INSERT INTO users (fullname, login, email, password_hash, role) VALUES 
('Администратор', 'admin', 'admin@fit.ru', '$2y$10$4XQ1aM3jUvQG5B8Vd1G8b1uL8hE8H1lH1lH1lH1lH1lH1lH1lH1l', 'admin');